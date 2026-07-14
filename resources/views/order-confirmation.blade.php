@extends('layouts.store')

@section('title', 'Order ' . $order->order_number . ' — Imprint Customs')

@php
    $peso = fn($n) => '₱' . number_format((float) $n, 0);
@endphp

@push('styles')
<style>
    .oc-wrap{max-width:760px;margin:40px auto 90px;padding:0 24px}
    .oc-head{text-align:center;margin-bottom:32px}
    .oc-check{width:64px;height:64px;border-radius:50%;background:#ecfdf3;color:#166534;display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 18px;animation:popIn .5s ease}
    @keyframes popIn{0%{transform:scale(0);opacity:0}60%{transform:scale(1.2)}100%{transform:scale(1);opacity:1}}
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

    /* Copy button */
    .oc-copy{background:none;border:none;cursor:pointer;font-size:14px;margin-left:8px;color:var(--gold);font-weight:600;vertical-align:middle}
    .oc-copy:hover{text-decoration:underline}

    /* What's Next */
    .oc-next{margin-top:28px;padding:24px;border:1px solid var(--line);border-radius:18px}
    .oc-next h3{font-size:.8rem;letter-spacing:1px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:16px}
    .oc-steps{display:flex;flex-direction:column;gap:14px}
    .oc-step{display:flex;gap:14px;align-items:flex-start;font-size:.9rem;color:#444;line-height:1.6}
    .oc-step-num{width:28px;height:28px;border-radius:50%;background:var(--bg-soft);font-weight:800;font-size:.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--gold)}

    /* Confetti */
    .confetti-piece{position:fixed;width:8px;height:8px;border-radius:2px;top:-10px;animation:confFall 3s ease-in forwards;pointer-events:none;z-index:9999}
    @keyframes confFall{0%{opacity:1;transform:translateY(0) rotate(0deg)}100%{opacity:0;transform:translateY(100vh) rotate(720deg)}}
</style>
@endpush

@section('content')

@php
    $isPaid = $order->payment_status === 'paid';
    $isPendingOnline = $order->payment_method === 'PayMongo' && !$isPaid;
@endphp

<div class="oc-wrap">
    <div class="oc-head">
        <div class="oc-check">{{ $isPendingOnline ? '⏳' : '✓' }}</div>
        @if($isPaid)
            <h1>Payment received — thank you!</h1>
            <p>Your order is confirmed and being prepared. We've emailed a receipt to <b>{{ $order->customer_email }}</b>.</p>
        @elseif($isPendingOnline)
            <h1>Confirming your payment…</h1>
            <p>We're waiting for PayMongo to confirm your payment — this usually takes a few seconds. We've emailed your order details to <b>{{ $order->customer_email }}</b>; refresh this page shortly if the status doesn't update.</p>
        @else
            <h1>Thank you for your order!</h1>
            <p>We've received your order and emailed a copy to <b>{{ $order->customer_email }}</b>.<br>Our team will reach out shortly to confirm details, shipping fee, and payment.</p>
        @endif
        <div class="oc-num">Order {{ $order->order_number }} <button class="oc-copy" id="copyOrder" title="Copy order number">📋</button></div>
    </div>

    <div class="oc-card">
        <h3>Order Summary</h3>
        @foreach($items as $it)
            <div class="oc-item">
                <span class="nm">{{ $it->product_name }} <span class="q">× {{ $it->quantity }}</span></span>
                <span>{{ $peso($it->total) }}</span>
            </div>
        @endforeach
        @if(!empty($order->coupon_code) && $order->discount_amount > 0)
            <div class="oc-item" style="color:#166534"><span class="nm">Coupon ({{ $order->coupon_code }})</span><span>-{{ $peso($order->discount_amount) }}</span></div>
        @endif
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

    <div class="oc-next">
        <h3>What's Next?</h3>
        <div class="oc-steps">
            @if($isPaid)
                <div class="oc-step"><div class="oc-step-num">1</div><div>Your payment has been confirmed — no further action needed from you.</div></div>
                <div class="oc-step"><div class="oc-step-num">2</div><div>Our team will pack your order and confirm shipping details with you.</div></div>
                <div class="oc-step"><div class="oc-step-num">3</div><div>Your order will ship within 1–3 business days.</div></div>
            @elseif($isPendingOnline)
                <div class="oc-step"><div class="oc-step-num">1</div><div>PayMongo is confirming your payment — this page will update automatically once it's done (refresh if needed).</div></div>
                <div class="oc-step"><div class="oc-step-num">2</div><div>Once confirmed, our team will pack your order and confirm shipping details with you.</div></div>
                <div class="oc-step"><div class="oc-step-num">3</div><div>Your order will ship within 1–3 business days.</div></div>
            @else
                <div class="oc-step"><div class="oc-step-num">1</div><div>Our team will review your order and reach out via phone/email to confirm details and shipping fee.</div></div>
                <div class="oc-step"><div class="oc-step-num">2</div><div>Once confirmed, we'll send payment instructions (GCash, BPI, BDO, or COD if available in your area).</div></div>
                <div class="oc-step"><div class="oc-step-num">3</div><div>Your order will be packed and shipped within 1–3 business days after payment confirmation.</div></div>
            @endif
        </div>
    </div>

    <div class="oc-actions">
        <a href="{{ url('/apparel') }}" class="btn-primary">Continue Shopping</a>
        <a href="tel:+639171336688" class="btn-outline">Call / Viber Us</a>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function(){
    // Reaching this page means the order was placed either way — clear the cart.
    // (For online payments the cart is deliberately kept until now, in case the
    // customer cancels on PayMongo's page and comes back.)
    if (window.ICCart) window.ICCart.clear();

    // This order made it back from PayMongo's flow, so the duplicate-order guard
    // on the checkout page no longer needs to track it.
    try {
        const pending = JSON.parse(localStorage.getItem('ic_pending_order') || 'null');
        if (pending && pending.order_number === '{{ $order->order_number }}') {
            localStorage.removeItem('ic_pending_order');
        }
    } catch (e) {}

    // Copy order number
    document.getElementById('copyOrder').addEventListener('click', function(){
        navigator.clipboard.writeText('{{ $order->order_number }}').then(()=>{
            this.textContent='✓'; setTimeout(()=>{ this.textContent='📋'; },1500);
        });
    });

    @if($isPendingOnline)
    // Poll for the PayMongo webhook landing, then reload to show the paid state.
    let pollAttempts = 0;
    const pollTimer = setInterval(async () => {
        pollAttempts++;
        if (pollAttempts > 20) { clearInterval(pollTimer); return; } // ~1 minute
        try {
            const res = await fetch('{{ route('order.payment-status', $order->order_number) }}');
            const d = await res.json();
            if (d.paid) {
                clearInterval(pollTimer);
                window.location.reload();
            }
        } catch (e) {}
    }, 3000);
    @endif

    // Confetti burst
    const colors = ['#a57c4c','#f4d03f','#e74c3c','#3498db','#2ecc71','#9b59b6'];
    for(let i=0;i<40;i++){
        const el = document.createElement('div');
        el.className='confetti-piece';
        el.style.left = Math.random()*100+'vw';
        el.style.background = colors[Math.floor(Math.random()*colors.length)];
        el.style.animationDelay = Math.random()*1.5+'s';
        el.style.animationDuration = (2+Math.random()*2)+'s';
        document.body.appendChild(el);
        setTimeout(()=>el.remove(), 5000);
    }
})();
</script>
@endpush
