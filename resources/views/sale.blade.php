@extends('layouts.store')

@section('title', 'Sale — Imprint Customs')

@section('metaDescription', 'Imprint Customs sale — limited markdowns on premium riding jerseys, tees and apparel while stocks last.')

@push('styles')
<style>
    .sale-hero{background:linear-gradient(135deg,#1a0000,#4a0a00);padding:80px 24px;text-align:center;color:#fff;position:relative;overflow:hidden}
    .sale-hero::before{content:'SALE';position:absolute;font-size:20rem;font-weight:900;color:rgba(255,255,255,.03);top:50%;left:50%;transform:translate(-50%,-50%);white-space:nowrap;pointer-events:none}
    .sale-hero .hero-badge{display:inline-block;background:#e53e3e;color:#fff;font-size:.75rem;padding:5px 16px;border-radius:20px;text-transform:uppercase;letter-spacing:2px;font-weight:700;margin-bottom:20px;animation:pulse 2s infinite;position:relative}
    @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
    .sale-hero h1{font-size:clamp(2.8rem,7vw,4rem);font-weight:900;margin-bottom:12px;letter-spacing:-.02em;position:relative}
    .sale-hero p{color:rgba(255,255,255,.7);font-size:1.1rem;margin-bottom:32px;position:relative}
    .sale-hero .hero-btns{display:flex;gap:16px;justify-content:center;flex-wrap:wrap;position:relative}
    .btn-red{display:inline-block;background:#e53e3e;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:700;font-size:14px;transition:all .2s}
    .btn-red:hover{background:#c53030;transform:translateY(-2px)}

    .products-section{max-width:1400px;margin:60px auto 80px;padding:0 40px}
    .section-header{text-align:center;margin-bottom:40px}
    .section-header h2{font-size:2rem;font-weight:700;margin-bottom:8px}
    .section-header p{color:#666}
    .products-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:32px}
    .product-card{background:#fff;border-radius:24px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 8px 18px rgba(0,0,0,.04);transition:transform .3s,box-shadow .3s;display:block;position:relative}
    .product-card:hover{transform:translateY(-8px);box-shadow:0 20px 40px rgba(0,0,0,.1)}
    .sale-badge{position:absolute;top:12px;left:12px;background:#e53e3e;color:#fff;font-size:.65rem;font-weight:700;padding:4px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.5px;z-index:3}
    .product-image-wrapper{width:100%;aspect-ratio:1/1;overflow:hidden;background:#fafaf8;border-radius:20px;position:relative}
    .product-image{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;transition:opacity .25s}
    .default-img{opacity:1;z-index:1}
    .hover-img{opacity:0;z-index:2}
    .product-card:hover .default-img{opacity:0}
    .product-card:hover .hover-img{opacity:1}
    .product-info{padding:20px 16px 24px;text-align:center}
    .product-title{font-size:1rem;font-weight:600;margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .product-category{font-size:.7rem;text-transform:uppercase;color:var(--gold);letter-spacing:1px;margin-bottom:8px}
    .product-price-wrap{display:flex;align-items:center;justify-content:center;gap:8px}
    .product-price{font-size:.95rem;font-weight:700;color:#e53e3e}
    .product-price-orig{font-size:.85rem;color:#aaa;text-decoration:line-through}
    .loading,.empty{text-align:center;padding:70px;font-size:1.1rem;color:#888;grid-column:1/-1}

    .skeleton-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:32px}
    .skeleton-card{border-radius:24px;overflow:hidden;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.03)}
    .skeleton-img{width:100%;aspect-ratio:1/1;background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite}
    .skeleton-text{padding:20px 16px}
    .skeleton-line{height:12px;background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;border-radius:6px;margin-bottom:10px}
    .skeleton-line:nth-child(2){width:60%}
    .skeleton-line:nth-child(3){width:40%}
    @keyframes shimmer2{0%{background-position:200% 0}100%{background-position:-200% 0}}

    .product-card .add-cart-btn{margin:12px 16px 0;width:calc(100% - 32px);opacity:0;transform:translateY(6px);transition:opacity .2s,transform .2s,background .2s}
    .product-card:hover .add-cart-btn{opacity:1;transform:translateY(0)}

    /* countdown timer */
    .sale-countdown{display:flex;gap:12px;justify-content:center;margin-top:24px;position:relative}
    .cd-box{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:12px;padding:12px 16px;min-width:70px;text-align:center}
    .cd-num{font-size:1.8rem;font-weight:900;display:block;line-height:1}
    .cd-label{font-size:.65rem;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.5);margin-top:4px}

    @media(max-width:1100px){.products-grid,.skeleton-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){
        .products-grid,.skeleton-grid{grid-template-columns:repeat(2,1fr);gap:20px}
        .products-section{padding:0 24px}
        .product-card .add-cart-btn{opacity:1;transform:translateY(0)}
    }
    @media(max-width:550px){ .products-grid,.skeleton-grid{grid-template-columns:1fr} }
</style>
@endpush

@section('content')

<div class="sale-hero">
    <div class="hero-badge">Limited Time Deals</div>
    <h1>Sale</h1>
    <p>Exclusive discounts on selected apparel and accessories</p>
    <div class="sale-countdown" id="saleCountdown">
        <div class="cd-box"><span class="cd-num" id="cdDays">00</span><span class="cd-label">Days</span></div>
        <div class="cd-box"><span class="cd-num" id="cdHours">00</span><span class="cd-label">Hours</span></div>
        <div class="cd-box"><span class="cd-num" id="cdMins">00</span><span class="cd-label">Mins</span></div>
        <div class="cd-box"><span class="cd-num" id="cdSecs">00</span><span class="cd-label">Secs</span></div>
    </div>
    <div class="hero-btns" style="margin-top:28px">
        <a href="{{ url('/apparel') }}" class="btn-red">Shop Apparel →</a>
        <a href="{{ url('/accessories') }}" class="btn-ghost">Shop Accessories</a>
    </div>
</div>

<div class="products-section">
    <div class="section-header">
        <h2>On Sale Now</h2>
        <p>Grab these deals before they're gone</p>
    </div>
    <div id="saleProductsGrid" class="products-grid">
        <div class="loading">Loading sale items...</div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function escapeHtml(str){if(!str)return'';return str.replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]))}
function formatPrice(p){if(!p)return'Price upon request';return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(p)}

function showSkeletons(grid, count){
    let html='<div class="skeleton-grid">';
    for(let i=0;i<count;i++) html+='<div class="skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div></div>';
    html+='</div>';
    grid.innerHTML=html;
}

// Countdown timer — ends at midnight Sunday each week (PH time)
(function(){
    function getNextSunday(){
        const now=new Date(new Date().toLocaleString('en-US',{timeZone:'Asia/Manila'}));
        const d=new Date(now);
        d.setDate(d.getDate()+(7-d.getDay())%7||7);
        d.setHours(23,59,59,0);
        return d;
    }
    const end=getNextSunday();
    function tick(){
        const now=new Date(new Date().toLocaleString('en-US',{timeZone:'Asia/Manila'}));
        let diff=Math.max(0,Math.floor((end-now)/1000));
        const days=Math.floor(diff/86400);diff%=86400;
        const hrs=Math.floor(diff/3600);diff%=3600;
        const mins=Math.floor(diff/60);
        const secs=diff%60;
        document.getElementById('cdDays').textContent=String(days).padStart(2,'0');
        document.getElementById('cdHours').textContent=String(hrs).padStart(2,'0');
        document.getElementById('cdMins').textContent=String(mins).padStart(2,'0');
        document.getElementById('cdSecs').textContent=String(secs).padStart(2,'0');
    }
    tick();setInterval(tick,1000);
})();

async function loadSaleProducts(){
    const grid=document.getElementById('saleProductsGrid');
    showSkeletons(grid, 8);
    try{
        const res=await fetch('/api/products?sale=1');
        if(!res.ok)throw new Error();
        const products=await res.json();
        if(!products||products.length===0){
            grid.innerHTML='<div class="empty">🏷️ No sale items at the moment — check back soon or <a href="/apparel" style="color:#e53e3e;">browse all apparel</a>.</div>';
            return;
        }
        let html='';
        products.forEach(p=>{
            let img=p.default_image||'https://placehold.co/600x600/eee/aaa?text=No+Image';
            let hov=p.hover_image||img;
            if(img&&!img.startsWith('http')&&!img.startsWith('/'))img='/'+img;
            if(hov&&!hov.startsWith('http')&&!hov.startsWith('/'))hov='/'+hov;
            const outOfStock = p.stock_quantity !== null && p.stock_quantity !== undefined && Number(p.stock_quantity) <= 0;
            const cartBtn = outOfStock
                ? `<button type="button" class="add-cart-btn" disabled>Out of Stock</button>`
                : (p.price ? `<button type="button" class="add-cart-btn" data-id="${p.id}" data-title="${escapeHtml(p.title)}" data-price="${p.sale_price||p.price}" data-image="${img}" onclick="event.preventDefault();">Add to Cart</button>` : '');
            const isWished = window.ICWishlist && window.ICWishlist.has(p.id);
            const wishBtn = `<button type="button" class="wishlist-btn${isWished?' active':''}" data-id="${p.id}" data-title="${escapeHtml(p.title)}" data-price="${p.sale_price||p.price||''}" data-image="${img}" aria-label="${isWished?'Remove from wishlist':'Add to wishlist'}"><svg class="ic-i"><use href="${isWished?'#ic-heart-filled':'#ic-heart'}"></use></svg></button>`;
            const qvBtn = `<button type="button" class="qv-btn" data-id="${p.id}" data-title="${escapeHtml(p.title)}" data-price="${p.sale_price||p.price||''}" data-image="${img}" data-hover="${hov}" data-category="${escapeHtml(p.category||'Collection')}" data-desc="${escapeHtml(p.description||'')}" data-stock="${p.stock_quantity??''}">Quick View</button>`;
            const saleLabel = outOfStock ? 'Out of Stock' : (window.ICSale.onSale(p) ? '-'+window.ICSale.pct(p)+'%' : 'Sale');
            html+=`<a href="/product/${p.id}" class="product-card${outOfStock?' oos':''}">
                <div class="sale-badge">${saleLabel}</div>
                <div class="product-image-wrapper">
                    ${wishBtn}
                    <img class="product-image default-img" src="${img}" alt="${escapeHtml(p.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                    <img class="product-image hover-img" src="${hov}" alt="${escapeHtml(p.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                    ${qvBtn}
                </div>
                <div class="product-info">
                    <div class="product-title">${escapeHtml(p.title)}</div>
                    <div class="product-category">${escapeHtml(p.category||'Collection')}</div>
                    <div class="product-price-wrap"><span class="product-price">${formatPrice(p.sale_price||p.price)}</span>${p.sale_price?`<span class="product-price-orig">${formatPrice(p.price)}</span>`:''}</div>
                    ${cartBtn}
                </div>
            </a>`;
        });
        grid.innerHTML=html;
    }catch(e){
        grid.innerHTML='<div class="empty">🏷️ No sale items at the moment — <a href="/apparel" style="color:#e53e3e;">browse all apparel</a>.</div>';
    }
}
document.addEventListener('DOMContentLoaded',loadSaleProducts);
</script>
@endpush
