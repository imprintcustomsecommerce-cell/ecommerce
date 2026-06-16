@extends('layouts.store')

@section('title', 'Sale — Imprint Customs')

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

    @media(max-width:1100px){.products-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){
        .products-grid{grid-template-columns:repeat(2,1fr);gap:20px}
        .products-section{padding:0 24px}
    }
    @media(max-width:550px){ .products-grid{grid-template-columns:1fr} }
</style>
@endpush

@section('content')

<div class="sale-hero">
    <div class="hero-badge">Limited Time Deals</div>
    <h1>Sale</h1>
    <p>Exclusive discounts on selected apparel and accessories</p>
    <div class="hero-btns">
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
function escapeHtml(str){if(!str)return'';return str.replace(/[&<>]/g,m=>m==='&'?'&amp;':m==='<'?'&lt;':'&gt;')}
function formatPrice(p){if(!p)return'Price upon request';return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0}).format(p)}

async function loadSaleProducts(){
    const grid=document.getElementById('saleProductsGrid');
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
            html+=`<a href="/product/${p.id}" class="product-card">
                <div class="sale-badge">Sale</div>
                <div class="product-image-wrapper">
                    <img class="product-image default-img" src="${img}" alt="${escapeHtml(p.title)}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                    <img class="product-image hover-img" src="${hov}" alt="${escapeHtml(p.title)}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                </div>
                <div class="product-info">
                    <div class="product-title">${escapeHtml(p.title)}</div>
                    <div class="product-category">${escapeHtml(p.category||'Collection')}</div>
                    <div class="product-price-wrap"><span class="product-price">${formatPrice(p.sale_price||p.price)}</span>${p.sale_price?`<span class="product-price-orig">${formatPrice(p.price)}</span>`:''}</div>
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
