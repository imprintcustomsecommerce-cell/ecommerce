<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymongoWebhookController extends Controller
{
    /**
     * Receives payment events from PayMongo (checkout_session.payment.paid).
     * Configure this URL as a webhook endpoint in the PayMongo dashboard under
     * Developers -> Webhooks, subscribed to "checkout_session.payment.paid".
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        // The outer `data` is the event wrapper (type, resource, livemode, ...);
        // the checkout session resource itself is nested at data.data.
        $eventType = $payload['data']['type'] ?? null;
        $session = $payload['data']['data'] ?? null;
        $eventId = $payload['data']['id'] ?? ($session['id'] ?? null);

        $verified = $this->verifySignature($request);

        DB::table('paymongo_webhook_logs')->insert([
            'event_id'   => $eventId,
            'event_type' => $eventType,
            'payload'    => json_encode($payload),
            'verified'   => $verified,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$verified) {
            Log::warning('PayMongo webhook received with invalid/missing signature.');
            return response()->json(['ok' => false, 'message' => 'Invalid signature.'], 401);
        }

        // Acknowledge immediately, only act on the event we actually handle —
        // per PayMongo's guidance, never error out on event types we don't expect.
        if ($eventType !== 'checkout_session.payment.paid') {
            return response()->json(['ok' => true]);
        }

        $referenceNumber = $session['attributes']['reference_number'] ?? null;
        $checkoutId = $session['id'] ?? null;

        if (!$referenceNumber) {
            Log::warning('PayMongo webhook missing reference_number.', ['event_id' => $eventId]);
            return response()->json(['ok' => true]);
        }

        $order = DB::table('orders')->where('order_number', $referenceNumber)->first();
        if (!$order) {
            Log::warning("PayMongo webhook referenced unknown order {$referenceNumber}.");
            return response()->json(['ok' => true]);
        }

        // Idempotent — if we've already marked this paid (e.g. a retried delivery), skip.
        if ($order->payment_status === 'paid') {
            return response()->json(['ok' => true]);
        }

        DB::table('orders')->where('id', $order->id)->update([
            'payment_status'        => 'paid',
            'paid_at'               => now(),
            'paymongo_checkout_id'  => $checkoutId ?? $order->paymongo_checkout_id,
            'updated_at'            => now(),
        ]);

        $this->sendPaymentReceivedEmail($order);

        return response()->json(['ok' => true]);
    }

    /**
     * PayMongo signs webhook requests with a `Paymongo-Signature` header in the
     * form `t=<timestamp>,te=<test_signature>,li=<live_signature>`, where the
     * signature is HMAC-SHA256(webhook_secret, "{timestamp}.{raw_body}") — hex
     * encoded, checked against `te` in test mode / `li` in live mode.
     *
     * NOTE: this exact byte format could not be confirmed against PayMongo's
     * current docs during implementation (dead links / migrated content). It's
     * built from their documented conventions but should be verified against a
     * real webhook delivery — log the raw header (see below) and compare.
     */
    private function verifySignature(Request $request): bool
    {
        $secret = config('services.paymongo.webhook_secret');
        $header = $request->header('Paymongo-Signature');

        if (!$secret || !$header) {
            return false;
        }

        Log::info('PayMongo-Signature header received: ' . $header);

        $parts = [];
        foreach (explode(',', $header) as $pair) {
            [$key, $value] = array_pad(explode('=', $pair, 2), 2, null);
            if ($key !== null) {
                $parts[trim($key)] = trim((string) $value);
            }
        }

        $timestamp = $parts['t'] ?? null;
        $candidate = $parts['te'] ?? $parts['li'] ?? null;

        if (!$timestamp || !$candidate) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $request->getContent(), $secret);

        return hash_equals($expected, $candidate);
    }

    private function sendPaymentReceivedEmail($order): void
    {
        try {
            Mail::send('emails.payment-received', [
                'orderNumber' => $order->order_number,
                'name'        => $order->customer_name,
                'total'       => $order->total,
                'orderUrl'    => url('/order/' . $order->order_number),
            ], function ($m) use ($order) {
                $m->to($order->customer_email, $order->customer_name)
                  ->subject("Payment Received — Order {$order->order_number} — Imprint Customs");
            });
        } catch (\Throwable $e) {
            Log::error('Payment received email failed: ' . $e->getMessage());
        }
    }
}
