<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Setting;
use App\Services\Paymongo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout', ['payOnlineAvailable' => Paymongo::isConfigured()]);
    }

    public function store(Request $request)
    {
        // Honeypot — bots fill this hidden field.
        if ($request->filled('company')) {
            return response()->json(['ok' => true, 'order_number' => 'IC000000']);
        }

        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email|max:255',
            'customer_phone'   => 'required|string|max:50',
            'shipping_address' => 'required|string|max:1000',
            'notes'            => 'nullable|string|max:2000',
            'items'            => 'required',
        ]);

        $items = $request->input('items');
        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }
        if (empty($items) || !is_array($items)) {
            return response()->json(['ok' => false, 'message' => 'Your cart is empty.'], 422);
        }

        // Re-price from the database — never trust client-supplied prices.
        $ids = collect($items)->pluck('id')->filter()->values();
        $products = DB::table('products')->whereIn('id', $ids)->get()->keyBy('id');

        $lineItems = [];
        $subtotal = 0;
        foreach ($items as $it) {
            $p = $products->get($it['id'] ?? null);
            if (!$p) continue;
            $qty = max(1, (int) ($it['qty'] ?? 1));
            $price = (float) $p->price;
            $lineTotal = $price * $qty;
            $subtotal += $lineTotal;
            $lineItems[] = [
                'product_id'   => $p->id,
                'product_name' => $p->title,
                'quantity'     => $qty,
                'price'        => $price,
                'total'        => $lineTotal,
            ];
        }

        if (empty($lineItems)) {
            return response()->json(['ok' => false, 'message' => 'No valid items in your cart.'], 422);
        }

        // Reject upfront if we already know stock is short — the atomic decrement
        // below is the real guard against race conditions, this is just a friendlier
        // first pass so the customer isn't left guessing which item was the problem.
        foreach ($lineItems as $li) {
            $p = $products->get($li['product_id']);
            if ($p->stock_quantity !== null && $li['quantity'] > $p->stock_quantity) {
                return response()->json([
                    'ok'      => false,
                    'message' => $p->stock_quantity > 0
                        ? "Sorry, only {$p->stock_quantity} left of \"{$p->title}\". Please update your cart."
                        : "Sorry, \"{$p->title}\" just sold out. Please remove it from your cart.",
                ], 422);
            }
        }

        // Re-validate the coupon server-side — never trust the discount the client computed.
        // The usage-count increment is deferred into the transaction below so it
        // rolls back automatically if order creation fails (e.g. stock ran out).
        $couponCode = null;
        $couponId = null;
        $discount = 0;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($request->coupon_code)])->first();
            if ($coupon && !$coupon->validationError($subtotal)) {
                $couponCode = $coupon->code;
                $couponId = $coupon->id;
                $discount = $coupon->discountFor($subtotal);
            }
        }

        // Unique order number
        do {
            $orderNumber = 'IC' . date('ymd') . strtoupper(Str::random(4));
        } while (DB::table('orders')->where('order_number', $orderNumber)->exists());

        $shippingFee = 0; // arranged after checkout
        $total = max(0, $subtotal - $discount) + $shippingFee;
        $payOnline = $request->boolean('pay_online') && Paymongo::isConfigured();

        try {
            $orderId = DB::transaction(function () use ($request, $orderNumber, $subtotal, $shippingFee, $couponCode, $couponId, $discount, $total, &$lineItems, $products) {
                $orderId = DB::table('orders')->insertGetId([
                    'order_number'     => $orderNumber,
                    'customer_name'    => $request->customer_name,
                    'customer_email'   => $request->customer_email,
                    'customer_phone'   => $request->customer_phone,
                    'shipping_address' => $request->shipping_address,
                    'subtotal'         => $subtotal,
                    'shipping_fee'     => $shippingFee,
                    'coupon_code'      => $couponCode,
                    'discount_amount'  => $discount,
                    'total'            => $total,
                    // Starts as the manual-arrangement default regardless of what the
                    // customer picked — only flipped to 'PayMongo' after a checkout
                    // session is actually created (see below), so there's never a
                    // window where this says 'PayMongo' without a real session behind it.
                    'payment_method'   => 'To be arranged',
                    'payment_status'   => 'pending',
                    'order_status'     => 'pending',
                    'notes'            => $request->notes,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                foreach ($lineItems as &$li) {
                    $li['order_id'] = $orderId;
                    $li['created_at'] = now();
                    $li['updated_at'] = now();
                }
                unset($li);
                DB::table('order_items')->insert($lineItems);

                // Atomic, race-safe stock decrement — the WHERE clause re-checks
                // availability at write time, not just at the earlier read time.
                // Products with stock_quantity = NULL aren't tracked, so skip them.
                foreach ($lineItems as $li) {
                    $p = $products->get($li['product_id']);
                    if ($p->stock_quantity === null) {
                        continue;
                    }

                    $decremented = DB::table('products')
                        ->where('id', $li['product_id'])
                        ->where('stock_quantity', '>=', $li['quantity'])
                        ->decrement('stock_quantity', $li['quantity']);

                    if (!$decremented) {
                        throw new \RuntimeException("Sorry, \"{$li['product_name']}\" sold out just now. Please update your cart and try again.");
                    }
                }

                // Only now that the order has actually committed does the coupon's
                // usage count get consumed — if the transaction rolls back above,
                // this never runs and the coupon isn't spent on a phantom order.
                if ($couponId) {
                    DB::table('coupons')->where('id', $couponId)->increment('used_count');
                }

                return $orderId;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }

        $this->sendOrderEmails($orderNumber, $request, $lineItems, $subtotal, $total, $couponCode, $discount);

        if ($payOnline) {
            // A single line item for the already-discounted total — itemizing per
            // product would need a matching discount line, and PayMongo doesn't
            // charge based on our line-item labels, only their summed amount, so
            // this is the simplest way to guarantee the charge always matches
            // order.total exactly, coupon or no coupon.
            $session = Paymongo::createCheckoutSession(
                lineItems: [[
                    'name'     => "Order {$orderNumber}",
                    'amount'   => (int) round($total * 100),
                    'currency' => 'PHP',
                    'quantity' => 1,
                ]],
                referenceNumber: $orderNumber,
                successUrl: url('/order/' . $orderNumber),
                cancelUrl: url('/checkout'),
                customerEmail: $request->customer_email,
            );

            if ($session && $session['checkout_url']) {
                DB::table('orders')->where('order_number', $orderNumber)->update([
                    'payment_method'        => 'PayMongo',
                    'paymongo_checkout_id'  => $session['id'],
                    'updated_at'            => now(),
                ]);

                return response()->json([
                    'ok'                => true,
                    'order_number'      => $orderNumber,
                    'redirect'          => $session['checkout_url'],
                    'awaiting_payment'  => true,
                ]);
            }

            Log::error("PayMongo checkout session failed for order {$orderNumber} — falling back to manual payment flow.");
        }

        return response()->json([
            'ok'           => true,
            'order_number' => $orderNumber,
            'redirect'     => url('/order/' . $orderNumber),
        ]);
    }

    /**
     * Lets a customer who backed out of PayMongo (e.g. hit browser Back) discard
     * their still-pending order on demand instead of waiting for the scheduled
     * orders:release-abandoned-stock cleanup — restores stock immediately so
     * they can safely re-checkout without double-reserving inventory.
     */
    public function cancelPending($orderNumber)
    {
        $order = DB::table('orders')->where('order_number', $orderNumber)->first();

        if (!$order || $order->payment_method !== 'PayMongo' || $order->payment_status !== 'pending') {
            return response()->json(['ok' => false], 404);
        }

        DB::transaction(function () use ($order) {
            DB::table('orders')->where('id', $order->id)->update([
                'payment_status' => 'failed',
                'order_status'   => 'cancelled',
                'updated_at'     => now(),
            ]);

            foreach (DB::table('order_items')->where('order_id', $order->id)->get() as $item) {
                DB::table('products')->where('id', $item->product_id)->increment('stock_quantity', $item->quantity);
            }
        });

        return response()->json(['ok' => true]);
    }

    public function confirmation($orderNumber)
    {
        $order = DB::table('orders')->where('order_number', $orderNumber)->first();
        if (!$order) {
            abort(404);
        }
        $items = DB::table('order_items')->where('order_id', $order->id)->get();

        return view('order-confirmation', ['order' => $order, 'items' => $items]);
    }

    /**
     * Lightweight poll target for the "confirming your payment" state — lets the
     * confirmation page detect when the PayMongo webhook has landed without a
     * full page reload loop.
     */
    public function paymentStatus($orderNumber)
    {
        $paid = DB::table('orders')->where('order_number', $orderNumber)->value('payment_status') === 'paid';

        return response()->json(['paid' => $paid]);
    }

    private function sendOrderEmails($orderNumber, Request $request, array $lineItems, $subtotal, $total, $couponCode = null, $discount = 0): void
    {
        $teamEmail = Setting::get('order_notification_email', 'sales@imprintcustoms.ph');

        $data = [
            'orderNumber' => $orderNumber,
            'name'        => $request->customer_name,
            'email'       => $request->customer_email,
            'phone'       => $request->customer_phone,
            'address'     => $request->shipping_address,
            'notes'       => $request->notes,
            'items'       => $lineItems,
            'subtotal'    => $subtotal,
            'couponCode'  => $couponCode,
            'discount'    => $discount,
            'total'       => $total,
            'adminUrl'    => url('/admin/orders'),
        ];

        try {
            Mail::send('emails.order-team', $data, function ($m) use ($teamEmail, $orderNumber, $request) {
                $m->to($teamEmail)->subject("New Order {$orderNumber} — {$request->customer_name}");
                $m->replyTo($request->customer_email, $request->customer_name);
            });

            Mail::send('emails.order-customer', $data, function ($m) use ($request, $orderNumber) {
                $m->to($request->customer_email, $request->customer_name)
                  ->subject("Order Confirmation {$orderNumber} — Imprint Customs");
            });
        } catch (\Throwable $e) {
            Log::error('Order mail failed: ' . $e->getMessage());
        }
    }
}
