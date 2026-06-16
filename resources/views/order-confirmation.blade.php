@extends('layouts.store')

@section('title', 'Order ' . $order->order_number . ' — Imprint Customs')

@php
    $peso = fn($n) => '₱' . number_format((float) $n, 0);
@endphp

@push('styles')
<style>
    .oc-wrap{max-width:760px;margin:40px auto 90px;padding:0 24px}
    .oc-head{text-align:center;margin-bottom:32px}
    .oc-check{width:64px;height:64px;border-radius:50%;background:#ecfdf3;color:#166534;display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 18px}
    .oc-head h1{font-size:1.8rem;font-weight:800;margin-bottom:8px}
    .oc-head p{color:#666;line-height:1.6}
    .oc-num{display:inline-block;background:var(--bg-soft);border:1px solid var(--line);border-radius:10px;padding:8px 16px;font-weight:800;letter-spacing:1px;margin-top:12px}

    .oc-card{border:1px solid var(--line);border-radius:18px;padding:24px;margin-bottom:20px}
    .oc-card h3{font-size:.8rem;letter-spacing:1px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:16px}
    .oc-item{display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--line);font-size:.92rem}
    .oc-item:last-of-type{border-bottom:none}
    .oc-item .nm{color:#333}
    .oc-item .q{color:#999}
    .oc-total{display:flex;justify-content:space-between;font-weight:800;font-size:1.15rem;padding-top:14px;margin-top:6px;border-top:2px solid var(--line)}
    .oc-info p{font-size:.9rem;color:#444;line-height:1.7;margin-bottom:4px}
    .oc-info b{color:#111}
    .oc-actions{text-align:center;margin-top:28px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
    .btn-outline{display:inline-block;background:#fff;color:#111;text-decoration:none;font-size:15px;font-weight:600;padding:14px 28px;border-radius:48px;border:1px solid #ddd;transition:all .2s}
    .btn-outline:hover{border-color:#111}
</style>
@endpush

@section('content')

<div class="oc-wrap">
    <div class="oc-head">
        <div class="oc-check">✓</div>
        <h1>Thank you for your order!</h1>
        <p>We've received your order and emailed a copy to <b>{{ $order->customer_email }}</b>.<br>Our team will reach out shortly to confirm details, shipping fee, and payment.</p>
        <div class="oc-num">Order {{ $order->order_number }}</div>
    </div>

    <div class="oc-card">
        <h3>Order Summary</h3>
        @foreach($items as $it)
            <div class="oc-item">
                <span class="nm">{{ $it->product_name }} <span class="q">× {{ $it->quantity }}</span></span>
                <span>{{ $peso($it->total) }}</span>
            </div>
        @endforeach
        <div class="oc-item"><span class="nm">Shipping</span><span class="q">Calculated after confirmation</span></div>
        <div class="oc-total"><span>Total</span><span>{{ $peso($order->total) }}</span></div>
    </div>

    <div class="oc-card oc-info">
        <h3>Delivery Details</h3>
        <p><b>{{ $order->customer_name }}</b></p>
        <p>{{ $order->customer_phone }}</p>
        <p>{{ $order->shipping_address }}</p>
        @if($order->notes)<p style="margin-top:10px;color:#666"><b>Notes:</b> {{ $order->notes }}</p>@endif
    </div>

    <div class="oc-actions">
        <a href="{{ url('/apparel') }}" class="btn-primary">Continue Shopping</a>
        <a href="tel:+639171336688" class="btn-outline">Call / Viber Us</a>
    </div>
</div>

@endsection
