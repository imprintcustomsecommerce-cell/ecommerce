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
    .ci-actions{display:flex;gap:14px;align-items:center;margin-top:8px}
    .ci-remove{background:none;border:none;color:#c00;cursor:pointer;font-size:13px;padding:0}
    .ci-remove:hover{text-decoration:underline}
    .ci-save{background:none;border:none;color:#666;cursor:pointer;font-size:13px;padding:0;display:inline-flex;align-items:center;gap:5px}
    .ci-save:hover{color:var(--gold)}
    .ci-save .ic-i{width:14px;height:14px}
    .ci-sep{color:#ddd}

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

    /* Remove animation */
    .cart-item.removing{opacity:0;transform:translateX(-20px);transition:opacity .3s,transform .3s}

    /* Item count */
    .cart-count{font-size:.85rem;color:var(--gold);margin-bottom:24px;font-weight:600}

    /* Link thumb */
    .cart-item img{cursor:pointer;transition:transform .2s}
    .cart-item img:hover{transform:scale(1.05)}

    @media(max-width:850px){
        .cart-wrap{padding:0 24px}
        .cart-layout{grid-template-columns:1fr;gap:24px}
        .cart-summary{position:static}
    }

    .cart-related{margin-top:64px;padding-top:40px;border-top:1px solid var(--line)}
    .cart-related h2{font-size:1.4rem;font-weight:800;margin-bottom:22px;text-align:center}
    .cart-related-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
    .cr-card{background:#fff;border-radius:20px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 8px 18px rgba(0,0,0,.04);transition:transform .3s,box-shadow .3s;display:block}
    .cr-card:hover{transform:translateY(-6px);box-shadow:0 18px 36px rgba(0,0,0,.1)}
    .cr-img{width:100%;aspect-ratio:1/1;object-fit:cover;background:#fafaf8;display:block}
    .cr-info{padding:14px 14px 18px;text-align:center}
    .cr-title{font-size:.92rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .cr-price{font-size:.85rem;font-weight:700;color:var(--gold);margin-top:4px}
    @media(max-width:850px){.cart-related-grid{grid-template-columns:1fr 1fr;gap:16px}}
</style>
@endpush

@section('content')

<div class="cart-wrap">
    <h1>Your Cart</h1>

    <div id="cartContent" style="display:none">
        <div id="cartCount" class="cart-count"></div>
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

    <div class="cart-related" id="cartRelated" style="display:none">
        <h2>You May Also Like</h2>
        <div class="cart-related-grid" id="cartRelatedGrid"></div>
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
    const countEl = document.getElementById('cartCount');

    function esc(s){ return !s ? '' : String(s).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    function imgUrl(x){ if(!x) return 'https://placehold.co/180x180/eee/aaa?text=IC'; return (x.startsWith('http')||x.startsWith('/')) ? x : '/'+x; }

    function render(){
        const items = C.get();
        if (!items.length){ contentEl.style.display='none'; emptyEl.style.display='block'; return; }
        contentEl.style.display='block'; emptyEl.style.display='none';
        const totalQty = items.reduce((s,i)=>s+(Number(i.qty)||1),0);
        countEl.textContent = `${totalQty} item${totalQty>1?'s':''} in your cart`;
        itemsEl.innerHTML = items.map(i => `
            <div class="cart-item" data-id="${esc(i.id)}">
                <a href="/product/${esc(i.id)}"><img src="${imgUrl(i.image)}" alt="${esc(i.title)}" onerror="this.src='https://placehold.co/180x180/eee/aaa?text=IC'"></a>
                <div>
                    <a href="/product/${esc(i.id)}" style="text-decoration:none;color:inherit"><div class="ci-title">${esc(i.title)}</div></a>
                    <div class="ci-price">${C.peso(i.price)} each</div>
                    <div class="ci-actions">
                        <button class="ci-save" data-save="${esc(i.id)}"><svg class="ic-i"><use href="#ic-heart"></use></svg> Save for later</button>
                        <span class="ci-sep">·</span>
                        <button class="ci-remove" data-remove="${esc(i.id)}">Remove</button>
                    </div>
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
        // Buttons contain an SVG, so read the id from the nearest control that carries it.
        const btn = e.target.closest('[data-dec],[data-inc],[data-remove],[data-save]');
        if (!btn) return;
        const dec = btn.getAttribute('data-dec');
        const inc = btn.getAttribute('data-inc');
        const rem = btn.getAttribute('data-remove');
        const sav = btn.getAttribute('data-save');
        if (dec){ const it=C.get().find(i=>String(i.id)===dec); C.setQty(dec,(it?it.qty:1)-1); render(); }
        else if (inc){ const it=C.get().find(i=>String(i.id)===inc); C.setQty(inc,(it?it.qty:1)+1); render(); }
        else if (rem){
            const row = btn.closest('.cart-item');
            row.classList.add('removing');
            setTimeout(()=>{ C.remove(rem); render(); renderRelated(); }, 300);
        }
        else if (sav){
            const it = C.get().find(i=>String(i.id)===sav);
            if (it && window.ICWishlist && !window.ICWishlist.has(it.id)) {
                window.ICWishlist.toggle({id:it.id, title:it.title, price:it.price, image:it.image});
            }
            if (window.showCartToast) window.showCartToast('Saved to wishlist');
            const row = btn.closest('.cart-item');
            row.classList.add('removing');
            setTimeout(()=>{ C.remove(sav); render(); renderRelated(); }, 300);
        }
    });
    itemsEl.addEventListener('change', e => {
        const id = e.target.getAttribute('data-qty');
        if (id){ C.setQty(id, parseInt(e.target.value)||1); render(); }
    });

    render();

    // "You May Also Like" — recommend products from the same categories as cart items
    function renderRelated(){
        const items = C.get();
        if (!items.length) return;
        fetch('/api/products').then(r => r.json()).then(products => {
            const cartIds = new Set(items.map(i => String(i.id)));
            const cartCategories = new Set(
                products.filter(p => cartIds.has(String(p.id))).map(p => p.category).filter(Boolean)
            );
            let pool = products.filter(p => !cartIds.has(String(p.id)));
            let picks = cartCategories.size
                ? pool.filter(p => cartCategories.has(p.category))
                : [];
            if (picks.length < 4) {
                const rest = pool.filter(p => !picks.includes(p));
                picks = picks.concat(rest.slice(0, 4 - picks.length));
            }
            picks = picks.slice(0, 4);
            if (!picks.length) return;

            const wrap = document.getElementById('cartRelated');
            const grid = document.getElementById('cartRelatedGrid');
            grid.innerHTML = picks.map(p => `
                <a href="/product/${p.id}" class="cr-card">
                    <img class="cr-img" src="${imgUrl(p.default_image)}" alt="${esc(p.title)}" onerror="this.src='https://placehold.co/400x400/eee/aaa?text=IC'">
                    <div class="cr-info">
                        <div class="cr-title">${esc(p.title)}</div>
                        <div class="cr-price">${(p.price && Number(p.price) > 0) ? C.peso(p.price) : 'Inquire'}</div>
                    </div>
                </a>`).join('');
            wrap.style.display = 'block';
        }).catch(()=>{});
    }
    renderRelated();
})();
</script>
@endpush
