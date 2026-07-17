@extends('layouts.store')

@section('title', 'Collaboration — Imprint Customs')

@section('metaDescription', 'Exclusive Imprint Customs collaborations — limited-edition drops with Boys of Aerox, Makina, Secret Fresh and more.')

@push('styles')
<style>
    .collab-hero{background:linear-gradient(135deg,#0a0a0a,#1a1a1a);color:#fff;padding:80px 24px;text-align:center;position:relative;overflow:hidden}
    .collab-hero::after{content:'';position:absolute;bottom:-60px;left:50%;transform:translateX(-50%);width:400px;height:400px;background:radial-gradient(circle,rgba(165,124,76,.12),transparent 70%);pointer-events:none}
    .collab-hero .badge{display:inline-block;background:rgba(165,124,76,.15);border:1px solid rgba(165,124,76,.4);color:var(--gold);font-size:.7rem;padding:5px 14px;border-radius:20px;text-transform:uppercase;letter-spacing:2px;font-weight:600;margin-bottom:20px}
    .collab-hero h1{font-size:clamp(2.2rem,5vw,3rem);font-weight:800;margin-bottom:14px;letter-spacing:-.02em}
    .collab-hero p{color:rgba(255,255,255,.6);font-size:1.05rem;max-width:580px;margin:0 auto;line-height:1.7}

    .collab-tabs{display:flex;justify-content:center;gap:12px;padding:40px 24px 0;flex-wrap:wrap}
    .ctab{background:#f0f0f0;border:none;padding:10px 24px;border-radius:60px;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;text-transform:uppercase;letter-spacing:.5px;font-family:var(--font)}
    .ctab.active{background:#000;color:#fff}
    .ctab:hover:not(.active){background:#e0e0e0}

    .collab-section{max-width:1400px;margin:0 auto;padding:48px 40px 80px}
    .collab-panel{display:none}
    .collab-panel.active{display:block}

    .partner-banner{display:flex;align-items:center;gap:40px;background:var(--bg-soft);border-radius:28px;padding:40px 48px;margin-bottom:48px;flex-wrap:wrap}
    .partner-logo-wrap{flex-shrink:0;width:120px;height:120px;background:#fff;border-radius:20px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(0,0,0,.08);font-size:2.5rem}
    .partner-info{flex:1;min-width:200px}
    .partner-info h2{font-size:1.8rem;font-weight:800;margin-bottom:8px}
    .partner-info p{color:#555;font-size:.95rem;line-height:1.7}
    .partner-badge{display:inline-block;background:var(--gold);color:#fff;font-size:.65rem;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:8px}

    .collab-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px}
    .product-card{background:#fff;border-radius:24px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 8px 18px rgba(0,0,0,.04);transition:transform .3s,box-shadow .3s;display:block}
    .product-card:hover{transform:translateY(-8px);box-shadow:0 20px 40px rgba(0,0,0,.1)}
    .product-image-wrapper{width:100%;aspect-ratio:1/1;overflow:hidden;background:#fafaf8;border-radius:20px;position:relative}
    .product-image{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;transition:opacity .25s}
    .default-img{opacity:1;z-index:1}
    .hover-img{opacity:0;z-index:2}
    .product-card:hover .default-img{opacity:0}
    .product-card:hover .hover-img{opacity:1}
    .product-info{padding:18px 16px 22px;text-align:center}
    .product-title{font-size:.95rem;font-weight:600;margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .product-category{font-size:.7rem;text-transform:uppercase;color:var(--gold);letter-spacing:1px;margin-bottom:6px}
    .product-price{font-size:.9rem;font-weight:600;color:#2c2c2c}
    .loading,.empty{text-align:center;padding:70px;font-size:1.1rem;color:#888;grid-column:1/-1}

    .skeleton-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px}
    .skeleton-card{border-radius:24px;overflow:hidden;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.03)}
    .skeleton-img{width:100%;aspect-ratio:1/1;background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite}
    .skeleton-text{padding:18px 16px}
    .skeleton-line{height:12px;background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;border-radius:6px;margin-bottom:10px}
    .skeleton-line:nth-child(2){width:60%}
    .skeleton-line:nth-child(3){width:40%}
    @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}

    .product-card .add-cart-btn{margin:10px 16px 0;width:calc(100% - 32px);opacity:0;transform:translateY(6px);transition:opacity .2s,transform .2s,background .2s}
    .product-card:hover .add-cart-btn{opacity:1;transform:translateY(0)}

    @media(max-width:1100px){.collab-grid,.skeleton-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){
        .collab-section{padding:40px 24px 60px}
        .collab-grid,.skeleton-grid{grid-template-columns:repeat(2,1fr);gap:18px}
        .partner-banner{padding:28px;gap:24px}
        .product-card .add-cart-btn{opacity:1;transform:translateY(0)}
    }
    @media(max-width:550px){.collab-grid,.skeleton-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="collab-hero">
    <div class="badge">Exclusive Partnerships</div>
    <h1>Our Collaborations</h1>
    <p>Limited edition drops from iconic brand partnerships — Makina, Secret Fresh, and JMAC.</p>
</div>

<div class="collab-tabs">
    <button class="ctab active" data-collab="makina">Makina</button>
    <button class="ctab" data-collab="secretfresh">Secret Fresh</button>
    <button class="ctab" data-collab="jmac">JMAC</button>
</div>

<div class="collab-section">
    <div class="collab-panel active" id="collab-makina">
        <div class="partner-banner">
            <div class="partner-logo-wrap">🏍️</div>
            <div class="partner-info">
                <div class="partner-badge">Official Merchandise</div>
                <h2>Makina Moto PH</h2>
                <p>Official Makina Moto PH merchandise — riding jerseys, apparel, and gear designed for the motorcycle community. Bold graphics, sublimation quality, built for the road.</p>
            </div>
        </div>
        <div id="makina-grid" class="collab-grid"><div class="loading">Loading Makina collection...</div></div>
    </div>

    <div class="collab-panel" id="collab-secretfresh">
        <div class="partner-banner">
            <div class="partner-logo-wrap">✨</div>
            <div class="partner-info">
                <div class="partner-badge">Collaboration</div>
                <h2>Secret Fresh</h2>
                <p>A streetwear and lifestyle collaboration with Secret Fresh — merging motorcycle culture with contemporary street fashion for a bold, distinctive look.</p>
            </div>
        </div>
        <div id="secretfresh-grid" class="collab-grid"><div class="loading">Loading Secret Fresh collection...</div></div>
    </div>

    <div class="collab-panel" id="collab-jmac">
        <div class="partner-banner">
            <div class="partner-logo-wrap">🏆</div>
            <div class="partner-info">
                <div class="partner-badge">Collaboration</div>
                <h2>JMAC</h2>
                <p>Collaborative pieces with JMAC — limited edition drops fusing performance apparel with signature JMAC aesthetics. Exclusively available at Imprint Customs.</p>
            </div>
        </div>
        <div id="jmac-grid" class="collab-grid"><div class="loading">Loading JMAC collection...</div></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function escapeHtml(s){if(!s)return'';return s.replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]))}
function formatPrice(p){if(!p)return'Price upon request';return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(p)}

function showSkeletons(grid, count){
    let html='<div class="skeleton-grid">';
    for(let i=0;i<count;i++) html+='<div class="skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div></div>';
    html+='</div>';
    grid.innerHTML=html;
}

function renderProducts(products, gridId){
    const grid=document.getElementById(gridId);
    if(!products||products.length===0){ grid.innerHTML='<div class="empty">No products in this collection yet.</div>'; return; }
    grid.innerHTML=products.map(p=>{
        let img=p.default_image||'https://placehold.co/600x600/1a1a1a/fff?text=IC';
        let hov=p.hover_image||img;
        if(img&&!img.startsWith('http')&&!img.startsWith('/'))img='/'+img;
        if(hov&&!hov.startsWith('http')&&!hov.startsWith('/'))hov='/'+hov;
        const cartBtn = p.price ? `<button type="button" class="add-cart-btn" data-id="${p.id}" data-title="${escapeHtml(p.title)}" data-price="${p.price}" data-image="${img}" onclick="event.preventDefault();">Add to Cart</button>` : '';
        const isWished = window.ICWishlist && window.ICWishlist.has(p.id);
        const wishBtn = `<button type="button" class="wishlist-btn${isWished?' active':''}" data-id="${p.id}" data-title="${escapeHtml(p.title)}" data-price="${p.price||''}" data-image="${img}" aria-label="${isWished?'Remove from wishlist':'Add to wishlist'}"><svg class="ic-i"><use href="${isWished?'#ic-heart-filled':'#ic-heart'}"></use></svg></button>`;
        const qvBtn = `<button type="button" class="qv-btn" data-id="${p.id}" data-title="${escapeHtml(p.title)}" data-price="${p.price||''}" data-image="${img}" data-hover="${hov}" data-category="${escapeHtml(p.category||'Collaboration')}" data-desc="${escapeHtml(p.description||'')}" data-stock="${p.stock_quantity??''}" data-url="/collaboration/${p.id}">Quick View</button>`;
        return `<a href="/collaboration/${p.id}" class="product-card">
            <div class="product-image-wrapper">
                ${wishBtn}
                <img class="product-image default-img" src="${img}" alt="${escapeHtml(p.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                <img class="product-image hover-img" src="${hov}" alt="${escapeHtml(p.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                ${qvBtn}
            </div>
            <div class="product-info">
                <div class="product-title">${escapeHtml(p.title)}</div>
                <div class="product-category">${escapeHtml(p.category||'Collaboration')}</div>
                <div class="product-price">${formatPrice(p.price)}</div>
                ${cartBtn}
            </div></a>`;
    }).join('');
}
async function loadCollab(brand, gridId){
    const grid=document.getElementById(gridId);
    showSkeletons(grid, 4);
    try{ const res=await fetch('/api/collaborations?brand='+encodeURIComponent(brand)); if(!res.ok)throw new Error(); renderProducts(await res.json(),gridId); }
    catch(e){ document.getElementById(gridId).innerHTML='<div class="empty">No products available in this collection yet.</div>'; }
}
const tabs=document.querySelectorAll('.ctab');
tabs.forEach(tab=>tab.addEventListener('click',()=>{
    tabs.forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.collab-panel').forEach(p=>p.classList.remove('active'));
    tab.classList.add('active');
    document.getElementById('collab-'+tab.dataset.collab).classList.add('active');
}));
function activateBrandFromUrl(){
    const brand=new URLSearchParams(window.location.search).get('brand');
    if(!brand)return;
    const map={'makina':'makina','secret fresh':'secretfresh','jmac':'jmac'};
    const key=map[brand.toLowerCase()];
    if(!key)return;
    const tab=document.querySelector(`.ctab[data-collab="${key}"]`);
    if(!tab)return;
    tabs.forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.collab-panel').forEach(p=>p.classList.remove('active'));
    tab.classList.add('active');
    document.getElementById('collab-'+key).classList.add('active');
}
document.addEventListener('DOMContentLoaded',()=>{
    activateBrandFromUrl();
    loadCollab('Makina','makina-grid');
    loadCollab('Secret Fresh','secretfresh-grid');
    loadCollab('JMAC','jmac-grid');
});
</script>
@endpush
