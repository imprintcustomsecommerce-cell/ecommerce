@extends('layouts.store')

@section('title', 'Checkout — Imprint Customs')

@push('styles')
<style>
    .co-wrap{max-width:1100px;margin:32px auto 80px;padding:0 40px}
    .co-wrap h1{font-size:2rem;font-weight:800;margin-bottom:24px}
    .co-layout{display:grid;grid-template-columns:1fr 360px;gap:40px;align-items:start}

    .co-form .field{margin-bottom:16px}
    .co-form label{display:block;font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:7px}
    .co-form label .opt{color:#bbb;font-weight:600;text-transform:none;letter-spacing:0}
    .co-form input,.co-form textarea{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:14px;font-family:var(--font);transition:border-color .15s,box-shadow .15s}
    .co-form textarea{min-height:90px;resize:vertical;line-height:1.5}
    .co-form input:focus,.co-form textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(165,124,76,.15)}
    .co-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}

    .co-summary{background:var(--bg-soft);border-radius:20px;padding:24px;position:sticky;top:96px}
    .co-summary h3{font-size:1.05rem;font-weight:800;margin-bottom:16px}
    .co-line{display:flex;justify-content:space-between;gap:12px;font-size:.88rem;color:#444;margin-bottom:10px}
    .co-line .q{color:#999}
    .co-sub{display:flex;justify-content:space-between;font-size:1.15rem;font-weight:800;border-top:1px solid var(--line);padding-top:14px;margin-top:8px;margin-bottom:16px}
    .co-note{font-size:.78rem;color:#999;line-height:1.5;margin-top:12px}
    .btn-block{display:block;width:100%;text-align:center;border:none;cursor:pointer}
    #coMsg{display:none;padding:12px 14px;border-radius:12px;margin-bottom:14px;font-size:.9rem;font-weight:600}

    @media(max-width:850px){
        .co-wrap{padding:0 24px}
        .co-layout{grid-template-columns:1fr;gap:24px}
        .co-summary{position:static}
    }
</style>
@endpush

@section('content')

<div class="co-wrap">
    <h1>Checkout</h1>

    <div id="coContent" class="co-layout" style="display:none">
        <div class="co-form">
            <div id="coMsg"></div>

            <div class="co-row">
                <div class="field">
                    <label>Full Name *</label>
                    <input type="text" id="customer_name" autocomplete="name">
                </div>
                <div class="field">
                    <label>Contact No. *</label>
                    <input type="text" id="customer_phone" inputmode="tel" autocomplete="tel" placeholder="0917 123 4567">
                </div>
            </div>

            <div class="field">
                <label>Email *</label>
                <input type="email" id="customer_email" inputmode="email" autocomplete="email" placeholder="you@email.com">
            </div>

            <div class="field">
                <label>Shipping Address *</label>
                <textarea id="shipping_address" placeholder="House/Unit, Street, Barangay, City, Province, ZIP"></textarea>
            </div>

            <div class="field">
                <label>Order Notes <span class="opt">(optional)</span></label>
                <textarea id="notes" placeholder="Sizes, colors, preferred delivery date, or any special requests."></textarea>
            </div>

            <!-- honeypot -->
            <input type="text" id="company" name="company" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
        </div>

        <div class="co-summary">
            <h3>Order Summary</h3>
            <div id="coItems"></div>
            <div class="co-sub"><span>Total</span><span id="coTotal">₱0</span></div>
            <button type="button" class="btn-primary btn-block" id="placeOrderBtn">Place Order</button>
            <p class="co-note">No online payment required now. We'll confirm your order, compute shipping, and arrange payment (bank transfer / cash) with you directly.</p>
        </div>
    </div>

    <div id="coEmpty" style="display:none;text-align:center;padding:70px 24px">
        <div style="font-size:48px;margin-bottom:14px">🛒</div>
        <h2 style="margin-bottom:10px">Your cart is empty</h2>
        <p style="color:#666;margin-bottom:22px">Add some items before checking out.</p>
        <a href="{{ url('/apparel') }}" class="btn-primary">Shop Apparel</a>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function(){
    const C = window.ICCart;
    const content = document.getElementById('coContent');
    const empty = document.getElementById('coEmpty');
    const esc = s => !s ? '' : String(s).replace(/[&<>"]/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));

    function renderSummary(){
        const items = C.get();
        if (!items.length){ content.style.display='none'; empty.style.display='block'; return false; }
        content.style.display='grid'; empty.style.display='none';
        document.getElementById('coItems').innerHTML = items.map(i =>
            `<div class="co-line"><span>${esc(i.title)} <span class="q">× ${i.qty}</span></span><span>${C.peso((Number(i.price)||0)*(Number(i.qty)||0))}</span></div>`
        ).join('');
        document.getElementById('coTotal').textContent = C.peso(C.subtotal());
        return true;
    }

    function showMsg(text, ok){
        const m = document.getElementById('coMsg');
        m.textContent = text; m.style.display='block';
        m.style.background = ok ? '#ecfdf3' : '#fef2f2';
        m.style.color = ok ? '#166534' : '#991b1b';
        m.style.border = '1px solid ' + (ok ? '#bbf7d0' : '#fecaca');
        m.scrollIntoView({behavior:'smooth', block:'center'});
    }

    if (!renderSummary()) return;

    const btn = document.getElementById('placeOrderBtn');
    btn.addEventListener('click', async () => {
        const name = document.getElementById('customer_name').value.trim();
        const phone = document.getElementById('customer_phone').value.trim();
        const email = document.getElementById('customer_email').value.trim();
        const address = document.getElementById('shipping_address').value.trim();

        if (!name || !phone || !email || !address){
            showMsg('Please fill in your name, contact number, email, and shipping address.', false);
            return;
        }

        const items = C.get().map(i => ({ id: i.id, qty: i.qty }));
        if (!items.length){ showMsg('Your cart is empty.', false); return; }

        btn.disabled = true; btn.textContent = 'Placing Order…';

        const fd = new FormData();
        fd.append('company', document.getElementById('company').value);
        fd.append('customer_name', name);
        fd.append('customer_phone', phone);
        fd.append('customer_email', email);
        fd.append('shipping_address', address);
        fd.append('notes', document.getElementById('notes').value.trim());
        fd.append('items', JSON.stringify(items));

        try {
            const res = await fetch('{{ url('/checkout') }}', {
                method:'POST',
                headers:{ 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: fd
            });
            const d = await res.json().catch(()=>({}));
            if (res.ok && d.ok){
                C.clear();
                window.location.href = d.redirect || '{{ url('/') }}';
            } else if (res.status === 429){
                showMsg('Too many attempts. Please wait a minute and try again.', false);
                btn.disabled=false; btn.textContent='Place Order';
            } else {
                showMsg(d.message || 'Something went wrong placing your order. Please try again.', false);
                btn.disabled=false; btn.textContent='Place Order';
            }
        } catch(e){
            showMsg('Network error. Please try again or contact us directly.', false);
            btn.disabled=false; btn.textContent='Place Order';
        }
    });
})();
</script>
@endpush
