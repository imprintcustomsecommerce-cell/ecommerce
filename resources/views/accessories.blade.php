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
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background: #fff; color: #111; overflow-x: hidden; }

        /* ===== HEADER ===== */
        .header { position: sticky; top: 0; z-index: 1000; background: #000; border-bottom: 1px solid #1a1a1a; }
        .header-inner { max-width: 1400px; margin: 0 auto; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .logo { flex-shrink: 0; text-decoration: none; }
        .logo img { height: 48px; width: auto; display: block; }
        .nav { display: flex; align-items: center; gap: 32px; font-size: 13px; letter-spacing: 0.1em; text-transform: uppercase; font-weight: 500; }
        .nav a { color: #fff; text-decoration: none; padding: 6px 0; position: relative; transition: opacity 0.2s; }
        .nav a:hover { opacity: 0.85; }
        .nav a::after { content: ""; position: absolute; left: 0; bottom: -2px; width: 0%; height: 1.5px; background: #fff; transition: 0.2s ease; }
        .nav a:hover::after { width: 100%; }
        .icons { display: flex; gap: 20px; font-size: 18px; color: #fff; cursor: pointer; flex-shrink: 0; }
        .icons span { transition: opacity 0.2s; cursor: pointer; }
        .icons span:hover { opacity: 0.7; }
        .burger { display: none; font-size: 28px; color: #fff; cursor: pointer; user-select: none; padding: 0 4px; }

        /* ===== DROPDOWN ===== */
        .dropdown { position: relative; }
        .dropdown-menu {
            position: absolute; top: calc(100% + 12px); left: 50%; transform: translateX(-50%) translateY(6px);
            min-width: 220px; background: #0a0a0a; border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px; padding: 12px 0;
            opacity: 0; visibility: hidden; transition: all 0.2s ease; z-index: 1200;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .dropdown.active .dropdown-menu { opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .dropdown-title { padding: 8px 20px; font-size: 11px; letter-spacing: 1px; color: #a57c4c; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 8px; text-transform: uppercase; font-weight: 600; }
        .dropdown-menu a { display: block; padding: 10px 20px; color: #fff; text-transform: none; letter-spacing: normal; font-size: 14px; font-weight: 400; transition: background 0.15s; text-decoration: none; }
        .dropdown-menu a::after { display: none; }
        .dropdown-menu a:hover { background: rgba(255,255,255,0.07); }

        /* ===== DRAWER ===== */
        .drawer { position: fixed; top: 0; right: -100%; width: min(85%, 360px); height: 100vh; background: #0a0a0a; color: #fff; z-index: 2100; transition: right 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1); box-shadow: -8px 0 30px rgba(0,0,0,0.6); display: flex; flex-direction: column; overflow-y: auto; }
        .drawer.active { right: 0; }
        .drawer-stack { position: relative; width: 100%; height: 100%; overflow: hidden; }
        .drawer-view { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: #0a0a0a; padding: 28px 22px; display: flex; flex-direction: column; transform: translateX(100%); opacity: 0; transition: transform 0.28s ease, opacity 0.25s ease; overflow-y: auto; visibility: hidden; }
        .drawer-view.active { transform: translateX(0); opacity: 1; visibility: visible; }
        .drawer-header { display: flex; justify-content: space-between; align-items: center; font-size: 18px; font-weight: 500; letter-spacing: 1px; padding-bottom: 18px; margin-bottom: 24px; border-bottom: 1px solid rgba(255,255,255,0.15); }
        .drawer-header .back-btn { cursor: pointer; font-size: 16px; font-weight: 400; display: flex; align-items: center; gap: 6px; opacity: 0.75; transition: opacity 0.2s; }
        .drawer-header .back-btn:hover { opacity: 1; }
        .close-drawer-x { font-size: 26px; cursor: pointer; line-height: 1; opacity: 0.8; transition: opacity 0.2s; }
        .close-drawer-x:hover { opacity: 1; }
        .drawer-nav { display: flex; flex-direction: column; gap: 6px; }
        .drawer-nav a { color: #fff; text-decoration: none; padding: 14px 0; font-size: 18px; font-weight: 450; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center; transition: padding-left 0.2s; }
        .drawer-nav a:active { padding-left: 6px; background: rgba(255,255,255,0.05); }
        .sub-link { font-size: 20px; font-weight: 300; opacity: 0.7; }
        .submenu-items { display: flex; flex-direction: column; gap: 2px; margin-top: 12px; }
        .submenu-items a { padding: 14px 0 14px 12px; font-size: 17px; border-bottom: 1px solid rgba(255,255,255,0.06); justify-content: flex-start; gap: 12px; color: #fff; text-decoration: none; display: flex; transition: background 0.2s; }
        .submenu-items a:hover { background: rgba(255,255,255,0.05); }
        .submenu-items a::before { content: "—"; opacity: 0.5; margin-right: 12px; font-weight: 300; }

        /* ===== OVERLAY ===== */
        .overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.75); backdrop-filter: blur(4px); opacity: 0; visibility: hidden; transition: opacity 0.25s ease, visibility 0.25s; z-index: 2000; cursor: pointer; }
        .overlay.active { opacity: 1; visibility: visible; }

        /* ===== SEARCH MODAL ===== */
        .search-modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 3000; display: flex; align-items: flex-start; justify-content: center; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; }
        .search-modal.active { opacity: 1; visibility: visible; }
        .search-container { width: 100%; max-width: 800px; margin: 100px 20px; background: #fff; border-radius: 32px; overflow: hidden; transform: translateY(-30px); transition: transform 0.3s ease; }
        .search-modal.active .search-container { transform: translateY(0); }
        .search-header { padding: 24px 30px; background: #f8f8f8; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center; }
        .search-header h3 { font-size: 20px; font-weight: 600; color: #111; }
        .close-search { font-size: 28px; cursor: pointer; color: #666; transition: color 0.2s; line-height: 1; }
        .close-search:hover { color: #000; }
        .search-input-wrapper { padding: 30px; border-bottom: 1px solid #e0e0e0; }
        .search-input-wrapper input { width: 100%; padding: 16px 20px; font-size: 18px; border: 2px solid #e0e0e0; border-radius: 60px; outline: none; transition: border-color 0.2s; }
        .search-input-wrapper input:focus { border-color: #a57c4c; }
        .search-results { max-height: 500px; overflow-y: auto; padding: 20px 30px; }
        .search-result-item { display: flex; align-items: center; gap: 20px; padding: 15px; border-bottom: 1px solid #f0f0f0; text-decoration: none; color: #111; transition: background 0.2s; cursor: pointer; }
        .search-result-item:hover { background: #f8f8f8; }
        .search-result-image { width: 60px; height: 60px; object-fit: cover; border-radius: 12px; }
        .search-result-info h4 { font-size: 16px; font-weight: 600; margin-bottom: 6px; }
        .search-result-info p { font-size: 14px; color: #666; }
        .search-result-price { margin-left: auto; font-weight: 600; color: #a57c4c; }
        .no-results { text-align: center; padding: 40px; color: #999; }

        /* ===== HERO ===== */
        .hero { background: linear-gradient(135deg, #f5f3ef 0%, #e8e4dd 100%); padding: 60px 24px; text-align: center; }
        .hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 16px; }
        .hero p { font-size: 1.1rem; color: #4a4a4a; max-width: 680px; margin: 0 auto; }

        /* ===== FILTERS ===== */
        .filter-bar { max-width: 1400px; margin: 40px auto 0; padding: 0 40px 24px; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; border-bottom: 1px solid #eee; }
        .filter-btn { background: #f0f0f0; border: none; padding: 10px 24px; border-radius: 60px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .filter-btn.active { background: #000; color: #fff; }
        .filter-btn:hover:not(.active) { background: #e0e0e0; }
        .filter-info { text-align: center; margin: 20px 0; font-size: 0.85rem; color: #a57c4c; }

        /* ===== PRODUCTS ===== */
        .products-section { max-width: 1400px; margin: 48px auto 80px; padding: 0 40px; }
        .products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; }
        .product-card { background: #fff; border-radius: 24px; overflow: hidden; text-decoration: none; color: inherit; box-shadow: 0 8px 18px rgba(0,0,0,0.02); transition: transform 0.3s, box-shadow 0.3s; display: block; }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .product-image-wrapper { width: 100%; aspect-ratio: 1 / 1; overflow: hidden; background: #fafaf8; border-radius: 20px; position: relative; }
        .product-image { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; transition: opacity 0.25s ease-in-out; }
        .default-img { opacity: 1; z-index: 1; }
        .hover-img { opacity: 0; z-index: 2; }
        .product-card:hover .default-img { opacity: 0; }
        .product-card:hover .hover-img { opacity: 1; }
        .product-info { padding: 20px 16px 24px; text-align: center; }
        .product-title { font-size: 1rem; font-weight: 600; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-category { font-size: 0.7rem; text-transform: uppercase; color: #a57c4c; letter-spacing: 1px; margin-bottom: 8px; }
        .product-price { font-size: 0.95rem; font-weight: 600; color: #2c2c2c; }
        .loading, .empty { text-align: center; padding: 70px; font-size: 1.1rem; color: #888; grid-column: 1 / -1; }

        /* ===== FOOTER ===== */
        .footer { background: #0a0a0a; color: #fff; padding: 64px 40px 32px; margin-top: 80px; }
        .footer-inner { max-width: 1400px; margin: 0 auto; }
        .footer-top { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 48px; padding-bottom: 48px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .footer-brand p { color: #aaa; font-size: 0.9rem; line-height: 1.7; margin-top: 16px; max-width: 300px; }
        .footer-brand img { height: 40px; filter: brightness(0) invert(1); }
        .footer-col h4 { font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 600; color: #a57c4c; margin-bottom: 20px; }
        .footer-col a { display: block; color: #bbb; text-decoration: none; font-size: 0.9rem; margin-bottom: 12px; transition: color 0.2s; }
        .footer-col a:hover { color: #fff; }
        .footer-bottom { display: flex; justify-content: space-between; align-items: center; padding-top: 28px; flex-wrap: wrap; gap: 12px; }
        .footer-bottom p { font-size: 0.8rem; color: #666; }
        .footer-socials { display: flex; gap: 16px; }
        .footer-socials a { color: #666; text-decoration: none; font-size: 18px; transition: color 0.2s; }
        .footer-socials a:hover { color: #fff; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1100px) { .products-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 900px) {
            .nav { display: none; }
            .burger { display: block; }
            .header-inner { padding: 12px 20px; }
            .logo img { height: 42px; }
            .products-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
            .filter-bar, .products-section { padding: 0 24px; }
            .hero h1 { font-size: 2rem; }
            .footer-top { grid-template-columns: 1fr 1fr; gap: 32px; }
            .footer { padding: 48px 24px 28px; }
        }
        @media (max-width: 550px) {
            .products-grid { grid-template-columns: 1fr; }
            .footer-top { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header-inner">
        <a class="logo" href="{{ url('/') }}">
            <img src="{{ asset('IMPRINT CUSTOMS LOGO\'S 2.png') }}" alt="Imprint Customs" onerror="this.onerror=null; this.src='https://placehold.co/200x60/111/fff?text=IMPRINT+CUSTOMS';">
        </a>
        <nav class="nav">
            <div class="dropdown">
                <a href="{{ url('/apparel') }}">Apparel</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">APPAREL COLLECTION</div>
                    <a href="{{ url('/apparel?category=Long Sleeves') }}">Long Sleeves</a>
                    <a href="{{ url('/apparel?category=Shirts') }}">Shirts</a>
                    <a href="{{ url('/apparel?category=Polo Shirts') }}">Polo Shirts</a>
                    <a href="{{ url('/apparel?category=Hoodies & Jackets') }}">Hoodies & Jackets</a>
                    <a href="{{ url('/apparel?category=Bottoms') }}">Bottoms</a>
                    <a href="{{ url('/apparel?category=Tank Tops') }}">Tank Tops</a>
                    <a href="{{ url('/apparel?category=Activewear') }}">Activewear</a>
                    <a href="{{ url('/apparel?category=All Items') }}">All Items</a>
                </div>
            </div>
            <div class="dropdown">
                <a href="{{ url('/accessories') }}" style="border-bottom: 2px solid #fff;">Accessories</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">ACCESSORIES</div>
                    <a href="{{ url('/accessories?category=Bags') }}">Bags</a>
                    <a href="{{ url('/accessories?category=Caps') }}">Caps</a>
                    <a href="{{ url('/accessories?category=Gadgets') }}">Gadgets</a>
                    <a href="{{ url('/accessories?category=Headwear') }}">Headwear</a>
                    <a href="{{ url('/accessories?category=Helmet') }}">Helmet</a>
                    <a href="{{ url('/accessories?category=Lighting') }}">Lighting</a>
                    <a href="{{ url('/accessories?category=Others') }}">Others</a>
                </div>
            </div>
            <a href="{{ url('/customized') }}">Customized Merch</a>
            <div class="dropdown">
                <a href="#">Collaboration</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">COLLABORATION</div>
                    <a href="{{ url('/collaboration?brand=Makina') }}">Makina</a>
                    <a href="{{ url('/collaboration?brand=Secret Fresh') }}">Secret Fresh</a>
                    <a href="{{ url('/collaboration?brand=JMAC') }}">JMAC</a>
                </div>
            </div>
            <div class="dropdown">
                <a href="#">More</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">MORE</div>
                    <a href="{{ url('/faqs') }}">FAQs</a>
                    <a href="{{ url('/sizechart') }}">Size Chart</a>
                    <a href="{{ url('/locations') }}">Locations</a>
                    <a href="{{ url('/sale') }}">Sale</a>
                    <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
                </div>
            </div>
        </nav>
        <div class="burger" id="burgerBtn">☰</div>
        <div class="icons">
            <span id="searchIcon">🔍</span>
            <span>👤</span>
            <span>🛒</span>
        </div>
    </div>
</header>

<div class="overlay" id="overlay"></div>

<!-- Mobile Drawer -->
<aside class="drawer" id="drawer">
    <div class="drawer-stack">
        <div class="drawer-view active" id="mainMenuView">
            <div class="drawer-header">
                <span>MENU</span>
                <span class="close-drawer-x" id="closeDrawerBtn">✕</span>
            </div>
            <nav class="drawer-nav" id="mainDrawerNav">
                <a href="#" data-submenu="apparelSub">Apparel <span class="sub-link">›</span></a>
                <a href="{{ url('/accessories') }}" data-submenu="accessoriesSub">Accessories <span class="sub-link">›</span></a>
                <a href="{{ url('/customized') }}">Customized Merch</a>
                <a href="#" data-submenu="collabSub">Collaboration <span class="sub-link">›</span></a>
                <a href="#" data-submenu="moreSub">More <span class="sub-link">›</span></a>
            </nav>
        </div>
        <div class="drawer-view" id="apparelSub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">← Back</span>
                <span class="close-drawer-x close-sub-x">✕</span>
            </div>
            <div class="submenu-items">
                <a href="{{ url('/apparel?category=Long Sleeves') }}">Long Sleeves</a>
                <a href="{{ url('/apparel?category=Shirts') }}">Shirts</a>
                <a href="{{ url('/apparel?category=Polo Shirts') }}">Polo Shirts</a>
                <a href="{{ url('/apparel?category=Hoodies & Jackets') }}">Hoodies & Jackets</a>
                <a href="{{ url('/apparel?category=Bottoms') }}">Bottoms</a>
                <a href="{{ url('/apparel?category=Tank Tops') }}">Tank Tops</a>
                <a href="{{ url('/apparel?category=Activewear') }}">Activewear</a>
                <a href="{{ url('/apparel?category=All Items') }}">All Items</a>
            </div>
        </div>
        <div class="drawer-view" id="accessoriesSub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">← Back</span>
                <span class="close-drawer-x close-sub-x">✕</span>
            </div>
            <div class="submenu-items">
                <a href="{{ url('/accessories?category=Bags') }}">Bags</a>
                <a href="{{ url('/accessories?category=Caps') }}">Caps</a>
                <a href="{{ url('/accessories?category=Gadgets') }}">Gadgets</a>
                <a href="{{ url('/accessories?category=Headwear') }}">Headwear</a>
                <a href="{{ url('/accessories?category=Helmet') }}">Helmet</a>
                <a href="{{ url('/accessories?category=Lighting') }}">Lighting</a>
                <a href="{{ url('/accessories?category=Others') }}">Others</a>
            </div>
        </div>
        <div class="drawer-view" id="collabSub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">← Back</span>
                <span class="close-drawer-x close-sub-x">✕</span>
            </div>
            <div class="submenu-items">
                <a href="{{ url('/collaboration?brand=Makina') }}">Makina</a>
                <a href="{{ url('/collaboration?brand=Secret Fresh') }}">Secret Fresh</a>
                <a href="{{ url('/collaboration?brand=JMAC') }}">JMAC</a>
            </div>
        </div>
        <div class="drawer-view" id="moreSub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">← Back</span>
                <span class="close-drawer-x close-sub-x">✕</span>
            </div>
            <div class="submenu-items">
                <a href="{{ url('/faqs') }}">FAQs</a>
                <a href="{{ url('/sizechart') }}">Size Chart</a>
                <a href="{{ url('/locations') }}">Locations</a>
                <a href="{{ url('/sale') }}">Sale</a>
                <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
            </div>
        </div>
    </div>
</aside>

<!-- Search Modal -->
<div class="search-modal" id="searchModal">
    <div class="search-container">
        <div class="search-header">
            <h3>Search Products</h3>
            <span class="close-search" id="closeSearchBtn">✕</span>
        </div>
        <div class="search-input-wrapper">
            <input type="text" id="searchInput" placeholder="Search for bags, caps, gadgets..." autocomplete="off">
        </div>
        <div id="searchResults" class="search-results">
            <div class="no-results">🔍 Start typing to search products...</div>
        </div>
    </div>
</div>

<div class="hero">
    <h1 id="pageTitle">Accessories Collection</h1>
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

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="{{ asset('logoic.png') }}" alt="Imprint Customs" style="height:48px;width:auto;" onerror="this.style.display='none'">
                <p>Motorcycle and lifestyle apparel company based in Antipolo, Philippines. Classic designs, quality print, top-of-line fabric — since 2013.</p>
            </div>
            <div class="footer-col">
                <h4>Shop</h4>
                <a href="{{ url('/apparel') }}">Apparel</a>
                <a href="{{ url('/accessories') }}">Accessories</a>
                <a href="{{ url('/customized') }}">Customized Merch</a>
                <a href="{{ url('/sale') }}">Sale</a>
            </div>
            <div class="footer-col">
                <h4>Info</h4>
                <a href="{{ url('/faqs') }}">FAQs</a>
                <a href="{{ url('/sizechart') }}">Size Chart</a>
                <a href="{{ url('/locations') }}">Locations</a>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a>
                <a href="tel:+639171336688">0917-133-6688</a>
                <a href="tel:+639178821288">0917-882-1288</a>
                <span style="color:#888;font-size:0.85rem;display:block;margin-top:4px;">322-B Marcos Highway, Brgy. Mayamot, Antipolo City</span>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ date('Y') }} Imprint Customs. All rights reserved.</p>
            <div class="footer-socials">
                <a href="https://www.facebook.com/imprintcustomsph" target="_blank" title="Facebook">📘</a>
                <a href="https://www.instagram.com/imprintcustomsph" target="_blank" title="Instagram">📷</a>
                <a href="https://www.youtube.com/@imprintcustomsph" target="_blank" title="YouTube">▶️</a>
                <a href="https://www.tiktok.com/@imprintcustomsph" target="_blank" title="TikTok">🎵</a>
            </div>
        </div>
    </div>
</footer>

<script>
    let allProducts = [];

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, m => m === '&' ? '&amp;' : m === '<' ? '&lt;' : '&gt;');
    }

    function getCategoryFromUrl() {
        return new URLSearchParams(window.location.search).get('category');
    }

    function formatPrice(price) {
        if (!price) return 'Price upon request';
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
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const products = await response.json();

            if (!products || products.length === 0) {
                grid.innerHTML = `<div class="empty">🎒 No products found${category !== 'all' ? ' in ' + escapeHtml(category) : ''}.<br><small>Check back soon for new arrivals!</small></div>`;
                return;
            }

            let html = '';
            for (const product of products) {
                let defaultImg = product.default_image || 'https://placehold.co/600x600/eee/aaa?text=No+Image';
                let hoverImg = product.hover_image || product.default_image || 'https://placehold.co/600x600/eee/aaa?text=No+Image';
                if (defaultImg && !defaultImg.startsWith('http')) defaultImg = '/' + defaultImg;
                if (hoverImg && !hoverImg.startsWith('http')) hoverImg = '/' + hoverImg;

                html += `<a href="/product/${product.id}" class="product-card">
                    <div class="product-image-wrapper">
                        <img class="product-image default-img" src="${defaultImg}" alt="${escapeHtml(product.title)}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                        <img class="product-image hover-img" src="${hoverImg}" alt="${escapeHtml(product.title)}" onerror="this.src='https://placehold.co/600x600/eee/aaa?text=No+Image'">
                    </div>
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

    async function fetchAllProductsForSearch() {
        try {
            const response = await fetch('/api/accessories');
            const products = await response.json();
            allProducts = products || [];
        } catch (e) {
            allProducts = [];
        }
    }

    function performSearch(query) {
        const resultsEl = document.getElementById('searchResults');
        if (!query.trim()) {
            resultsEl.innerHTML = '<div class="no-results">🔍 Start typing to search products...</div>';
            return;
        }
        const term = query.toLowerCase().trim();
        const filtered = allProducts.filter(p =>
            p.title.toLowerCase().includes(term) ||
            (p.category && p.category.toLowerCase().includes(term)) ||
            (p.description && p.description.toLowerCase().includes(term))
        );
        if (filtered.length === 0) {
            resultsEl.innerHTML = `<div class="no-results">😞 No products found for "${escapeHtml(query)}"<br><small>Try "bags", "caps", or "gadgets"</small></div>`;
            return;
        }
        let html = '';
        filtered.slice(0, 10).forEach(product => {
            let imgUrl = product.default_image || 'https://placehold.co/60x60/eee/aaa?text=No+Image';
            if (imgUrl && !imgUrl.startsWith('http')) imgUrl = '/' + imgUrl;
            html += `<a href="/product/${product.id}" class="search-result-item">
                <img class="search-result-image" src="${imgUrl}" alt="${escapeHtml(product.title)}" onerror="this.src='https://placehold.co/60x60/eee/aaa?text=No+Image'">
                <div class="search-result-info">
                    <h4>${escapeHtml(product.title)}</h4>
                    <p>${escapeHtml(product.category || 'Accessories')}</p>
                </div>
                <div class="search-result-price">${formatPrice(product.price)}</div>
            </a>`;
        });
        resultsEl.innerHTML = html;
    }

    function initFilters() {
        const buttons = document.querySelectorAll('.filter-btn');
        const infoDiv = document.getElementById('filterInfo');
        const titleEl = document.getElementById('pageTitle');
        const urlCategory = getCategoryFromUrl();

        if (urlCategory && urlCategory !== 'all') {
            buttons.forEach(btn => btn.classList.toggle('active', btn.getAttribute('data-cat') === urlCategory));
            infoDiv.innerHTML = `🎯 Showing: ${escapeHtml(urlCategory)} collection`;
            titleEl.textContent = urlCategory;
            loadProducts(urlCategory);
        } else {
            loadProducts('all');
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const cat = btn.getAttribute('data-cat');
                const url = new URL(window.location.href);
                cat && cat !== 'all' ? url.searchParams.set('category', cat) : url.searchParams.delete('category');
                window.history.pushState({}, '', url);
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                infoDiv.innerHTML = cat === 'all' ? '✨ Showing all accessories' : `🎯 Showing: ${escapeHtml(cat)} collection`;
                titleEl.textContent = cat === 'all' ? 'Accessories Collection' : cat;
                loadProducts(cat);
            });
        });
    }

    function initDrawer() {
        const burger = document.getElementById('burgerBtn');
        const drawer = document.getElementById('drawer');
        const overlay = document.getElementById('overlay');
        const closeBtn = document.getElementById('closeDrawerBtn');

        function closeDrawer() {
            drawer.classList.remove('active');
            overlay.classList.remove('active');
            document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
            document.getElementById('mainMenuView').classList.add('active');
            document.body.style.overflow = '';
        }
        function openDrawer() {
            drawer.classList.add('active');
            overlay.classList.add('active');
            document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
            document.getElementById('mainMenuView').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function showSub(id) {
            const el = document.getElementById(id);
            if (!el) return;
            document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
            el.classList.add('active');
        }

        document.querySelectorAll('#mainDrawerNav a').forEach(link => {
            link.addEventListener('click', e => {
                const href = link.getAttribute('href');
                if (href && href !== '#') return;
                e.preventDefault();
                const sub = link.getAttribute('data-submenu');
                if (sub && sub !== 'none') showSub(sub);
            });
        });
        document.querySelectorAll('.back-btn').forEach(btn => btn.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
            document.getElementById('mainMenuView').classList.add('active');
        }));
        document.querySelectorAll('.close-sub-x').forEach(x => x.addEventListener('click', closeDrawer));
        closeBtn.addEventListener('click', closeDrawer);
        overlay.addEventListener('click', closeDrawer);
        burger.addEventListener('click', openDrawer);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDrawer(); });
    }

    function initDropdowns() {
        const dropdowns = document.querySelectorAll('.dropdown');
        let hoverTimeout;
        dropdowns.forEach(drop => {
            const trigger = drop.querySelector('a');
            if (!trigger) return;
            trigger.addEventListener('mouseenter', () => {
                clearTimeout(hoverTimeout);
                dropdowns.forEach(d => d !== drop && d.classList.remove('active'));
                drop.classList.add('active');
            });
            drop.addEventListener('mouseleave', () => {
                hoverTimeout = setTimeout(() => drop.classList.remove('active'), 150);
            });
            const menu = drop.querySelector('.dropdown-menu');
            if (menu) {
                menu.addEventListener('mouseenter', () => { clearTimeout(hoverTimeout); drop.classList.add('active'); });
                menu.addEventListener('mouseleave', () => { hoverTimeout = setTimeout(() => drop.classList.remove('active'), 150); });
            }
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('.dropdown')) dropdowns.forEach(d => d.classList.remove('active'));
        });
    }

    function initSearch() {
        const icon = document.getElementById('searchIcon');
        const modal = document.getElementById('searchModal');
        const closeBtn = document.getElementById('closeSearchBtn');
        const input = document.getElementById('searchInput');
        let debounce;

        function open() { modal.classList.add('active'); document.body.style.overflow = 'hidden'; input.focus(); if (!allProducts.length) fetchAllProductsForSearch(); }
        function close() { modal.classList.remove('active'); document.body.style.overflow = ''; input.value = ''; document.getElementById('searchResults').innerHTML = '<div class="no-results">🔍 Start typing to search products...</div>'; }

        icon.addEventListener('click', open);
        closeBtn.addEventListener('click', close);
        modal.addEventListener('click', e => { if (e.target === modal) close(); });
        input.addEventListener('input', e => { clearTimeout(debounce); debounce = setTimeout(() => performSearch(e.target.value), 300); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal.classList.contains('active')) close(); });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initFilters();
        initDrawer();
        initDropdowns();
        initSearch();
        fetchAllProductsForSearch();
    });
</script>
</body>
</html>
