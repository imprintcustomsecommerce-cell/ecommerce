@extends('layouts.store')

@section('title', 'Apparel Collection — Imprint Customs')

@section('metaDescription', 'Shop the full Imprint Customs apparel line — riding jerseys, tees, hoodies and more. Premium moto & lifestyle wear, made in Antipolo since 2013.')

@push('styles')
<style>
    .filter-bar{max-width:1400px;margin:40px auto 0;padding:0 40px 24px;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;border-bottom:1px solid #eee}
    .filter-btn{background:#f0f0f0;border:none;padding:10px 24px;border-radius:60px;font-size:14px;font-weight:500;cursor:pointer;transition:all .2s;font-family:var(--font)}
    .filter-btn.active{background:#000;color:#fff}
    .filter-btn:hover:not(.active){background:#e0e0e0}
    .filter-info{text-align:center;margin:20px 0;font-size:.85rem;color:var(--gold);display:flex;align-items:center;justify-content:center;gap:16px;flex-wrap:wrap}
    .sort-select{border:1px solid #ddd;border-radius:10px;padding:7px 14px;font-size:13px;font-family:var(--font);background:#fff;cursor:pointer;outline:none}
    .sort-select:focus{border-color:var(--gold)}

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
    .product-count{text-align:center;font-size:.82rem;color:#999;margin-bottom:24px}

    /* skeleton loading */
    .skeleton-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:32px}
    .skeleton-card{border-radius:24px;overflow:hidden;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.03)}
    .skeleton-img{width:100%;aspect-ratio:1/1;background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite}
    .skeleton-text{padding:20px 16px}
    .skeleton-line{height:12px;background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;border-radius:6px;margin-bottom:10px}
    .skeleton-line:nth-child(2){width:60%}
    .skeleton-line:nth-child(3){width:40%}
    @keyframes shimmer{0%{background-position:200% 0}100%{background-position:-200% 0}}

    /* add to cart on card */
    .product-card .add-cart-btn{margin:12px 16px 0;width:calc(100% - 32px);opacity:0;transform:translateY(6px);transition:opacity .2s,transform .2s,background .2s}
    .product-card:hover .add-cart-btn{opacity:1;transform:translateY(0)}
    .product-info{padding:16px 16px 20px;text-align:center}

    @media(max-width:1100px){.products-grid,.skeleton-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:900px){
        .products-grid,.skeleton-grid{grid-template-columns:repeat(2,1fr);gap:20px}
        .filter-bar,.products-section{padding:0 24px}
        .product-card .add-cart-btn{opacity:1;transform:translateY(0)}
    }
    @media(max-width:550px){.products-grid,.skeleton-grid{grid-template-columns:1fr}}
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
<div class="filter-info" id="filterInfo">
    <span id="filterText">✨ Showing all apparel</span>
    <select class="sort-select" id="sortSelect">
        <option value="default">Sort: Default</option>
        <option value="price-asc">Price: Low → High</option>
        <option value="price-desc">Price: High → Low</option>
        <option value="name-asc">Name: A → Z</option>
    </select>
</div>

<section class="products-section">
    <div id="productsGrid" class="products-grid">
        <div class="loading">Loading apparel...</div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    let _loadedProducts = [];
    function getCategoryFromUrl(){return new URLSearchParams(window.location.search).get('category')}
    function formatPrice(price){if(!price)return'Price upon request';return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(price)}
    function escapeHtml(str){if(!str)return'';return str.replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]))}

    function sortProducts(products, sortBy){
        const arr = [...products];
        const eff = p => Number(window.ICSale.effective(p));
        if(sortBy==='price-asc') arr.sort((a,b)=>(eff(a)||9999999)-(eff(b)||9999999));
        else if(sortBy==='price-desc') arr.sort((a,b)=>(eff(b)||0)-(eff(a)||0));
        else if(sortBy==='name-asc') arr.sort((a,b)=>(a.title||'').localeCompare(b.title||''));
        return arr;
    }

    function showSkeletons(grid, count){
        let html='<div class="skeleton-grid">';
        for(let i=0;i<count;i++) html+='<div class="skeleton-card"><div class="skeleton-img"></div><div class="skeleton-text"><div class="skeleton-line"></div><div class="skeleton-line"></div><div class="skeleton-line"></div></div></div>';
        html+='</div>';
        grid.innerHTML=html;
    }

    async function loadProducts(category){
        const grid=document.getElementById('productsGrid');
        showSkeletons(grid, 8);
        try{
            let url='/api/apparel';
            if(category&&category!=='all')url+='?category='+encodeURIComponent(category);
            const response=await fetch(url);
            if(!response.ok)throw new Error(`HTTP error! status: ${response.status}`);
            const products=await response.json();
            if(!products||products.length===0){
                grid.innerHTML=`<div class="empty">No products found${category!=='all'?' in '+escapeHtml(category)+' category':''}.<br><small>Check back soon for new arrivals!</small></div>`;
                document.getElementById('filterText').innerHTML='';
                return;
            }
            const filterText=document.getElementById('filterText');
            filterText.innerHTML=(category&&category!=='all'?'Showing: '+escapeHtml(category):'All apparel')+` &middot; <strong>${products.length}</strong> items`;
            _loadedProducts = products;
            renderGrid(products);
        }catch(error){
            console.error('Error:',error);
            grid.innerHTML='<div class="empty">Unable to load products. Please refresh the page.</div>';
        }
    }

    function renderGrid(products){
        const grid=document.getElementById('productsGrid');
        const sortBy=document.getElementById('sortSelect').value;
        const sorted = sortProducts(products, sortBy);
        if(!sorted.length){ grid.innerHTML='<div class="empty">No products found.</div>'; return; }
            let html='';
            for(const product of sorted){
                let defaultImg=product.default_image||'https://placehold.co/600x600/eee/aaa?text=No+Image';
                let hoverImg=product.hover_image||product.default_image||'https://placehold.co/600x600/eee/aaa?text=No+Image';
                if(defaultImg&&!defaultImg.startsWith('http')&&!defaultImg.startsWith('/'))defaultImg='/'+defaultImg;
                if(hoverImg&&!hoverImg.startsWith('http')&&!hoverImg.startsWith('/'))hoverImg='/'+hoverImg;
                const outOfStock = product.stock_quantity !== null && product.stock_quantity !== undefined && Number(product.stock_quantity) <= 0;
                const effPrice = window.ICSale.effective(product);
                const cartBtn = outOfStock
                    ? `<button type="button" class="add-cart-btn" disabled>Out of Stock</button>`
                    : (product.price ? `<button type="button" class="add-cart-btn" data-id="${product.id}" data-title="${escapeHtml(product.title)}" data-price="${effPrice}" data-image="${defaultImg}" onclick="event.preventDefault();">Add to Cart</button>` : '');
                const isWished = window.ICWishlist && window.ICWishlist.has(product.id);
                const wishBtn = `<button type="button" class="wishlist-btn${isWished?' active':''}" data-id="${product.id}" data-title="${escapeHtml(product.title)}" data-price="${effPrice||''}" data-image="${defaultImg}" aria-label="${isWished?'Remove from wishlist':'Add to wishlist'}"><svg class="ic-i"><use href="${isWished?'#ic-heart-filled':'#ic-heart'}"></use></svg></button>`;
                const qvBtn = `<button type="button" class="qv-btn" data-id="${product.id}" data-title="${escapeHtml(product.title)}" data-price="${effPrice||''}" data-image="${defaultImg}" data-hover="${hoverImg}" data-category="${escapeHtml(product.category||'Apparel')}" data-desc="${escapeHtml(product.description||'')}" data-stock="${product.stock_quantity??''}">Quick View</button>`;
                html+=`<a href="/product/${product.id}" class="product-card${outOfStock?' oos':''}">
                    <div class="product-image-wrapper">
                        ${outOfStock ? '<div class="oos-badge">Out of Stock</div>' : window.ICSale.badgeHtml(product)}
                        ${wishBtn}
                        <img class="product-image default-img" src="${defaultImg}" alt="${escapeHtml(product.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                        <img class="product-image hover-img" src="${hoverImg}" alt="${escapeHtml(product.title)}" loading="lazy" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                        ${qvBtn}
                    </div>
                    <div class="product-info">
                        <div class="product-title">${escapeHtml(product.title)}</div>
                        <div class="product-category">${escapeHtml(product.category||'Apparel')}</div>
                        ${window.ICSale.priceHtml(product, formatPrice)}
                        ${cartBtn}
                    </div>
                </a>`;
            }
            grid.innerHTML=html;
    }

    document.getElementById('sortSelect').addEventListener('change', ()=>{ if(_loadedProducts.length) renderGrid(_loadedProducts); });

    function initFilters(){
        const buttons=document.querySelectorAll('.filter-btn');
        const filterText=document.getElementById('filterText');
        const titleEl=document.getElementById('pageTitle');
        const urlCategory=getCategoryFromUrl();
        if(urlCategory&&urlCategory!=='all'){
            buttons.forEach(btn=>btn.classList.toggle('active',btn.getAttribute('data-cat')===urlCategory));
            filterText.innerHTML=`🎯 Showing: ${escapeHtml(urlCategory)} collection`;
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
                filterText.innerHTML=cat==='all'?'✨ Showing all apparel':`🎯 Showing: ${escapeHtml(cat)} collection`;
                titleEl.textContent=cat==='all'?'Apparel Collection':cat;
                document.getElementById('sortSelect').value='default';
                loadProducts(cat);
            });
        });
    }

    document.addEventListener('DOMContentLoaded',initFilters);
</script>
@endpush
