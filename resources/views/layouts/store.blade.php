<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <title>@yield('title', 'Imprint Customs')</title>
    @stack('meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --black:#000;
            --panel:#0a0a0a;
            --gold:#a57c4c;
            --ink:#111;
            --muted:#666;
            --line:#ececec;
            --bg-soft:#f8f8f8;
            --hero:linear-gradient(135deg,#f5f3ef,#e8e4dd);
            --maxw:1400px;
            --font:'Inter','Helvetica Neue',Helvetica,Arial,sans-serif;
        }
        *{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{font-family:var(--font);background:#fff;color:var(--ink);overflow-x:hidden;line-height:1.5;-webkit-font-smoothing:antialiased}
        img{max-width:100%}
        a{color:inherit}

        /* ===== HEADER ===== */
        .ic-header{position:sticky;top:0;z-index:1000;background:var(--black);border-bottom:1px solid #1a1a1a}
        .ic-header-inner{max-width:var(--maxw);margin:0 auto;padding:16px 24px;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .ic-logo{flex-shrink:0;text-decoration:none;display:block}
        .ic-logo img{height:48px;width:auto;display:block}
        .ic-nav{display:flex;align-items:center;gap:32px;font-size:13px;letter-spacing:.1em;text-transform:uppercase;font-weight:500}
        .ic-nav>a,.dropdown>a{color:#fff;text-decoration:none;position:relative;padding:6px 0;transition:opacity .2s;white-space:nowrap}
        .ic-nav>a:hover,.dropdown>a:hover{opacity:.85}
        .ic-nav>a::after,.dropdown>a::after{content:"";position:absolute;left:0;bottom:-2px;width:0;height:1.5px;background:var(--gold);transition:width .2s ease}
        .ic-nav>a:hover::after,.dropdown>a:hover::after,.ic-nav .nav-active::after{width:100%}
        .ic-nav .nav-active{color:#fff}

        /* dropdown */
        .dropdown{position:relative}
        .dropdown-menu{position:absolute;top:100%;left:50%;transform:translateX(-50%) translateY(14px);min-width:240px;background:#0b0b0b;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:10px;display:flex;flex-direction:column;gap:2px;box-shadow:0 24px 55px rgba(0,0,0,.55);opacity:0;visibility:hidden;transition:opacity .22s ease,transform .22s cubic-bezier(.2,.9,.4,1.05),visibility .22s;z-index:1200;pointer-events:none}
        .dropdown-menu::before{content:"";position:absolute;bottom:100%;left:0;right:0;height:16px}
        .dropdown-menu::after{content:"";position:absolute;bottom:100%;left:50%;transform:translateX(-50%);border:7px solid transparent;border-bottom-color:#0b0b0b}
        .dropdown.active .dropdown-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(8px);pointer-events:auto}
        .dropdown-title{font-size:10.5px;letter-spacing:2px;font-weight:700;color:#888;padding:6px 14px 12px;margin-bottom:4px;border-bottom:1px solid rgba(255,255,255,.08);text-transform:uppercase}
        .dropdown-menu a{color:#e6e6e6;text-transform:none;letter-spacing:normal;font-size:14.5px;font-weight:450;padding:11px 16px;border-radius:10px;display:flex;align-items:center;justify-content:space-between;text-decoration:none;transition:background .18s,color .18s,padding-left .18s}
        .dropdown-menu a:hover{background:rgba(255,255,255,.06);color:#fff;padding-left:22px}
        .dropdown-menu a::after{content:"›";font-size:18px;font-weight:400;color:var(--gold);opacity:0;transform:translateX(-6px);transition:opacity .18s,transform .18s}
        .dropdown-menu a:hover::after{opacity:1;transform:translateX(0)}

        .ic-icons{display:flex;gap:20px;font-size:18px;color:#fff;flex-shrink:0;align-items:center}
        .ic-icons>span,.ic-icons>a{cursor:pointer;transition:opacity .2s;color:#fff;text-decoration:none;line-height:1}
        .ic-icons>span:hover,.ic-icons>a:hover{opacity:.7}
        .ic-cart-link{position:relative;display:inline-flex}
        .cart-badge{position:absolute;top:-8px;right:-10px;min-width:17px;height:17px;padding:0 4px;background:var(--gold);color:#fff;border-radius:9px;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;line-height:1}
        .burger{display:none;font-size:28px;color:#fff;cursor:pointer;user-select:none;line-height:1;padding:0 4px}

        /* ===== DRAWER ===== */
        .overlay{position:fixed;inset:0;background:rgba(0,0,0,.75);backdrop-filter:blur(4px);opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s;z-index:2000;cursor:pointer}
        .overlay.active{opacity:1;visibility:visible}
        .drawer{position:fixed;top:0;right:-100%;width:min(85%,360px);height:100vh;background:var(--panel);color:#fff;z-index:2100;transition:right .35s cubic-bezier(.2,.9,.4,1.1);box-shadow:-8px 0 30px rgba(0,0,0,.6);display:flex;flex-direction:column;overflow-y:auto}
        .drawer.active{right:0}
        .drawer-stack{position:relative;width:100%;height:100%;overflow:hidden}
        .drawer-view{position:absolute;inset:0;background:var(--panel);padding:28px 22px;display:flex;flex-direction:column;transform:translateX(100%);opacity:0;transition:transform .28s ease,opacity .25s ease;overflow-y:auto;visibility:hidden}
        .drawer-view.active{transform:translateX(0);opacity:1;visibility:visible}
        .drawer-header{display:flex;justify-content:space-between;align-items:center;font-size:18px;font-weight:500;letter-spacing:1px;padding-bottom:18px;margin-bottom:24px;border-bottom:1px solid rgba(255,255,255,.15)}
        .drawer-header .back-btn{cursor:pointer;font-size:16px;font-weight:400;display:flex;align-items:center;gap:6px;opacity:.75;transition:opacity .2s}
        .drawer-header .back-btn:hover{opacity:1}
        .close-drawer-x{font-size:26px;cursor:pointer;line-height:1;opacity:.8;transition:opacity .2s}
        .close-drawer-x:hover{opacity:1}
        .drawer-nav{display:flex;flex-direction:column;gap:6px}
        .drawer-nav a{color:#fff;text-decoration:none;padding:14px 0;font-size:18px;font-weight:450;border-bottom:1px solid rgba(255,255,255,.08);display:flex;justify-content:space-between;align-items:center;transition:padding-left .2s}
        .drawer-nav a:active{padding-left:6px;background:rgba(255,255,255,.05)}
        .sub-link{font-size:20px;font-weight:300;opacity:.7}
        .submenu-items{display:flex;flex-direction:column;gap:2px;margin-top:12px}
        .submenu-items a{padding:14px 0 14px 12px;font-size:17px;border-bottom:1px solid rgba(255,255,255,.06);justify-content:flex-start;gap:12px;color:#fff;text-decoration:none;display:flex;transition:background .2s}
        .submenu-items a:hover{background:rgba(255,255,255,.05)}
        .submenu-items a::before{content:"—";opacity:.5;margin-right:12px;font-weight:300}

        /* ===== SEARCH MODAL ===== */
        .search-modal{position:fixed;inset:0;background:rgba(0,0,0,.95);z-index:3000;display:flex;align-items:flex-start;justify-content:center;opacity:0;visibility:hidden;transition:opacity .3s,visibility .3s}
        .search-modal.active{opacity:1;visibility:visible}
        .search-container{width:100%;max-width:800px;margin:100px 20px;background:#fff;border-radius:32px;overflow:hidden;transform:translateY(-30px);transition:transform .3s}
        .search-modal.active .search-container{transform:translateY(0)}
        .search-header{padding:24px 30px;background:var(--bg-soft);border-bottom:1px solid #e0e0e0;display:flex;justify-content:space-between;align-items:center}
        .search-header h3{font-size:20px;font-weight:700;color:var(--ink)}
        .close-search{font-size:28px;cursor:pointer;color:#666;transition:color .2s;line-height:1}
        .close-search:hover{color:#000}
        .search-input-wrapper{padding:30px;border-bottom:1px solid #e0e0e0}
        .search-input-wrapper input{width:100%;padding:16px 20px;font-size:18px;border:2px solid #e0e0e0;border-radius:60px;outline:none;font-family:var(--font);transition:border-color .2s}
        .search-input-wrapper input:focus{border-color:var(--gold)}
        .search-results{max-height:500px;overflow-y:auto;padding:20px 30px}
        .search-result-item{display:flex;align-items:center;gap:20px;padding:15px;border-bottom:1px solid #f0f0f0;text-decoration:none;color:var(--ink);transition:background .2s;cursor:pointer}
        .search-result-item:hover{background:var(--bg-soft)}
        .search-result-image{width:60px;height:60px;object-fit:cover;border-radius:12px}
        .search-result-info h4{font-size:16px;font-weight:600;margin-bottom:6px}
        .search-result-info p{font-size:14px;color:#666}
        .search-result-price{margin-left:auto;font-weight:600;color:var(--gold)}
        .no-results{text-align:center;padding:40px;color:#999}

        /* ===== SHARED HELPERS ===== */
        .page-hero{background:var(--hero);padding:60px 24px;text-align:center}
        .page-hero h1{font-size:clamp(2rem,5vw,2.8rem);font-weight:800;margin-bottom:12px;letter-spacing:-.01em}
        .page-hero p{color:#555;font-size:1.1rem;max-width:620px;margin:0 auto}
        .btn-primary{display:inline-block;background:#000;color:#fff;text-decoration:none;font-size:15px;font-weight:600;letter-spacing:.04em;text-transform:uppercase;padding:15px 34px;border-radius:48px;border:1px solid #000;cursor:pointer;transition:all .25s}
        .btn-primary:hover{background:#fff;color:#000;transform:translateY(-2px)}
        .btn-gold{display:inline-block;background:var(--gold);color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:700;font-size:14px;transition:all .2s}
        .btn-gold:hover{background:#8a6538;transform:translateY(-2px)}
        .btn-ghost{display:inline-block;background:transparent;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:600;font-size:14px;border:1px solid rgba(255,255,255,.25);transition:all .2s}
        .btn-ghost:hover{border-color:#fff}

        /* ===== FOOTER ===== */
        .ic-footer{background:var(--panel);color:#fff;padding:64px 40px 32px;margin-top:80px}
        .ic-footer-inner{max-width:var(--maxw);margin:0 auto}
        .ic-footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;padding-bottom:48px;border-bottom:1px solid rgba(255,255,255,.1)}
        .ic-footer-brand p{color:#aaa;font-size:.9rem;line-height:1.7;margin-top:16px;max-width:300px}
        .ic-footer-brand img{height:48px;width:auto}
        .ic-footer-col h4{font-size:.75rem;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:var(--gold);margin-bottom:20px}
        .ic-footer-col a,.ic-footer-col span{display:block;color:#bbb;text-decoration:none;font-size:.9rem;margin-bottom:12px;transition:color .2s}
        .ic-footer-col a:hover{color:#fff}
        .ic-footer-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:28px;flex-wrap:wrap;gap:12px}
        .ic-footer-bottom p{font-size:.8rem;color:#666}
        .ic-footer-socials{display:flex;gap:16px}
        .ic-footer-socials a{color:#666;text-decoration:none;font-size:18px;transition:color .2s}
        .ic-footer-socials a:hover{color:#fff}

        /* ===== RESPONSIVE ===== */
        @media(max-width:980px){
            .ic-nav{display:none}
            .burger{display:block}
            .ic-header-inner{padding:12px 20px}
            .ic-logo img{height:42px}
            .ic-icons{gap:14px}
        }
        @media(max-width:900px){
            .ic-footer-top{grid-template-columns:1fr 1fr;gap:32px}
            .ic-footer{padding:48px 24px 28px}
        }
        @media(max-width:550px){
            .ic-footer-top{grid-template-columns:1fr}
            .ic-footer-bottom{flex-direction:column;text-align:center}
            .search-container{margin:60px 15px}
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    $isApparel = request()->is('apparel*');
    $isAccessories = request()->is('accessories*');
    $isCustomized = request()->is('customized*');
    $isCollab = request()->is('collaboration*');
    $isMore = request()->is('faqs*') || request()->is('sizechart*') || request()->is('locations*') || request()->is('sale*') || request()->is('about*');
@endphp

<header class="ic-header">
    <div class="ic-header-inner">
        <a class="ic-logo" href="{{ url('/') }}">
            <img src="{{ asset('IMPRINT CUSTOMS LOGO\'S 2.png') }}" alt="Imprint Customs" onerror="this.onerror=null;this.src='https://placehold.co/200x60/111/fff?text=IMPRINT+CUSTOMS';">
        </a>
        <nav class="ic-nav">
            <div class="dropdown">
                <a href="{{ url('/apparel') }}" class="{{ $isApparel ? 'nav-active' : '' }}">Apparel</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">Apparel Collection</div>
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
                <a href="{{ url('/accessories') }}" class="{{ $isAccessories ? 'nav-active' : '' }}">Accessories</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">Accessories</div>
                    <a href="{{ url('/accessories?category=Bags') }}">Bags</a>
                    <a href="{{ url('/accessories?category=Caps') }}">Caps</a>
                    <a href="{{ url('/accessories?category=Gadgets') }}">Gadgets</a>
                    <a href="{{ url('/accessories?category=Headwear') }}">Headwear</a>
                    <a href="{{ url('/accessories?category=Helmet') }}">Helmet</a>
                    <a href="{{ url('/accessories?category=Lighting') }}">Lighting</a>
                    <a href="{{ url('/accessories?category=Others') }}">Others</a>
                </div>
            </div>
            <a href="{{ url('/customized') }}" class="{{ $isCustomized ? 'nav-active' : '' }}">Customized Merch</a>
            <div class="dropdown">
                <a href="{{ url('/collaboration') }}" class="{{ $isCollab ? 'nav-active' : '' }}">Collaboration</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">Collaboration</div>
                    <a href="{{ url('/collaboration?brand=Makina') }}">Makina</a>
                    <a href="{{ url('/collaboration?brand=Secret Fresh') }}">Secret Fresh</a>
                    <a href="{{ url('/collaboration?brand=JMAC') }}">JMAC</a>
                </div>
            </div>
            <div class="dropdown">
                <a href="{{ url('/faqs') }}" class="{{ $isMore ? 'nav-active' : '' }}">More</a>
                <div class="dropdown-menu">
                    <div class="dropdown-title">More</div>
                    <a href="{{ url('/faqs') }}">FAQs</a>
                    <a href="{{ url('/sizechart') }}">Size Chart</a>
                    <a href="{{ url('/locations') }}">Locations</a>
                    <a href="{{ url('/sale') }}">Sale</a>
                    <a href="{{ url('/about') }}">About Us</a>
                    <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
                </div>
            </div>
        </nav>
        <div class="burger" id="icBurger">☰</div>
        <div class="ic-icons">
            <span id="icSearchIcon" title="Search">🔍</span>
            <a href="{{ url('/login') }}" style="color:#fff;text-decoration:none;font-size:18px;" title="Account / Login">👤</a>
            <a href="{{ url('/cart') }}" class="ic-cart-link" title="Cart">🛒<span class="cart-badge" id="cartBadge" style="display:none">0</span></a>
        </div>
    </div>
</header>

<div class="overlay" id="icOverlay"></div>

<aside class="drawer" id="icDrawer">
    <div class="drawer-stack">
        <div class="drawer-view active" id="mainMenuView">
            <div class="drawer-header"><span>MENU</span><span class="close-drawer-x" id="icCloseDrawer">✕</span></div>
            <nav class="drawer-nav" id="mainDrawerNav">
                <a href="#" data-submenu="apparelSub">Apparel <span class="sub-link">›</span></a>
                <a href="#" data-submenu="accessoriesSub">Accessories <span class="sub-link">›</span></a>
                <a href="{{ url('/customized') }}">Customized Merch</a>
                <a href="#" data-submenu="collabSub">Collaboration <span class="sub-link">›</span></a>
                <a href="#" data-submenu="moreSub">More <span class="sub-link">›</span></a>
            </nav>
        </div>
        <div class="drawer-view" id="apparelSub">
            <div class="drawer-header"><span class="back-btn" data-back>← Back</span><span class="close-drawer-x close-sub-x">✕</span></div>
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
            <div class="drawer-header"><span class="back-btn" data-back>← Back</span><span class="close-drawer-x close-sub-x">✕</span></div>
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
            <div class="drawer-header"><span class="back-btn" data-back>← Back</span><span class="close-drawer-x close-sub-x">✕</span></div>
            <div class="submenu-items">
                <a href="{{ url('/collaboration?brand=Makina') }}">Makina</a>
                <a href="{{ url('/collaboration?brand=Secret Fresh') }}">Secret Fresh</a>
                <a href="{{ url('/collaboration?brand=JMAC') }}">JMAC</a>
            </div>
        </div>
        <div class="drawer-view" id="moreSub">
            <div class="drawer-header"><span class="back-btn" data-back>← Back</span><span class="close-drawer-x close-sub-x">✕</span></div>
            <div class="submenu-items">
                <a href="{{ url('/faqs') }}">FAQs</a>
                <a href="{{ url('/sizechart') }}">Size Chart</a>
                <a href="{{ url('/locations') }}">Locations</a>
                <a href="{{ url('/sale') }}">Sale</a>
                <a href="{{ url('/about') }}">About Us</a>
                <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
            </div>
        </div>
    </div>
</aside>

<div class="search-modal" id="icSearchModal">
    <div class="search-container">
        <div class="search-header">
            <h3>Search Products</h3>
            <span class="close-search" id="icCloseSearch">✕</span>
        </div>
        <div class="search-input-wrapper">
            <input type="text" id="icSearchInput" placeholder="Search for jerseys, shirts, accessories..." autocomplete="off">
        </div>
        <div id="icSearchResults" class="search-results">
            <div class="no-results">🔍 Start typing to search products...</div>
        </div>
    </div>
</div>

@yield('content')

<footer class="ic-footer">
    <div class="ic-footer-inner">
        <div class="ic-footer-top">
            <div class="ic-footer-brand">
                <img src="{{ asset('logoic.png') }}" alt="Imprint Customs" onerror="this.style.display='none'">
                <p>Motorcycle and lifestyle apparel company based in Antipolo, Philippines. Classic designs, quality print, top-of-line fabric — since 2013.</p>
            </div>
            <div class="ic-footer-col">
                <h4>Shop</h4>
                <a href="{{ url('/apparel') }}">Apparel</a>
                <a href="{{ url('/accessories') }}">Accessories</a>
                <a href="{{ url('/customized') }}">Customized Merch</a>
                <a href="{{ url('/collaboration') }}">Collaboration</a>
                <a href="{{ url('/sale') }}">Sale</a>
            </div>
            <div class="ic-footer-col">
                <h4>Info</h4>
                <a href="{{ url('/faqs') }}">FAQs</a>
                <a href="{{ url('/sizechart') }}">Size Chart</a>
                <a href="{{ url('/locations') }}">Locations</a>
                <a href="{{ url('/about') }}">About Us</a>
            </div>
            <div class="ic-footer-col">
                <h4>Contact</h4>
                <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a>
                <a href="tel:+639171336688">0917-133-6688</a>
                <a href="tel:+639178821288">0917-882-1288</a>
                <span style="color:#888;font-size:.85rem;margin-top:4px;">322-B Marcos Highway, Brgy. Mayamot, Antipolo City</span>
            </div>
        </div>
        <div class="ic-footer-bottom">
            <p>© {{ date('Y') }} Imprint Customs. All rights reserved.</p>
            <div class="ic-footer-socials">
                <a href="https://www.facebook.com/imprintcustomsph" target="_blank" title="Facebook">📘</a>
                <a href="https://www.instagram.com/imprintcustomsph" target="_blank" title="Instagram">📷</a>
                <a href="https://www.youtube.com/@imprintcustomsph" target="_blank" title="YouTube">▶️</a>
                <a href="https://www.tiktok.com/@imprintcustomsph" target="_blank" title="TikTok">🎵</a>
            </div>
        </div>
    </div>
</footer>

<script>
/* ---------- CART (localStorage) ---------- */
window.ICCart = {
    key: 'ic_cart_v1',
    get(){ try { return JSON.parse(localStorage.getItem(this.key)) || []; } catch(e){ return []; } },
    save(items){ try { localStorage.setItem(this.key, JSON.stringify(items)); } catch(e){} this.updateBadge(); },
    count(){ return this.get().reduce((n,i)=>n+(Number(i.qty)||0),0); },
    subtotal(){ return this.get().reduce((s,i)=>s+(Number(i.price)||0)*(Number(i.qty)||0),0); },
    add(item, qty){
        qty = Math.max(1, parseInt(qty)||1);
        const items = this.get();
        const ex = items.find(i=>String(i.id)===String(item.id));
        if (ex) ex.qty = (Number(ex.qty)||0) + qty;
        else items.push({ id:item.id, title:item.title, price:Number(item.price)||0, image:item.image||'', qty });
        this.save(items);
    },
    setQty(id, qty){
        qty = parseInt(qty)||0;
        let items = this.get().map(i=>String(i.id)===String(id)?{...i, qty}:i).filter(i=>i.qty>0);
        this.save(items);
    },
    remove(id){ this.save(this.get().filter(i=>String(i.id)!==String(id))); },
    clear(){ this.save([]); },
    peso(p){ return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0}).format(Number(p)||0); },
    updateBadge(){ const b=document.getElementById('cartBadge'); if(!b)return; const c=this.count(); b.textContent=c; b.style.display=c>0?'flex':'none'; }
};
document.addEventListener('DOMContentLoaded', ()=>window.ICCart.updateBadge());

(function(){
    /* ---------- DROPDOWNS (desktop) ---------- */
    const dropdowns = document.querySelectorAll('.ic-nav .dropdown');
    let hoverTimeout;
    dropdowns.forEach(drop => {
        const trigger = drop.querySelector('a');
        if (!trigger) return;
        trigger.addEventListener('mouseenter', () => {
            clearTimeout(hoverTimeout);
            dropdowns.forEach(d => d !== drop && d.classList.remove('active'));
            drop.classList.add('active');
        });
        drop.addEventListener('mouseleave', () => { hoverTimeout = setTimeout(() => drop.classList.remove('active'), 150); });
        const menu = drop.querySelector('.dropdown-menu');
        if (menu) {
            menu.addEventListener('mouseenter', () => { clearTimeout(hoverTimeout); drop.classList.add('active'); });
            menu.addEventListener('mouseleave', () => { hoverTimeout = setTimeout(() => drop.classList.remove('active'), 150); });
        }
    });
    document.addEventListener('click', e => { if (!e.target.closest('.dropdown')) dropdowns.forEach(d => d.classList.remove('active')); });

    /* ---------- DRAWER (mobile) ---------- */
    const burger = document.getElementById('icBurger');
    const drawer = document.getElementById('icDrawer');
    const overlay = document.getElementById('icOverlay');
    const closeDrawer = document.getElementById('icCloseDrawer');
    const views = () => document.querySelectorAll('#icDrawer .drawer-view');
    function resetViews(){ views().forEach(v => v.classList.remove('active')); document.getElementById('mainMenuView').classList.add('active'); }
    function openDrawer(){ drawer.classList.add('active'); overlay.classList.add('active'); resetViews(); document.body.style.overflow='hidden'; }
    function shutDrawer(){ drawer.classList.remove('active'); overlay.classList.remove('active'); resetViews(); document.body.style.overflow=''; }
    if (burger) burger.addEventListener('click', openDrawer);
    if (overlay) overlay.addEventListener('click', shutDrawer);
    if (closeDrawer) closeDrawer.addEventListener('click', shutDrawer);
    document.querySelectorAll('#mainDrawerNav a').forEach(link => {
        link.addEventListener('click', e => {
            const href = link.getAttribute('href');
            if (href && href !== '#') return; // real link → navigate
            e.preventDefault();
            const sub = link.getAttribute('data-submenu');
            if (sub) { const el = document.getElementById(sub); if (el){ views().forEach(v=>v.classList.remove('active')); el.classList.add('active'); } }
        });
    });
    document.querySelectorAll('#icDrawer .back-btn').forEach(b => b.addEventListener('click', e => { e.preventDefault(); resetViews(); }));
    document.querySelectorAll('#icDrawer .close-sub-x').forEach(x => x.addEventListener('click', shutDrawer));

    /* ---------- SEARCH ---------- */
    let allProducts = [];
    const modal = document.getElementById('icSearchModal');
    const input = document.getElementById('icSearchInput');
    const results = document.getElementById('icSearchResults');
    const esc = s => !s ? '' : s.replace(/[&<>]/g, m => m==='&'?'&amp;':m==='<'?'&lt;':'&gt;');
    const peso = p => !p ? 'Price upon request' : new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0}).format(p);
    async function fetchProducts(){
        try { const r = await fetch('/api/products'); allProducts = (await r.json()) || []; } catch(e){ allProducts = []; }
    }
    function search(q){
        if (!q.trim()){ results.innerHTML='<div class="no-results">🔍 Start typing to search products...</div>'; return; }
        const t = q.toLowerCase().trim();
        const f = allProducts.filter(p => (p.title||'').toLowerCase().includes(t) || (p.category_name||p.category||'').toLowerCase().includes(t) || (p.description||'').toLowerCase().includes(t));
        if (!f.length){ results.innerHTML = `<div class="no-results">😞 No products found for "${esc(q)}"</div>`; return; }
        results.innerHTML = f.slice(0,10).map(p => {
            let img = p.default_image || p.image || 'https://placehold.co/60x60/eee/aaa?text=IC';
            if (img && !img.startsWith('http') && !img.startsWith('/')) img = '/' + img;
            return `<a href="/product/${p.id}" class="search-result-item">
                <img class="search-result-image" src="${img}" alt="${esc(p.title)}" onerror="this.src='https://placehold.co/60x60/eee/aaa?text=IC'">
                <div class="search-result-info"><h4>${esc(p.title)}</h4><p>${esc(p.category_name||p.category||'Collection')}</p></div>
                <div class="search-result-price">${peso(p.price)}</div></a>`;
        }).join('') + (f.length>10 ? `<div class="no-results" style="padding:15px;">+ ${f.length-10} more results</div>` : '');
    }
    const searchIcon = document.getElementById('icSearchIcon');
    const closeSearch = document.getElementById('icCloseSearch');
    function openSearch(){ modal.classList.add('active'); document.body.style.overflow='hidden'; input.focus(); if(!allProducts.length) fetchProducts(); }
    function shutSearch(){ modal.classList.remove('active'); document.body.style.overflow=''; input.value=''; results.innerHTML='<div class="no-results">🔍 Start typing to search products...</div>'; }
    if (searchIcon) searchIcon.addEventListener('click', openSearch);
    if (closeSearch) closeSearch.addEventListener('click', shutSearch);
    if (modal) modal.addEventListener('click', e => { if (e.target === modal) shutSearch(); });
    let dq; if (input) input.addEventListener('input', e => { clearTimeout(dq); dq = setTimeout(() => search(e.target.value), 300); });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape'){ if (modal.classList.contains('active')) shutSearch(); if (drawer.classList.contains('active')) shutDrawer(); }
    });
})();
</script>
@stack('scripts')
</body>
</html>
