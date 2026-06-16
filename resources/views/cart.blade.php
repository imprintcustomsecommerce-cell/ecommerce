@extends('layouts.store')

@section('title', 'Your Cart — Imprint Customs')

@push('styles')
<style>
    .cart-wrap{max-width:1100px;margin:32px auto 80px;padding:0 40px}
    .cart-wrap h1{font-size:2rem;font-weight:800;margin-bottom:24px}
    .cart-layout{display:grid;grid-template-columns:1fr 340px;gap:40px;align-items:start}

    .cart-item{display:grid;grid-template-columns:90px 1fr auto;gap:18px;align-items:center;padding:18px 0;border-bottom:1px solid var(--line)}
    .cart-item img{width:90px;height:90px;object-fit:cover;border-radius:14px;background:#fafaf8}
    .ci-title{font-weight:600;font-size:1rem;margin-bottom:4px}
    .ci-price{color:#777;font-size:.88rem}
    .ci-controls{display:flex;align-items:center;gap:16px}
    .ci-line{font-weight:700;min-width:90px;text-align:right}
    .ci-remove{background:none;border:none;color:#c00;cursor:pointer;font-size:13px;margin-top:6px;padding:0}
    .ci-remove:hover{text-decoration:underline}

    .qty-stepper{display:inline-flex;align-items:center;border:1.5px solid var(--line);border-radius:10px;overflow:hidden}
    .qty-stepper button{width:34px;height:38px;border:none;background:#fafaf8;font-size:18px;cursor:pointer;color:#333}
    .qty-stepper button:hover{background:#f0ece4}
    .qty-stepper input{width:44px;height:38px;border:none;text-align:center;font-size:14px;font-family:var(--font);outline:none;-moz-appearance:textfield}
    .qty-stepper input::-webkit-outer-spin-button,.qty-stepper input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}

    .cart-summary{background:var(--bg-soft);border-radius:20px;padding:26px 24px;position:sticky;top:96px}
    .cart-summary h3{font-size:1.1rem;font-weight:800;margin-bottom:18px}
    .cs-row{display:flex;justify-content:space-between;font-size:.92rem;color:#555;margin-bottom:12px}
    .cs-total{display:flex;justify-content:space-between;font-size:1.2rem;font-weight:800;color:#111;border-top:1px solid var(--line);padding-top:16px;margin-top:6px;margin-bottom:18px}
    .cs-note{font-size:.78rem;color:#999;line-height:1.5;margin-top:12px}
    .btn-block{display:block;width:100%;text-align:center}

    .cart-empty{text-align:center;padding:80px 24px}
    .cart-empty .ce-ic{font-size:54px;margin-bottom:16px}
    .cart-empty h2{font-size:1.4rem;margin-bottom:10px}
    .cart-empty p{color:#666;margin-bottom:24px}

    @media(max-width:850px){
        .cart-wrap{padding:0 24px}
        .cart-layout{grid-template-columns:1fr;gap:24px}
        .cart-summary{position:static}
    }
</style>
@endpush

@section('content')

<div class="cart-wrap">
    <h1>Your Cart</h1>

    <div id="cartContent" style="display:none">
        <div class="cart-layout">
            <div id="cartItems"></div>
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="cs-row"><span>Subtotal</span><span id="csSubtotal">₱0</span></div>
                <div class="cs-row"><span>Shipping</span><span>Calculated after checkout</span></div>
                <div class="cs-total"><span>Total</span><span id="csTotal">₱0</span></div>
                <a href="{{ url('/checkout') }}" class="btn-primary btn-block">Proceed to Checkout</a>
                <a href="{{ url('/apparel') }}" class="btn-outline btn-block" style="margin-top:10px">Continue Shopping</a>
                <p class="cs-note">No upfront payment online — we'll confirm your order, shipping fee, and payment options with you directly.</p>
            </div>
        </div>
    </div>

    <div id="cartEmpty" class="cart-empty" style="display:none">
        <div class="ce-ic">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Browse our collections and add items to your cart.</p>
        <a href="{{ url('/apparel') }}" class="btn-primary">Shop Apparel</a>
    </div>
</div>

@endsection

@push('styles')
<style>
    .btn-outline{display:inline-block;background:#fff;color:#111;text-decoration:none;font-size:15px;font-weight:600;padding:14px 28px;border-radius:48px;border:1px solid #ddd;transition:all .2s}
    .btn-outline:hover{border-color:#111}
</style>
@endpush

@push('scripts')
<script>
(function(){
    const C = window.ICCart;
    const itemsEl = document.getElementById('cartItems');
    const contentEl = document.getElementById('cartContent');
    const emptyEl = document.getElementById('cartEmpty');

    function esc(s){ return !s ? '' : String(s).replace(/[&<>"]/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m])); }
    function imgUrl(x){ if(!x) return 'https://placehold.co/180x180/eee/aaa?text=IC'; return (x.startsWith('http')||x.startsWith('/')) ? x : '/'+x; }

    function render(){
        const items = C.get();
        if (!items.length){ contentEl.style.display='none'; emptyEl.style.display='block'; return; }
        contentEl.style.display='block'; emptyEl.style.display='none';
        itemsEl.innerHTML = items.map(i => `
            <div class="cart-item" data-id="${esc(i.id)}">
                <img src="${imgUrl(i.image)}" alt="${esc(i.title)}" onerror="this.src='https://placehold.co/180x180/eee/aaa?text=IC'">
                <div>
                    <div class="ci-title">${esc(i.title)}</div>
                    <div class="ci-price">${C.peso(i.price)} each</div>
                    <button class="ci-remove" data-remove="${esc(i.id)}">Remove</button>
                </div>
                <div class="ci-controls">
                    <div class="qty-stepper">
                        <button type="button" data-dec="${esc(i.id)}">−</button>
                        <input type="number" min="1" value="${i.qty}" data-qty="${esc(i.id)}">
                        <button type="button" data-inc="${esc(i.id)}">+</button>
                    </div>
                    <div class="ci-line">${C.peso((Number(i.price)||0)*(Number(i.qty)||0))}</div>
                </div>
            </div>`).join('');
        const sub = C.subtotal();
        document.getElementById('csSubtotal').textContent = C.peso(sub);
        document.getElementById('csTotal').textContent = C.peso(sub);
    }

    itemsEl.addEventListener('click', e => {
        const dec = e.target.getAttribute('data-dec');
        const inc = e.target.getAttribute('data-inc');
        const rem = e.target.getAttribute('data-remove');
        if (dec){ const it=C.get().find(i=>String(i.id)===dec); C.setQty(dec,(it?it.qty:1)-1); render(); }
        else if (inc){ const it=C.get().find(i=>String(i.id)===inc); C.setQty(inc,(it?it.qty:1)+1); render(); }
        else if (rem){ C.remove(rem); render(); }
    });
    itemsEl.addEventListener('change', e => {
        const id = e.target.getAttribute('data-qty');
        if (id){ C.setQty(id, parseInt(e.target.value)||1); render(); }
    });

    render();
})();
</script>
@endpush
