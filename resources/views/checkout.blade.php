@extends('layouts.store')

@section('title', 'Checkout — Imprint Customs')

@push('styles')
<style>
    .co-wrap{max-width:1100px;margin:32px auto 80px;padding:0 40px}
    .co-wrap h1{font-size:2rem;font-weight:800;margin-bottom:8px}
    .co-layout{display:grid;grid-template-columns:1fr 360px;gap:40px;align-items:start}

    /* progress steps */
    .co-steps{display:flex;align-items:center;gap:0;margin-bottom:28px}
    .co-step{display:flex;align-items:center;gap:8px;font-size:.8rem;font-weight:600;color:#bbb}
    .co-step.active{color:var(--gold)}
    .co-step.done{color:#16a34a}
    .co-step .num{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:800;border:2px solid currentColor;flex-shrink:0}
    .co-step.active .num{background:var(--gold);color:#fff;border-color:var(--gold)}
    .co-step.done .num{background:#16a34a;color:#fff;border-color:#16a34a}
    .co-step-line{width:40px;height:2px;background:#e5e5e5;margin:0 12px}
    .co-step-line.done{background:#16a34a}

    .co-form .field{margin-bottom:16px;position:relative}
    .co-form label{display:block;font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:7px}
    .co-form label .opt{color:#bbb;font-weight:600;text-transform:none;letter-spacing:0}
    .co-form input,.co-form textarea{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:14px;font-family:var(--font);transition:border-color .15s,box-shadow .15s}
    .co-form textarea{min-height:90px;resize:vertical;line-height:1.5}
    .co-form input:focus,.co-form textarea:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(165,124,76,.15)}
    .co-form input.invalid,.co-form textarea.invalid{border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.1)}
    .co-form .field-error{font-size:.72rem;color:#ef4444;margin-top:4px;display:none}
    .co-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}

    .co-summary{background:var(--bg-soft);border-radius:20px;padding:24px;position:sticky;top:96px}
    .co-summary h3{font-size:1.05rem;font-weight:800;margin-bottom:16px}
    .co-line{display:flex;justify-content:space-between;gap:12px;font-size:.88rem;color:#444;margin-bottom:10px;align-items:center}
    .co-line .q{color:#999}
    .co-line img{width:40px;height:40px;border-radius:8px;object-fit:cover;flex-shrink:0}
    .co-line-info{display:flex;align-items:center;gap:10px;min-width:0}
    .co-line-info span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .co-sub{display:flex;justify-content:space-between;font-size:1.15rem;font-weight:800;border-top:1px solid var(--line);padding-top:14px;margin-top:8px;margin-bottom:16px}
    .co-note{font-size:.78rem;color:#999;line-height:1.5;margin-top:12px}
    .co-secure{display:flex;align-items:center;gap:6px;font-size:.75rem;color:#666;margin-top:14px;justify-content:center}
    .btn-block{display:block;width:100%;text-align:center;border:none;cursor:pointer}
    #coMsg{display:none;padding:12px 14px;border-radius:12px;margin-bottom:14px;font-size:.9rem;font-weight:600}

    @media(max-width:850px){
        .co-wrap{padding:0 24px}
        .co-layout{grid-template-columns:1fr;gap:24px}
        .co-summary{position:static}
        .co-steps{gap:0}
        .co-step-line{width:24px;margin:0 6px}
    }

    .co-coupon{margin:16px 0}
    .co-coupon-row{display:flex;gap:8px}
    .co-coupon-row input{flex:1;padding:11px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:.85rem;font-family:var(--font);text-transform:uppercase}
    .co-coupon-row input:focus{outline:none;border-color:var(--gold)}
    .co-coupon-row button{padding:11px 18px;background:#0a0a0a;color:#fff;border:none;border-radius:12px;font-size:.8rem;font-weight:700;cursor:pointer;transition:background .2s}
    .co-coupon-row button:hover{background:var(--gold)}
    .co-coupon-msg{font-size:.78rem;margin-top:6px}
    .co-coupon-msg.err{color:#ef4444}
    .co-coupon-msg.ok{color:#166534}
    .co-coupon-applied{display:flex;justify-content:space-between;align-items:center;background:#ecfdf3;border:1px solid #bbf7d0;color:#166534;border-radius:12px;padding:10px 14px;font-size:.82rem;font-weight:600;margin-top:8px}
    .co-coupon-applied button{background:none;border:none;color:#166534;text-decoration:underline;cursor:pointer;font-size:.78rem;font-weight:600}

    .co-pay-options{display:flex;flex-direction:column;gap:10px;margin:18px 0}
    .co-pay-option{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border:1.5px solid var(--line);border-radius:14px;cursor:pointer;transition:border-color .15s,background .15s}
    .co-pay-option:has(input:checked){border-color:var(--gold);background:rgba(165,124,76,.06)}
    .co-pay-option input{margin-top:3px}
    .co-pay-label{font-size:.88rem;font-weight:700;display:flex;flex-direction:column;gap:2px}
    .co-pay-sub{font-size:.76rem;font-weight:500;color:#888}

    .co-pending-banner{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;border-radius:14px;padding:14px 18px;margin-bottom:22px;font-size:.85rem}
    .co-pending-actions{display:flex;gap:8px;flex-wrap:wrap}
    .co-pending-actions button{padding:8px 14px;border-radius:10px;font-size:.78rem;font-weight:700;cursor:pointer;border:1.5px solid #92400e;background:#fff;color:#92400e}
    .co-pending-actions button:hover{background:#92400e;color:#fff}
    .co-pending-actions button:disabled{opacity:.6;cursor:default}
</style>
@endpush

@section('content')

<div class="co-wrap">
    <h1>Checkout</h1>

    <div class="co-steps">
        <div class="co-step done"><span class="num">1</span> Cart</div>
        <div class="co-step-line done"></div>
        <div class="co-step active"><span class="num">2</span> Details</div>
        <div class="co-step-line"></div>
        <div class="co-step"><span class="num">3</span> Confirm</div>
    </div>

    <div id="coPendingBanner" class="co-pending-banner" style="display:none">
        <div id="coPendingText">You have a previous order still awaiting payment confirmation.</div>
        <div class="co-pending-actions">
            <button type="button" id="coPendingView">View that order</button>
            <button type="button" id="coPendingDiscard">Discard &amp; start a new order</button>
        </div>
    </div>

    <div id="coContent" class="co-layout" style="display:none">
        <div class="co-form">
            <div id="coMsg"></div>

            <div class="co-row">
                <div class="field">
                    <label>Full Name *</label>
                    <input type="text" id="customer_name" autocomplete="name" required>
                    <div class="field-error" id="err_name">Please enter your full name</div>
                </div>
                <div class="field">
                    <label>Contact No. *</label>
                    <input type="text" id="customer_phone" inputmode="tel" autocomplete="tel" placeholder="0917 123 4567" required>
                    <div class="field-error" id="err_phone">Please enter a valid contact number</div>
                </div>
            </div>

            <div class="field">
                <label>Email *</label>
                <input type="email" id="customer_email" inputmode="email" autocomplete="email" placeholder="you@email.com" required>
                <div class="field-error" id="err_email">Please enter a valid email address</div>
            </div>

            <div class="field">
                <label>Shipping Address *</label>
                <textarea id="shipping_address" placeholder="House/Unit, Street, Barangay, City, Province, ZIP" required></textarea>
                <div class="field-error" id="err_address">Please enter your shipping address</div>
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

            <div class="co-coupon">
                <div class="co-coupon-row">
                    <input type="text" id="coCouponInput" placeholder="Coupon code" autocomplete="off">
                    <button type="button" id="coCouponApply">Apply</button>
                </div>
                <div id="coCouponMsg" class="co-coupon-msg"></div>
                <div id="coCouponApplied" class="co-coupon-applied" style="display:none">
                    <span id="coCouponAppliedText"></span>
                    <button type="button" id="coCouponRemove">Remove</button>
                </div>
            </div>

            <div class="co-line" id="coSubtotalLine"><span>Subtotal</span><span id="coSubtotalAmt">₱0</span></div>
            <div class="co-line" id="coDiscountLine" style="display:none;color:#166534"><span>Discount</span><span id="coDiscountAmt">-₱0</span></div>
            <div class="co-sub"><span>Total</span><span id="coTotal">₱0</span></div>

            @if($payOnlineAvailable)
                <div class="co-pay-options">
                    <label class="co-pay-option">
                        <input type="radio" name="pay_method" value="online" checked>
                        <span class="co-pay-label">Pay Online Now <span class="co-pay-sub">Card, GCash, or QR Ph via PayMongo</span></span>
                    </label>
                    <label class="co-pay-option">
                        <input type="radio" name="pay_method" value="manual">
                        <span class="co-pay-label">Arrange Payment Later <span class="co-pay-sub">Bank transfer or cash — we'll confirm with you</span></span>
                    </label>
                </div>
            @endif

            <button type="button" class="btn-primary btn-block" id="placeOrderBtn">Place Order</button>
            <p class="co-note" id="coPayNote">
                @if($payOnlineAvailable)
                    You'll be redirected to a secure PayMongo payment page to complete your order.
                @else
                    No online payment required now. We'll confirm your order, compute shipping, and arrange payment (bank transfer / cash) with you directly.
                @endif
            </p>
            <div class="co-secure">🔒 Your information is safe and never shared</div>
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

    function imgUrl(x){ if(!x) return 'https://placehold.co/80x80/eee/aaa?text=IC'; return (x.startsWith('http')||x.startsWith('/')) ? x : '/'+x; }

    let appliedCoupon = null; // { code, discount }

    // Guards against a duplicate order if the customer hits browser Back after
    // being sent to PayMongo: the cart is intentionally kept intact for that
    // trip, so on return we block re-checkout until they resolve the pending one.
    const PENDING_KEY = 'ic_pending_order';
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const pendingBanner = document.getElementById('coPendingBanner');
    let pendingBlock = false;

    function getPendingOrder(){
        try { return JSON.parse(localStorage.getItem(PENDING_KEY) || 'null'); } catch(e){ return null; }
    }
    function clearPendingOrder(){
        localStorage.removeItem(PENDING_KEY);
        pendingBlock = false;
        pendingBanner.style.display = 'none';
        placeOrderBtn.disabled = false;
    }
    function showPendingBanner(orderNumber){
        pendingBlock = true;
        document.getElementById('coPendingText').innerHTML =
            `You have a previous order <strong>${esc(orderNumber)}</strong> still awaiting payment confirmation.`;
        pendingBanner.style.display = 'flex';
        placeOrderBtn.disabled = true;
    }

    const pending = getPendingOrder();
    if (pending && pending.order_number) {
        fetch(`/order/${encodeURIComponent(pending.order_number)}/payment-status`, { headers: { 'Accept':'application/json' } })
            .then(r => r.ok ? r.json() : null)
            .then(d => {
                if (d && d.paid) {
                    // They already paid (e.g. finished on another tab) — safe to clear now.
                    C.clear();
                    clearPendingOrder();
                    renderSummary();
                } else {
                    showPendingBanner(pending.order_number);
                }
            })
            .catch(() => showPendingBanner(pending.order_number));
    }

    document.getElementById('coPendingView').addEventListener('click', () => {
        const p = getPendingOrder();
        if (p) window.location.href = `/order/${encodeURIComponent(p.order_number)}`;
    });

    document.getElementById('coPendingDiscard').addEventListener('click', async () => {
        const p = getPendingOrder();
        if (!p) { clearPendingOrder(); return; }
        const btns = pendingBanner.querySelectorAll('button');
        btns.forEach(b => b.disabled = true);
        try {
            await fetch(`/order/${encodeURIComponent(p.order_number)}/cancel-pending`, {
                method: 'POST',
                headers: { 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            });
        } catch(e) { /* the scheduled cleanup will still release stock later */ }
        clearPendingOrder();
    });

    function renderSummary(){
        const items = C.get();
        if (!items.length){ content.style.display='none'; empty.style.display='block'; return false; }
        content.style.display='grid'; empty.style.display='none';
        document.getElementById('coItems').innerHTML = items.map(i =>
            `<div class="co-line"><div class="co-line-info"><img src="${imgUrl(i.image)}" alt="" onerror="this.style.display='none'"><span>${esc(i.title)} <span class="q">× ${i.qty}</span></span></div><span>${C.peso((Number(i.price)||0)*(Number(i.qty)||0))}</span></div>`
        ).join('');

        const subtotal = C.subtotal();
        const discount = appliedCoupon ? appliedCoupon.discount : 0;
        document.getElementById('coSubtotalAmt').textContent = C.peso(subtotal);
        const discountLine = document.getElementById('coDiscountLine');
        if (discount > 0) {
            discountLine.style.display = 'flex';
            document.getElementById('coDiscountAmt').textContent = '-' + C.peso(discount);
        } else {
            discountLine.style.display = 'none';
        }
        document.getElementById('coTotal').textContent = C.peso(Math.max(0, subtotal - discount));
        return true;
    }

    function showCouponMsg(text, ok){
        const m = document.getElementById('coCouponMsg');
        m.textContent = text;
        m.className = 'co-coupon-msg ' + (ok ? 'ok' : 'err');
    }

    const couponInput = document.getElementById('coCouponInput');
    const couponApplyBtn = document.getElementById('coCouponApply');
    const couponAppliedEl = document.getElementById('coCouponApplied');
    const couponAppliedText = document.getElementById('coCouponAppliedText');

    couponApplyBtn.addEventListener('click', async () => {
        const code = couponInput.value.trim();
        if (!code){ showCouponMsg('Please enter a coupon code.', false); return; }
        couponApplyBtn.disabled = true; couponApplyBtn.textContent = '…';
        try {
            const res = await fetch('{{ route('coupon.validate') }}', {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ code, subtotal: C.subtotal() })
            });
            const d = await res.json().catch(()=>({}));
            if (res.ok && d.ok) {
                appliedCoupon = { code: d.code, discount: d.discount };
                showCouponMsg('', true);
                couponAppliedText.textContent = `"${d.code}" applied — -${C.peso(d.discount)}`;
                couponAppliedEl.style.display = 'flex';
                couponInput.value = ''; couponInput.closest('.co-coupon-row').style.display = 'none';
                renderSummary();
            } else {
                showCouponMsg(d.message || 'Invalid coupon code.', false);
            }
        } catch(e) {
            showCouponMsg('Network error. Please try again.', false);
        }
        couponApplyBtn.disabled = false; couponApplyBtn.textContent = 'Apply';
    });

    document.getElementById('coCouponRemove').addEventListener('click', () => {
        appliedCoupon = null;
        couponAppliedEl.style.display = 'none';
        couponInput.closest('.co-coupon-row').style.display = 'flex';
        showCouponMsg('', true);
        renderSummary();
    });

    function showMsg(text, ok){
        const m = document.getElementById('coMsg');
        m.textContent = text; m.style.display='block';
        m.style.background = ok ? '#ecfdf3' : '#fef2f2';
        m.style.color = ok ? '#166534' : '#991b1b';
        m.style.border = '1px solid ' + (ok ? '#bbf7d0' : '#fecaca');
        m.scrollIntoView({behavior:'smooth', block:'center'});
    }

    // inline validation
    function validateField(id, errId, test){
        const el=document.getElementById(id);
        const err=document.getElementById(errId);
        const val=el.value.trim();
        const valid=test(val);
        el.classList.toggle('invalid',!valid);
        if(err) err.style.display=valid?'none':'block';
        return valid;
    }
    const fields=[
        ['customer_name','err_name',v=>v.length>=2],
        ['customer_phone','err_phone',v=>/^[\d\s\-+()]{7,}$/.test(v)],
        ['customer_email','err_email',v=>/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)],
        ['shipping_address','err_address',v=>v.length>=10]
    ];
    fields.forEach(([id,errId,test])=>{
        const el=document.getElementById(id);
        el.addEventListener('blur',()=>validateField(id,errId,test));
        el.addEventListener('input',()=>{if(el.classList.contains('invalid'))validateField(id,errId,test);});
    });

    const payRadios = document.querySelectorAll('input[name="pay_method"]');
    const payNote = document.getElementById('coPayNote');
    payRadios.forEach(r => r.addEventListener('change', () => {
        payNote.textContent = r.checked && r.value === 'online'
            ? "You'll be redirected to a secure PayMongo payment page to complete your order."
            : "No online payment required now. We'll confirm your order, compute shipping, and arrange payment (bank transfer / cash) with you directly.";
    }));

    if (!renderSummary()) return;

    const btn = placeOrderBtn;
    btn.addEventListener('click', async () => {
        if (pendingBlock){
            showMsg('Please resolve your pending order above first.', false);
            return;
        }

        const name = document.getElementById('customer_name').value.trim();
        const phone = document.getElementById('customer_phone').value.trim();
        const email = document.getElementById('customer_email').value.trim();
        const address = document.getElementById('shipping_address').value.trim();

        let allValid=true;
        fields.forEach(([id,errId,test])=>{ if(!validateField(id,errId,test)) allValid=false; });
        if (!allValid){
            showMsg('Please fix the highlighted fields above.', false);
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
        if (appliedCoupon) fd.append('coupon_code', appliedCoupon.code);
        const selectedPayMethod = document.querySelector('input[name="pay_method"]:checked');
        if (selectedPayMethod && selectedPayMethod.value === 'online') fd.append('pay_online', '1');

        try {
            const res = await fetch('{{ url('/checkout') }}', {
                method:'POST',
                headers:{ 'Accept':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: fd
            });
            const d = await res.json().catch(()=>({}));
            if (res.ok && d.ok){
                // Only clear the cart once the order is actually placed. If we're
                // sending the customer to PayMongo, keep the cart intact in case
                // they cancel and come back — they shouldn't lose their order.
                // The pending-order flag is what stops them re-submitting that same
                // cart into a second order if they land back on this page.
                if (!d.awaiting_payment) {
                    C.clear();
                } else {
                    localStorage.setItem(PENDING_KEY, JSON.stringify({ order_number: d.order_number, ts: Date.now() }));
                }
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
