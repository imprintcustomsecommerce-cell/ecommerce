<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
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
        return view('checkout');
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

        // Re-validate the coupon server-side — never trust the discount the client computed.
        $couponCode = null;
        $discount = 0;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($request->coupon_code)])->first();
            if ($coupon && !$coupon->validationError($subtotal)) {
                $couponCode = $coupon->code;
                $discount = $coupon->discountFor($subtotal);
                $coupon->increment('used_count');
            }
        }

        // Unique order number
        do {
            $orderNumber = 'IC' . date('ymd') . strtoupper(Str::random(4));
        } while (DB::table('orders')->where('order_number', $orderNumber)->exists());

        $shippingFee = 0; // arranged after checkout
        $total = max(0, $subtotal - $discount) + $shippingFee;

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

        $this->sendOrderEmails($orderNumber, $request, $lineItems, $subtotal, $total, $couponCode, $discount);

        return response()->json([
            'ok'           => true,
            'order_number' => $orderNumber,
            'redirect'     => url('/order/' . $orderNumber),
        ]);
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

    private function sendOrderEmails($orderNumber, Request $request, array $lineItems, $subtotal, $total, $couponCode = null, $discount = 0): void
    {
        $teamEmail = config('mail.team_address', 'sales@imprintcustoms.ph');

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
