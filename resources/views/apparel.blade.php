@extends('layouts.store')

@section('title', 'Apparel Collection — Imprint Customs')

@push('styles')
<style>
    .filter-bar{max-width:1400px;margin:40px auto 0;padding:0 40px 24px;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;border-bottom:1px solid #eee}
    .filter-btn{background:#f0f0f0;border:none;padding:10px 24px;border-radius:60px;font-size:14px;font-weight:500;cursor:pointer;transition:all .2s;font-family:var(--font)}
    .filter-btn.active{background:#000;color:#fff}
    .filter-btn:hover:not(.active){background:#e0e0e0}
    .filter-info{text-align:center;margin:20px 0;font-size:.85rem;color:var(--gold)}

    .products-section{max-width:1400px;margin:48px auto 80px;padding:0 40px}
    .products-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:32px}
    .product-card{background:#fff;border-radius:24px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 8px 18px rgba(0,0,0,.02);transition:transform .3s,box-shadow .3s;display:block}
    .product-card:hover{transform:translateY(-8px);box-shadow:0 20px 40px rgba(0,0,0,.1)}
    .product-image-wrapper{width:100%;aspect-ratio:1/1;overflow:hidden;background:#fafaf8;border-radius:20px;position:relative}
    .product-image{width:100%;height:100%;object-fit:cover;position:absolute;top:0;left:0;transition:opacity .25s ease-in-out}
    .default-img{opacity:1;z-index:1}
    .hover-img{opacity:0;z-index:2}
    .product-card:hover .default-img{opacity:0}
    .product-card:hover .hover-img{opacity:1}
    .product-info{padding:20px 16px 24px;text-align:center}
    .product-title{font-size:1rem;font-weight:600;margin-bottom:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .product-category{font-size:.7rem;text-transform:uppercase;color:var(--gold);letter-spacing:1px;margin-bottom:8px}
    .product-price{font-size:.95rem;font-weight:600;color:#2c2c2c}
    .loading,.empty{text-align:center;padding:70px;font-size:1.1rem;color:#888;grid-column:1/-1}

    @media(max-width:1100px){.products-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){
        .products-grid{grid-template-columns:repeat(2,1fr);gap:20px}
        .filter-bar,.products-section{padding:0 24px}
    }
    @media(max-width:550px){.products-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')

<div class="page-hero">
    <h1 id="pageTitle">Apparel Collection</h1>
    <p>Premium quality apparel for every style and occasion — shirts, hoodies, activewear, and more.</p>
</div>

<div class="filter-bar" id="filterBar">
    <button class="filter-btn active" data-cat="all">All Apparel</button>
    <button class="filter-btn" data-cat="Long Sleeves">Long Sleeves</button>
    <button class="filter-btn" data-cat="Shirts">Shirts</button>
    <button class="filter-btn" data-cat="Polo Shirts">Polo Shirts</button>
    <button class="filter-btn" data-cat="Hoodies & Jackets">Hoodies & Jackets</button>
    <button class="filter-btn" data-cat="Bottoms">Bottoms</button>
    <button class="filter-btn" data-cat="Tank Tops">Tank Tops</button>
    <button class="filter-btn" data-cat="Activewear">Activewear</button>
</div>
<div class="filter-info" id="filterInfo">✨ Showing all apparel</div>

<section class="products-section">
    <div id="productsGrid" class="products-grid">
        <div class="loading">Loading apparel...</div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    function getCategoryFromUrl(){return new URLSearchParams(window.location.search).get('category')}
    function formatPrice(price){if(!price)return'Price upon request';return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0}).format(price)}
    function escapeHtml(str){if(!str)return'';return str.replace(/[&<>]/g,m=>m==='&'?'&amp;':m==='<'?'&lt;':'&gt;')}

    async function loadProducts(category){
        const grid=document.getElementById('productsGrid');
        grid.innerHTML='<div class="loading">Loading apparel...</div>';
        try{
            let url='/api/apparel';
            if(category&&category!=='all')url+='?category='+encodeURIComponent(category);
            const response=await fetch(url);
            if(!response.ok)throw new Error(`HTTP error! status: ${response.status}`);
            const products=await response.json();
            if(!products||products.length===0){
                grid.innerHTML=`<div class="empty">👕 No products found${category!=='all'?' in '+escapeHtml(category)+' category':''}.<br><small>Check back soon for new arrivals!</small></div>`;
                return;
            }
            let html='';
            for(const product of products){
                let defaultImg=product.default_image||'https://placehold.co/600x600/eee/aaa?text=No+Image';
                let hoverImg=product.hover_image||product.default_image||'https://placehold.co/600x600/eee/aaa?text=No+Image';
                if(defaultImg&&!defaultImg.startsWith('http')&&!defaultImg.startsWith('/'))defaultImg='/'+defaultImg;
                if(hoverImg&&!hoverImg.startsWith('http')&&!hoverImg.startsWith('/'))hoverImg='/'+hoverImg;
                html+=`<a href="/product/${product.id}" class="product-card">
                    <div class="product-image-wrapper">
                        <img class="product-image default-img" src="${defaultImg}" alt="${escapeHtml(product.title)}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                        <img class="product-image hover-img" src="${hoverImg}" alt="${escapeHtml(product.title)}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                    </div>
                    <div class="product-info">
                        <div class="product-title">${escapeHtml(product.title)}</div>
                        <div class="product-category">${escapeHtml(product.category||'Apparel')}</div>
                        <div class="product-price">${formatPrice(product.price)}</div>
                    </div>
                </a>`;
            }
            grid.innerHTML=html;
        }catch(error){
            console.error('Error:',error);
            grid.innerHTML='<div class="empty">⚠️ Unable to load products. Please refresh the page.</div>';
        }
    }

    function initFilters(){
        const buttons=document.querySelectorAll('.filter-btn');
        const infoDiv=document.getElementById('filterInfo');
        const titleEl=document.getElementById('pageTitle');
        const urlCategory=getCategoryFromUrl();
        if(urlCategory&&urlCategory!=='all'){
            buttons.forEach(btn=>btn.classList.toggle('active',btn.getAttribute('data-cat')===urlCategory));
            infoDiv.innerHTML=`🎯 Showing: ${escapeHtml(urlCategory)} collection`;
            titleEl.textContent=urlCategory;
            loadProducts(urlCategory);
        }else{
            titleEl.textContent='Apparel Collection';
            loadProducts('all');
        }
        buttons.forEach(btn=>{
            btn.addEventListener('click',()=>{
                const cat=btn.getAttribute('data-cat');
                const url=new URL(window.location.href);
                cat&&cat!=='all'?url.searchParams.set('category',cat):url.searchParams.delete('category');
                window.history.pushState({},'',url);
                buttons.forEach(b=>b.classList.remove('active'));
                btn.classList.add('active');
                infoDiv.innerHTML=cat==='all'?'✨ Showing all apparel':`🎯 Showing: ${escapeHtml(cat)} collection`;
                titleEl.textContent=cat==='all'?'Apparel Collection':cat;
                loadProducts(cat);
            });
        });
    }

    document.addEventListener('DOMContentLoaded',initFilters);
</script>
@endpush
