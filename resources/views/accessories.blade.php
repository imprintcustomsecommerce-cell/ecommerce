<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Imprint Customs - Accessories</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background: #fff; color: #111; }
        
        .header { position: sticky; top: 0; z-index: 1000; background: #000; border-bottom: 1px solid #1a1a1a; }
        .header-inner { max-width: 1400px; margin: 0 auto; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .logo img { height: 48px; width: auto; }
        .nav { display: flex; align-items: center; gap: 32px; font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 500; }
        .nav a { color: #fff; text-decoration: none; padding: 6px 0; }
        .nav a:hover { opacity: 0.85; }
        .icons { display: flex; gap: 20px; font-size: 18px; color: #fff; cursor: pointer; }
        .burger { display: none; font-size: 28px; color: #fff; cursor: pointer; }
        
        .hero { background: linear-gradient(135deg, #f5f3ef 0%, #e8e4dd 100%); padding: 60px 24px; text-align: center; }
        .hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 16px; }
        .hero p { font-size: 1.1rem; color: #4a4a4a; max-width: 680px; margin: 0 auto; }
        
        .filter-bar { max-width: 1400px; margin: 40px auto 0; padding: 0 40px 24px; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; border-bottom: 1px solid #eee; }
        .filter-btn { background: #f0f0f0; border: none; padding: 10px 24px; border-radius: 60px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .filter-btn.active { background: #000; color: #fff; }
        .filter-btn:hover { background: #e0e0e0; }
        
        .products-section { max-width: 1400px; margin: 48px auto 80px; padding: 0 40px; }
        .products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; }
        .product-card { background: #fff; border-radius: 24px; overflow: hidden; text-decoration: none; color: inherit; box-shadow: 0 8px 18px rgba(0,0,0,0.02); transition: transform 0.3s; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .product-image-wrapper { width: 100%; aspect-ratio: 1 / 1; overflow: hidden; background: #fafaf8; border-radius: 20px; }
        .product-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s; }
        .product-card:hover .product-image { transform: scale(1.05); }
        .product-info { padding: 20px 16px 24px; text-align: center; }
        .product-title { font-size: 1rem; font-weight: 600; margin-bottom: 6px; }
        .product-category { font-size: 0.7rem; text-transform: uppercase; color: #a57c4c; letter-spacing: 1px; margin-bottom: 8px; }
        .product-price { font-size: 0.95rem; font-weight: 600; color: #2c2c2c; }
        .loading, .empty { text-align: center; padding: 70px; font-size: 1.1rem; color: #888; grid-column: 1 / -1; }
        .filter-info { text-align: center; margin: 20px 0; font-size: 0.85rem; color: #a57c4c; }
        
        @media (max-width: 900px) {
            .nav { display: none; }
            .burger { display: block; }
            .products-grid { grid-template-columns: repeat(2, 1fr); }
            .filter-bar, .products-section { padding: 0 24px; }
        }
        @media (max-width: 550px) { .products-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<header class="header">
    <div class="header-inner">
        <div class="logo">
            <img src="{{ asset('IMPRINT CUSTOMS LOGO\'S 2.png') }}" alt="Imprint Customs">
        </div>
        <nav class="nav">
            <a href="{{ url('/') }}">Home</a>
            <a href="#">Apparel</a>
            <a href="{{ url('/accessories') }}" style="border-bottom: 2px solid #fff;">Accessories</a>
            <a href="#">Customized Merch</a>
            <a href="#">Collaboration</a>
            <a href="#">More</a>
        </nav>
        <div class="burger" id="burgerBtn">☰</div>
        <div class="icons">
            <span>🔍</span>
            <span>👤</span>
            <span>🛒</span>
        </div>
    </div>
</header>

<div class="hero">
    <h1>Accessories Collection</h1>
    <p>Bags, caps, gadgets, headwear, and more — elevate every detail with premium custom gear.</p>
</div>

<div class="filter-bar" id="filterBar">
    <button class="filter-btn active" data-cat="all">All Accessories</button>
    <button class="filter-btn" data-cat="Bags">Bags</button>
    <button class="filter-btn" data-cat="Caps">Caps</button>
    <button class="filter-btn" data-cat="Gadgets">Gadgets</button>
    <button class="filter-btn" data-cat="Headwear">Headwear</button>
    <button class="filter-btn" data-cat="Helmet">Helmet</button>
    <button class="filter-btn" data-cat="Lighting">Lighting</button>
    <button class="filter-btn" data-cat="Others">Others</button>
</div>
<div class="filter-info" id="filterInfo">✨ Showing all accessories</div>

<section class="products-section">
    <div id="productsGrid" class="products-grid">
        <div class="loading">Loading accessories...</div>
    </div>
</section>

<script>
    function getCategoryFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get('category');
    }

    function formatPrice(price) {
        return new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', minimumFractionDigits: 0 }).format(price);
    }

    async function loadProducts(category) {
        const grid = document.getElementById('productsGrid');
        grid.innerHTML = '<div class="loading">Loading accessories...</div>';
        
        try {
            let url = '/api/accessories';
            if (category && category !== 'all') {
                url += '?category=' + encodeURIComponent(category);
            }
            
            const response = await fetch(url);
            const products = await response.json();
            
            if (!products || products.length === 0) {
                grid.innerHTML = `<div class="empty">🎒 No products found in ${category !== 'all' ? category : ''} category.<br><small>Check back soon for new arrivals!</small></div>`;
                return;
            }
            
            let html = '';
            for (const product of products) {
                let imgUrl = product.default_image || 'https://placehold.co/600x600/eee/aaa?text=No+Image';
                if (imgUrl && !imgUrl.startsWith('http') && !imgUrl.startsWith('https')) {
                    imgUrl = '/' + imgUrl;
                }
                
                html += `<a href="/product/${product.id}" class="product-card">
                    <div class="product-image-wrapper"><img class="product-image" src="${imgUrl}" alt="${product.title}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'"></div>
                    <div class="product-info">
                        <div class="product-title">${escapeHtml(product.title)}</div>
                        <div class="product-category">${escapeHtml(product.category || 'Accessories')}</div>
                        <div class="product-price">${formatPrice(product.price)}</div>
                    </div>
                </a>`;
            }
            grid.innerHTML = html;
        } catch (error) {
            console.error('Error:', error);
            grid.innerHTML = '<div class="empty">⚠️ Unable to load products. Please refresh the page.</div>';
        }
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    function initFilters() {
        const buttons = document.querySelectorAll('.filter-btn');
        const infoDiv = document.getElementById('filterInfo');
        const urlCategory = getCategoryFromUrl();
        
        if (urlCategory && urlCategory !== 'all') {
            buttons.forEach(btn => {
                const cat = btn.getAttribute('data-cat');
                if (cat === urlCategory) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
            infoDiv.innerHTML = `🎯 Showing: ${urlCategory} collection`;
            loadProducts(urlCategory);
        } else {
            loadProducts('all');
        }
        
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-cat');
                const url = new URL(window.location.href);
                if (cat && cat !== 'all') {
                    url.searchParams.set('category', cat);
                } else {
                    url.searchParams.delete('category');
                }
                window.history.pushState({}, '', url);
                
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                infoDiv.innerHTML = cat === 'all' ? '✨ Showing all accessories' : `🎯 Showing: ${cat} collection`;
                loadProducts(cat);
            });
        });
    }
    
    document.addEventListener('DOMContentLoaded', initFilters);
</script>
</body>
</html>