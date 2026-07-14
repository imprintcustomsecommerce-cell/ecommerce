<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PancakeWebhookController extends Controller
{
    /**
     * Receives events pushed FROM Pancake (orders, products, customers, inventory).
     * Configure this URL in Pancake under Setting -> Advance -> Third-party connection
     * -> Webhook/API, and set a custom header there matching services.pancake.webhook_header
     * / webhook_secret so we can verify the request actually came from Pancake.
     */
    public function handle(Request $request)
    {
        $expectedHeader = config('services.pancake.webhook_header', 'X-Pancake-Secret');
        $expectedSecret = config('services.pancake.webhook_secret');
        $received = $request->header($expectedHeader);

        $verified = $expectedSecret && hash_equals($expectedSecret, (string) $received);

        $payload = $request->all();
        $eventType = $this->guessEventType($payload);

        DB::table('pancake_webhook_logs')->insert([
            'event_type' => $eventType,
            'payload'    => json_encode($payload),
            'verified'   => $verified,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$verified) {
            Log::warning('Pancake webhook received with invalid/missing secret header.');
            return response()->json(['ok' => false, 'message' => 'Invalid signature.'], 401);
        }

        Log::info('Pancake webhook received', ['type' => $eventType]);

        // No live order/product syncing logic yet — nothing exists in Pancake's
        // catalog to reconcile against. Once real payloads start arriving here,
        // extend this to update local records based on $eventType.

        return response()->json(['ok' => true]);
    }

    private function guessEventType(array $payload): ?string
    {
        if (isset($payload['bill_full_name']) || isset($payload['shipping_fee'])) {
            return 'orders';
        }
        if (isset($payload['variation_id']) || isset($payload['stock_quantity'])) {
            return 'variations_warehouses';
        }
        if (isset($payload['bill_email']) && isset($payload['phone_number'])) {
            return 'customers';
        }
        if (isset($payload['display_name']) || isset($payload['sku'])) {
            return 'products';
        }
        return null;
    }
}
