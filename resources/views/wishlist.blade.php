@extends('layouts.store')

@section('title', 'My Wishlist — Imprint Customs')

@push('styles')
<style>
    .wl-wrap{max-width:1200px;margin:40px auto 80px;padding:0 40px}
    .wl-wrap h1{font-size:2rem;font-weight:800;margin-bottom:8px}
    .wl-count{font-size:.85rem;color:var(--gold);margin-bottom:32px}

    .wl-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px}
    .product-card{background:#fff;border-radius:24px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 8px 18px rgba(0,0,0,.02);transition:transform .3s,box-shadow .3s;display:block;position:relative}
    .product-card:hover{transform:translateY(-8px);box-shadow:0 20px 40px rgba(0,0,0,.1)}
    .product-image-wrapper{width:100%;aspect-ratio:1/1;overflow:hidden;background:#fafaf8;border-radius:20px;position:relative}
    .product-image{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0}
    .product-info{padding:16px 16px 20px;text-align:center}
    .product-title{font-size:1rem;font-weight:600;margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .product-price{font-size:.95rem;font-weight:600;color:#2c2c2c}

    .wl-actions{display:flex;gap:8px;margin-top:12px;justify-content:center}
    .wl-actions button{flex:1;padding:9px 12px;border-radius:24px;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;cursor:pointer;transition:all .2s;font-family:var(--font);border:none}
    .wl-cart-btn{background:#0a0a0a;color:#fff}
    .wl-cart-btn:hover{background:var(--gold)}
    .wl-remove-btn{background:#fff;color:#c00;border:1px solid #eee!important}
    .wl-remove-btn:hover{background:#fef2f2;border-color:#fecaca!important}

    .wl-empty{text-align:center;padding:80px 24px}
    .wl-empty .em-ic{font-size:54px;margin-bottom:16px}
    .wl-empty h2{font-size:1.4rem;margin-bottom:10px}
    .wl-empty p{color:#666;margin-bottom:24px}

    .wl-share{margin-top:32px;text-align:center}
    .wl-share button{background:#f0f0f0;border:none;padding:10px 24px;border-radius:60px;font-size:13px;font-weight:600;cursor:pointer;font-family:var(--font);transition:background .2s}
    .wl-share button:hover{background:#e0e0e0}

    @media(max-width:1100px){.wl-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){.wl-grid{grid-template-columns:repeat(2,1fr);gap:20px}.wl-wrap{padding:0 24px}}
    @media(max-width:550px){.wl-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')

<div class="page-hero">
    <h1>My Wishlist</h1>
    <p>Your saved favorites — add them to cart when you're ready.</p>
</div>

<div class="wl-wrap">
    <div id="wlCount" class="wl-count"></div>
    <div id="wlGrid" class="wl-grid"></div>
    <div id="wlEmpty" class="wl-empty" style="display:none">
        <div class="em-ic">🤍</div>
        <h2>Your wishlist is empty</h2>
        <p>Browse our collections and tap the heart icon to save items here.</p>
        <a href="{{ url('/apparel') }}" class="btn-primary">Shop Apparel</a>
    </div>
    <div class="wl-share" id="wlShare" style="display:none">
        <button id="wlShareBtn">📋 Copy Wishlist Link</button>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function(){
    const grid = document.getElementById('wlGrid');
    const empty = document.getElementById('wlEmpty');
    const countEl = document.getElementById('wlCount');
    const shareEl = document.getElementById('wlShare');
    const W = window.ICWishlist;
    const C = window.ICCart;

    function esc(s){ return !s ? '' : String(s).replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
    function imgUrl(x){ if(!x) return 'https://placehold.co/600x600/eee/aaa?text=IC'; return (x.startsWith('http')||x.startsWith('/')) ? x : '/'+x; }
    function peso(p){ return !p ? 'Price upon request' : new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(p); }

    function render(){
        const items = W.get();
        if(!items.length){
            grid.style.display='none'; empty.style.display='block'; shareEl.style.display='none';
            countEl.textContent='';
            return;
        }
        grid.style.display='grid'; empty.style.display='none'; shareEl.style.display='block';
        countEl.textContent=`${items.length} item${items.length>1?'s':''} saved`;

        grid.innerHTML = items.map(i => `
            <div class="product-card" data-wl-id="${esc(i.id)}">
                <a href="/product/${i.id}" style="text-decoration:none;color:inherit;display:block">
                    <div class="product-image-wrapper">
                        <img class="product-image" src="${imgUrl(i.image)}" alt="${esc(i.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=IC'">
                    </div>
                    <div class="product-info">
                        <div class="product-title">${esc(i.title)}</div>
                        <div class="product-price">${peso(i.price)}</div>
                    </div>
                </a>
                <div class="wl-actions">
                    ${i.price ? `<button class="wl-cart-btn" data-id="${esc(i.id)}" data-title="${esc(i.title)}" data-price="${i.price}" data-image="${imgUrl(i.image)}">Add to Cart</button>` : ''}
                    <button class="wl-remove-btn" data-rm="${esc(i.id)}">Remove</button>
                </div>
            </div>
        `).join('');
    }

    grid.addEventListener('click', e => {
        const cartBtn = e.target.closest('.wl-cart-btn');
        const rmBtn = e.target.closest('.wl-remove-btn');

        if(cartBtn){
            e.preventDefault();
            C.add({id:cartBtn.dataset.id, title:cartBtn.dataset.title, price:cartBtn.dataset.price, image:cartBtn.dataset.image}, 1);
            window.showCartToast(cartBtn.dataset.title);
            cartBtn.textContent='Added ✓'; cartBtn.style.background='#166534';
            setTimeout(()=>{cartBtn.textContent='Add to Cart';cartBtn.style.background='';},1200);
        }

        if(rmBtn){
            e.preventDefault();
            const id = rmBtn.dataset.rm;
            const card = rmBtn.closest('.product-card');
            card.style.transition='opacity .3s,transform .3s';
            card.style.opacity='0'; card.style.transform='scale(.95)';
            setTimeout(()=>{
                const item = W.get().find(i=>String(i.id)===String(id));
                if(item) W.toggle(item);
                render();
            }, 300);
        }
    });

    document.getElementById('wlShareBtn').addEventListener('click', ()=>{
        const items = W.get();
        const text = 'My Imprint Customs Wishlist:\n' + items.map(i => `- ${i.title} (${peso(i.price)})`).join('\n') + '\n\nShop at ' + window.location.origin;
        navigator.clipboard.writeText(text).then(()=>{
            window.showCartToast('Wishlist copied to clipboard!');
        }).catch(()=>{});
    });

    render();
})();
</script>
@endpush
