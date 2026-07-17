<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a0a0a">
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logoic.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <title>@yield('title', 'Imprint Customs')</title>
    @stack('meta')
    {{-- Default social/SEO tags. Pages with their own (e.g. product pages) opt
         out by defining a `customMeta` section, so there's no duplication. --}}
    @unless (View::hasSection('customMeta'))
        <meta name="description" content="@yield('metaDescription', 'Imprint Customs — premium motorcycle &amp; lifestyle apparel, custom merch and exclusive collaborations. Antipolo, PH · since 2013.')">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:site_name" content="Imprint Customs">
        <meta property="og:type" content="website">
        <meta property="og:title" content="@yield('title', 'Imprint Customs')">
        <meta property="og:description" content="@yield('metaDescription', 'Premium motorcycle &amp; lifestyle apparel, custom merch and exclusive collaborations — since 2013.')">
        <meta property="og:image" content="@yield('ogImage', asset('hero/hero-road.webp'))">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('title', 'Imprint Customs')">
        <meta name="twitter:description" content="@yield('metaDescription', 'Premium motorcycle &amp; lifestyle apparel, custom merch and exclusive collaborations — since 2013.')">
        <meta name="twitter:image" content="@yield('ogImage', asset('hero/hero-road.webp'))">
    @endunless
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://placehold.co">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" as="style">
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

        /* Accessibility: skip link */
        .skip-link{position:absolute;top:-100%;left:50%;transform:translateX(-50%);background:var(--gold);color:#fff;padding:12px 24px;border-radius:0 0 12px 12px;font-weight:700;font-size:14px;z-index:10000;text-decoration:none;transition:top .2s}
        .skip-link:focus{top:0}

        /* Accessibility: focus styles */
        :focus-visible{outline:2px solid var(--gold);outline-offset:3px;border-radius:4px}
        button:focus-visible,a:focus-visible{outline:2px solid var(--gold);outline-offset:3px}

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

        /* ===== ICONS ===== */
        .ic-i{width:20px;height:20px;display:block;pointer-events:none}
        .ic-icons{display:flex;gap:6px;color:#fff;flex-shrink:0;align-items:center}
        /* Padding (not margin) so the whole 44px square is tappable — WCAG 2.5.5 / Apple HIG minimum */
        .ic-icons>span,.ic-icons>a{
            cursor:pointer;transition:color .2s,transform .15s;color:#fff;text-decoration:none;
            display:inline-flex;align-items:center;justify-content:center;
            width:44px;height:44px;line-height:0;-webkit-tap-highlight-color:transparent;
        }
        .ic-icons>span:hover,.ic-icons>a:hover{color:var(--gold);transform:translateY(-1px)}
        .ic-cart-link{position:relative;display:inline-flex}
        /* Anchored to the icon, not the 44px tap box, so it hugs the bag */
        .cart-badge{position:absolute;top:5px;right:4px;min-width:17px;height:17px;padding:0 4px;background:var(--gold);color:#fff;border-radius:9px;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;line-height:1;pointer-events:none}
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
        .drawer-logout-btn{width:100%;text-align:left;background:none;border:none;color:#ff8080;text-decoration:none;padding:14px 0;font-size:18px;font-weight:450;font-family:var(--font);border-bottom:1px solid rgba(255,255,255,.08);cursor:pointer;transition:padding-left .2s}
        .drawer-logout-btn:active{padding-left:6px;background:rgba(255,255,255,.05)}
        .drawer-account{margin-top:auto;padding-top:18px;border-top:1px solid rgba(255,255,255,.15);display:flex;flex-direction:column;text-align:left}
        .drawer-account a{color:#fff;text-decoration:none;padding:14px 0;font-size:18px;font-weight:450}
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
        .ic-footer-socials{display:flex;gap:14px}
        .ic-footer-socials a{color:#777;text-decoration:none;line-height:0;display:inline-flex;padding:8px;border-radius:50%;background:rgba(255,255,255,.05);transition:color .2s,background .2s,transform .15s}
        .ic-footer-socials a:hover{color:#fff;background:var(--gold);transform:translateY(-2px)}
        .ic-footer-socials .ic-i{width:17px;height:17px}

        /* ===== ADD TO CART BUTTON (global) ===== */
        .add-cart-btn{margin-top:12px;width:100%;padding:10px;background:#0a0a0a;color:#fff;border:none;border-radius:30px;font-size:.75rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;cursor:pointer;transition:background .2s,transform .15s;font-family:var(--font)}
        .add-cart-btn:hover{background:var(--gold);transform:translateY(-1px)}
        .add-cart-btn.added{background:#166534}
        .add-cart-btn:disabled{background:#ddd;color:#888;cursor:not-allowed}
        .add-cart-btn:disabled:hover{background:#ddd;transform:none}

        /* ===== OUT OF STOCK BADGE (global) ===== */
        .oos-badge{position:absolute;top:12px;left:12px;background:#111;color:#fff;font-size:.68rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;padding:5px 12px;border-radius:20px;z-index:4}
        .product-card.oos .product-image{opacity:.55}

        /* ===== SALE / DISCOUNT (global) ===== */
        .pct-badge{position:absolute;top:12px;left:12px;background:#dc2626;color:#fff;font-size:.72rem;font-weight:800;letter-spacing:.3px;padding:5px 11px;border-radius:20px;z-index:4;box-shadow:0 2px 8px rgba(220,38,38,.35)}
        .product-price-wrap{display:flex;align-items:baseline;justify-content:center;gap:8px;flex-wrap:wrap}
        .product-price.sale{color:#dc2626}
        .product-price-orig{font-size:.82rem;font-weight:500;color:#aaa;text-decoration:line-through}

        /* ===== WISHLIST BUTTON ===== */
        .wishlist-btn{position:absolute;top:12px;right:12px;width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.9);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;z-index:4;opacity:0;transform:scale(.8);transition:opacity .2s,transform .2s,background .2s;box-shadow:0 2px 8px rgba(0,0,0,.1)}
        .product-card:hover .wishlist-btn,.wishlist-btn.active{opacity:1;transform:scale(1)}
        @media(max-width:900px){.wishlist-btn{opacity:1;transform:scale(1)}}
        .wishlist-btn{color:#333}
        .wishlist-btn .ic-i{width:16px;height:16px}
        .wishlist-btn.active{color:#e53e3e;background:#fff}
        .wishlist-btn:hover{background:#fff;transform:scale(1.1);color:#e53e3e}

        /* ===== FLOATING CHAT ===== */
        .fab-chat{position:fixed;bottom:24px;right:24px;width:56px;height:56px;border-radius:50%;background:#0084FF;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(0,132,255,.4);z-index:900;transition:transform .2s,box-shadow .2s;text-decoration:none}
        .fab-chat:hover{transform:scale(1.08);box-shadow:0 6px 24px rgba(0,132,255,.5)}
        .fab-chat svg{width:26px;height:26px}

        /* ===== CART TOAST ===== */
        .ic-toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(120%);background:#0a0a0a;color:#fff;padding:14px 22px;border-radius:14px;box-shadow:0 12px 32px rgba(0,0,0,.25);display:flex;align-items:center;gap:12px;z-index:5000;opacity:0;transition:transform .35s cubic-bezier(.2,.9,.4,1.05),opacity .3s;font-size:14px;font-weight:500;border:1px solid rgba(255,255,255,.08);white-space:nowrap}
        .ic-toast.active{transform:translateX(-50%) translateY(0);opacity:1}
        .ic-toast-icon{color:#22c55e;font-size:16px;font-weight:700}
        .ic-toast-action{margin-left:8px;background:var(--gold);color:#fff;padding:5px 14px;border-radius:20px;text-decoration:none;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;transition:background .2s}
        .ic-toast-action:hover{background:#8a6538}

        /* ===== QUICK VIEW ===== */
        .qv-btn{position:absolute;left:12px;bottom:12px;right:12px;background:rgba(10,10,10,.92);color:#fff;border:none;border-radius:24px;padding:10px;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;cursor:pointer;z-index:4;opacity:0;transform:translateY(8px);transition:opacity .2s,transform .2s,background .2s;font-family:var(--font)}
        .product-card:hover .qv-btn{opacity:1;transform:translateY(0)}
        .qv-btn:hover{background:var(--gold)}
        @media(max-width:900px){.qv-btn{opacity:1;transform:translateY(0)}}

        .qv-modal{position:fixed;inset:0;z-index:4000;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,.72);backdrop-filter:blur(5px);opacity:0;visibility:hidden;transition:opacity .28s,visibility .28s}
        .qv-modal.active{opacity:1;visibility:visible}
        .qv-card{background:#fff;border-radius:26px;width:min(880px,100%);max-height:90vh;overflow:hidden;display:grid;grid-template-columns:1fr 1fr;transform:translateY(18px) scale(.98);transition:transform .28s cubic-bezier(.2,.9,.4,1.05);box-shadow:0 30px 80px rgba(0,0,0,.4)}
        .qv-modal.active .qv-card{transform:translateY(0) scale(1)}
        .qv-media{position:relative;background:#fafaf8;aspect-ratio:1/1;overflow:hidden}
        .qv-media img{width:100%;height:100%;object-fit:cover;display:block}
        .qv-thumbs{position:absolute;left:12px;bottom:12px;display:flex;gap:8px}
        .qv-thumb{width:46px;height:46px;border-radius:10px;overflow:hidden;border:2px solid transparent;cursor:pointer;background:#fff;padding:0;transition:border-color .18s}
        .qv-thumb.active{border-color:var(--gold)}
        .qv-thumb img{width:100%;height:100%;object-fit:cover}
        .qv-body{padding:32px 30px;display:flex;flex-direction:column;overflow-y:auto}
        .qv-cat{font-size:.7rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--gold);font-weight:700;margin-bottom:8px}
        .qv-title{font-size:1.5rem;font-weight:800;line-height:1.2;margin-bottom:10px}
        .qv-price{font-size:1.35rem;font-weight:800;color:var(--ink);margin-bottom:14px}
        .qv-stock{font-size:.78rem;font-weight:600;margin-bottom:16px}
        .qv-stock.in{color:#166534}.qv-stock.low{color:#b45309}.qv-stock.out{color:#dc2626}
        .qv-desc{font-size:.9rem;color:#555;line-height:1.6;margin-bottom:20px;max-height:120px;overflow-y:auto}
        .qv-qty{display:flex;align-items:center;gap:14px;margin-bottom:18px}
        .qv-qty label{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#888}
        .qv-stepper{display:flex;align-items:center;border:1.5px solid var(--line);border-radius:30px;overflow:hidden}
        .qv-stepper button{width:38px;height:38px;background:#fff;border:none;font-size:18px;cursor:pointer;color:#333;transition:background .15s}
        .qv-stepper button:hover{background:var(--bg-soft)}
        .qv-stepper input{width:44px;text-align:center;border:none;font-size:15px;font-weight:700;font-family:var(--font);outline:none;-moz-appearance:textfield}
        .qv-stepper input::-webkit-outer-spin-button,.qv-stepper input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
        .qv-actions{display:flex;flex-direction:column;gap:10px;margin-top:auto}
        .qv-add{background:#0a0a0a;color:#fff;border:none;border-radius:30px;padding:14px;font-size:.82rem;font-weight:700;letter-spacing:.6px;text-transform:uppercase;cursor:pointer;transition:background .2s,transform .15s;font-family:var(--font)}
        .qv-add:hover{background:var(--gold);transform:translateY(-1px)}
        .qv-add.added{background:#166534}
        .qv-add:disabled{background:#ddd;color:#888;cursor:not-allowed;transform:none}
        .qv-details-link{text-align:center;font-size:.82rem;font-weight:600;color:var(--gold);text-decoration:none;padding:6px}
        .qv-details-link:hover{text-decoration:underline}
        .qv-close{position:absolute;top:14px;right:14px;width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.92);border:none;font-size:20px;cursor:pointer;z-index:6;display:flex;align-items:center;justify-content:center;color:#333;box-shadow:0 2px 8px rgba(0,0,0,.12);transition:background .15s,transform .15s}
        .qv-close:hover{background:#fff;transform:scale(1.08)}
        @media(max-width:680px){
            .qv-card{grid-template-columns:1fr;max-height:92vh}
            .qv-media{aspect-ratio:4/3}
            .qv-body{padding:22px 20px}
            .qv-title{font-size:1.25rem}
        }

        /* ===== TOUCH TAP TARGETS =====
           Fingers need ~44px; these controls are sized for a mouse on desktop,
           so give them room on coarse pointers only (no visual change on desktop). */
        @media (pointer: coarse) {
            .add-cart-btn{min-height:44px}
            .qv-btn{min-height:44px}
            .wishlist-btn{width:42px;height:42px}
            .qv-close,.qv-stepper button{min-width:44px;min-height:44px}
            .qv-thumb{width:52px;height:52px}
            .pd-nav,.rw-nav{width:44px;height:44px}
            .filter-btn,.tab-btn,.ctab{min-height:44px}
            .sort-select{min-height:44px}
            .pd-thumb{width:56px;height:56px}
            /* Cart & product-detail quantity steppers */
            .qty-stepper button{min-width:44px;min-height:44px}
            .qty-stepper input{min-height:44px}
            .ci-remove,.ci-save{min-height:34px;padding:6px 0}
        }

        /* ===== SCROLL PROGRESS ===== */
        .scroll-progress{position:fixed;top:0;left:0;height:3px;background:var(--gold);z-index:9999;width:0;transition:width .1s linear;pointer-events:none}

        /* ===== PAGE FADE-IN ===== */
        .ic-page-content{animation:fadeInUp .5s ease both}
        @keyframes fadeInUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}

        /* ===== BACK TO TOP ===== */
        .ic-back-top{position:fixed;bottom:90px;right:24px;width:42px;height:42px;border-radius:50%;background:#000;color:#fff;border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-size:18px;cursor:pointer;z-index:899;opacity:0;visibility:hidden;transform:translateY(8px);transition:all .25s;box-shadow:0 4px 12px rgba(0,0,0,.2)}
        .ic-back-top.visible{opacity:1;visibility:visible;transform:translateY(0)}
        .ic-back-top:hover{background:var(--gold);transform:translateY(-2px)}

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
@include('partials.icons')
<a href="#main-content" class="skip-link">Skip to content</a>

@php
    $isApparel = request()->is('apparel*');
    $isAccessories = request()->is('accessories*');
    $isCustomized = request()->is('customized*');
    $isCollab = request()->is('collaboration*');
    $isMore = request()->is('faqs*') || request()->is('sizechart*') || request()->is('locations*') || request()->is('sale*') || request()->is('riders*') || request()->is('about*');
@endphp

<header class="ic-header" role="banner">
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
                    <a href="{{ url('/riders') }}">Riders</a>
                    <a href="{{ url('/about') }}">About Us</a>
                    <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
                </div>
            </div>
        </nav>
        <div class="burger" id="icBurger">☰</div>
        <div class="ic-icons">
            <span id="icSearchIcon" title="Search" role="button" tabindex="0" aria-label="Search">
                <svg class="ic-i"><use href="#ic-search"></use></svg>
            </span>
            <a href="{{ url('/wishlist') }}" title="Wishlist" aria-label="Wishlist">
                <svg class="ic-i"><use href="#ic-heart"></use></svg>
            </a>
            <a href="{{ auth()->check() ? route('account') : route('login') }}"
               title="{{ auth()->check() ? 'My Account' : 'Account / Login' }}"
               aria-label="{{ auth()->check() ? 'My Account' : 'Account / Login' }}">
                <svg class="ic-i"><use href="#ic-user"></use></svg>
            </a>
            <a href="{{ url('/cart') }}" class="ic-cart-link" title="Cart" aria-label="Cart">
                <svg class="ic-i"><use href="#ic-bag"></use></svg>
                <span class="cart-badge" id="cartBadge" style="display:none">0</span>
            </a>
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
            <div class="drawer-account">
                @auth
                    <a href="{{ route('account') }}">My Account</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="drawer-logout-btn">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log In / Sign Up</a>
                @endauth
            </div>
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
                <a href="{{ url('/riders') }}">Riders</a>
                <a href="{{ url('/about') }}">About Us</a>
                <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
            </div>
        </div>
    </div>
</aside>

<div class="search-modal" id="icSearchModal" role="dialog" aria-label="Search products" aria-modal="true">
    <div class="search-container">
        <div class="search-header">
            <h3>Search Products</h3>
            <span class="close-search" id="icCloseSearch">✕</span>
        </div>
        <div class="search-input-wrapper">
            <input type="text" id="icSearchInput" placeholder="Search for jerseys, shirts, accessories..." autocomplete="off">
        </div>
        <div id="icSearchResults" class="search-results">
            <div class="no-results"><svg class="ic-i" style="display:inline-block;vertical-align:-3px;opacity:.5"><use href="#ic-search"></use></svg> Start typing to search products...</div>
        </div>
    </div>
</div>

<!-- Quick View Modal -->
<div class="qv-modal" id="icQuickView" role="dialog" aria-label="Product quick view" aria-modal="true">
    <div class="qv-card">
        <button class="qv-close" id="qvClose" aria-label="Close quick view">✕</button>
        <div class="qv-media">
            <img id="qvImage" src="" alt="">
            <div class="qv-thumbs" id="qvThumbs"></div>
        </div>
        <div class="qv-body">
            <div class="qv-cat" id="qvCat"></div>
            <h2 class="qv-title" id="qvTitle"></h2>
            <div class="qv-price" id="qvPrice"></div>
            <div class="qv-stock" id="qvStock"></div>
            <div class="qv-desc" id="qvDesc"></div>
            <div class="qv-qty">
                <label>Qty</label>
                <div class="qv-stepper">
                    <button type="button" id="qvMinus" aria-label="Decrease quantity">−</button>
                    <input type="number" id="qvQty" value="1" min="1" inputmode="numeric">
                    <button type="button" id="qvPlus" aria-label="Increase quantity">+</button>
                </div>
            </div>
            <div class="qv-actions">
                <button type="button" class="qv-add" id="qvAdd">Add to Cart</button>
                <a href="#" class="qv-details-link" id="qvDetails">View full details →</a>
            </div>
        </div>
    </div>
</div>

<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
<main class="ic-page-content" id="main-content" role="main">
@yield('content')
</main>

<!-- Floating Chat Button -->
<a href="https://www.facebook.com/messages/t/207056932827392" target="_blank" class="fab-chat" title="Chat with us on Messenger" aria-label="Message us on Facebook Messenger">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.908 1.434 5.503 3.678 7.2V22l3.378-1.855c.9.25 1.855.384 2.944.384 5.523 0 10-4.145 10-9.243S17.523 2 12 2z" fill="#fff"/><path d="M13.25 14.5l-2.5-2.667L6 14.5l5.25-5.583 2.563 2.667L18.5 8.917 13.25 14.5z" fill="#0084FF"/></svg>
</a>

<!-- Cart Toast (for inner pages) -->
<div class="ic-toast" id="icCartToast">
    <span class="ic-toast-icon">&#10003;</span>
    <span class="ic-toast-text" id="icToastText">Added to cart</span>
    <a href="{{ url('/cart') }}" class="ic-toast-action">View Cart</a>
</div>

<!-- Back to Top -->
<button class="ic-back-top" id="icBackTop" aria-label="Back to top">&uarr;</button>

<footer class="ic-footer" role="contentinfo">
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
                <a href="{{ url('/riders') }}">Riders</a>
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
                <a href="https://www.facebook.com/imprintcustomsph" target="_blank" rel="noopener" title="Facebook" aria-label="Imprint Customs on Facebook">
                    <svg class="ic-i"><use href="#ic-facebook"></use></svg>
                </a>
                <a href="https://www.instagram.com/imprintcustomsph" target="_blank" rel="noopener" title="Instagram" aria-label="Imprint Customs on Instagram">
                    <svg class="ic-i"><use href="#ic-instagram"></use></svg>
                </a>
                <a href="https://www.youtube.com/@imprintcustoms" target="_blank" rel="noopener" title="YouTube" aria-label="Imprint Customs on YouTube">
                    <svg class="ic-i"><use href="#ic-youtube"></use></svg>
                </a>
                <a href="https://www.tiktok.com/@imprintcustoms" target="_blank" rel="noopener" title="TikTok" aria-label="Imprint Customs on TikTok">
                    <svg class="ic-i"><use href="#ic-tiktok"></use></svg>
                </a>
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
    peso(p){ return new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(Number(p)||0); },
    updateBadge(){ const b=document.getElementById('cartBadge'); if(!b)return; const c=this.count(); b.textContent=c; b.style.display=c>0?'flex':'none'; }
};
document.addEventListener('DOMContentLoaded', ()=>window.ICCart.updateBadge());

/* ---------- SALE PRICING HELPERS (global) ---------- */
window.ICSale = {
    onSale(p){ return p && p.sale_price != null && p.sale_price !== '' && Number(p.sale_price) > 0 && Number(p.sale_price) < Number(p.price); },
    effective(p){ return this.onSale(p) ? p.sale_price : p.price; },
    pct(p){ return Math.round((1 - Number(p.sale_price)/Number(p.price)) * 100); },
    badgeHtml(p){ return this.onSale(p) ? `<div class="pct-badge">-${this.pct(p)}%</div>` : ''; },
    priceHtml(p, fmt){
        return this.onSale(p)
            ? `<div class="product-price-wrap"><span class="product-price sale">${fmt(this.effective(p))}</span><span class="product-price-orig">${fmt(p.price)}</span></div>`
            : `<div class="product-price">${fmt(p.price)}</div>`;
    }
};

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
    const peso = p => !p ? 'Price upon request' : new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(p);
    async function fetchProducts(){
        try { const r = await fetch('/api/products'); allProducts = (await r.json()) || []; } catch(e){ allProducts = []; }
    }
    function search(q){
        if (!q.trim()){ results.innerHTML='<div class="no-results"><svg class="ic-i" style="display:inline-block;vertical-align:-3px;opacity:.5"><use href="#ic-search"></use></svg> Start typing to search products...</div>'; return; }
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
    function shutSearch(){ modal.classList.remove('active'); document.body.style.overflow=''; input.value=''; results.innerHTML='<div class="no-results"><svg class="ic-i" style="display:inline-block;vertical-align:-3px;opacity:.5"><use href="#ic-search"></use></svg> Start typing to search products...</div>'; }
    if (searchIcon) searchIcon.addEventListener('click', openSearch);
    if (closeSearch) closeSearch.addEventListener('click', shutSearch);
    if (modal) modal.addEventListener('click', e => { if (e.target === modal) shutSearch(); });
    let dq; if (input) input.addEventListener('input', e => { clearTimeout(dq); dq = setTimeout(() => search(e.target.value), 300); });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape'){ if (modal.classList.contains('active')) shutSearch(); if (drawer.classList.contains('active')) shutDrawer(); }
    });

    /* ---------- SCROLL PROGRESS + BACK TO TOP ---------- */
    const btt = document.getElementById('icBackTop');
    const prog = document.getElementById('scrollProgress');
    function onScroll(){
        const h = document.documentElement.scrollHeight - window.innerHeight;
        if(prog && h > 0) prog.style.width = (window.scrollY / h * 100) + '%';
        if(btt) btt.classList.toggle('visible', window.scrollY > 500);
    }
    window.addEventListener('scroll', onScroll, {passive:true});
    if (btt) btt.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

    /* ---------- CART TOAST (global) ---------- */
    window.showCartToast = function(title) {
        const toast = document.getElementById('icCartToast');
        const text = document.getElementById('icToastText');
        if (!toast || !text) return;
        text.textContent = title ? '"'+title+'" added to cart' : 'Added to cart';
        toast.classList.add('active');
        clearTimeout(toast._t);
        toast._t = setTimeout(() => toast.classList.remove('active'), 3500);
    };

    /* ---------- ADD TO CART DELEGATED (global) ---------- */
    document.addEventListener('click', function(e){
        const btn = e.target.closest('.add-cart-btn');
        if (!btn) return;
        e.preventDefault(); e.stopPropagation();
        window.ICCart.add({id:btn.dataset.id, title:btn.dataset.title, price:btn.dataset.price, image:btn.dataset.image}, 1);
        window.showCartToast(btn.dataset.title);
        const orig = btn.textContent; btn.textContent='Added ✓'; btn.classList.add('added');
        setTimeout(()=>{btn.textContent=orig; btn.classList.remove('added');}, 1200);
    });

    /* ---------- WISHLIST (localStorage) ---------- */
    window.ICWishlist = {
        key: 'ic_wishlist_v1',
        get(){ try { return JSON.parse(localStorage.getItem(this.key)) || []; } catch(e){ return []; } },
        save(items){ localStorage.setItem(this.key, JSON.stringify(items)); },
        has(id){ return this.get().some(i=>String(i.id)===String(id)); },
        toggle(item){
            let items = this.get();
            const idx = items.findIndex(i=>String(i.id)===String(item.id));
            if(idx>-1){ items.splice(idx,1); } else { items.unshift({id:item.id,title:item.title,price:item.price,image:item.image}); }
            this.save(items);
            return idx===-1;
        },
        count(){ return this.get().length; }
    };

    document.addEventListener('click', function(e){
        const btn = e.target.closest('.wishlist-btn');
        if(!btn) return;
        e.preventDefault(); e.stopPropagation();
        const added = window.ICWishlist.toggle({id:btn.dataset.id, title:btn.dataset.title, price:btn.dataset.price, image:btn.dataset.image});
        btn.classList.toggle('active', added);
        // Swap the sprite reference rather than the element, so the button keeps focus/ARIA.
        const use = btn.querySelector('use');
        if (use) use.setAttribute('href', added ? '#ic-heart-filled' : '#ic-heart');
        btn.setAttribute('aria-label', added ? 'Remove from wishlist' : 'Add to wishlist');
        window.showCartToast(added ? 'Added to wishlist' : 'Removed from wishlist');
    });

    /* ---------- QUICK VIEW (global) ---------- */
    const qv = document.getElementById('icQuickView');
    if (qv) {
        const qvEsc = s => !s ? '' : String(s).replace(/[&<>"]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));
        const qvPeso = p => !p ? 'Price upon request'
            : new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(Number(p));
        const qvImg = document.getElementById('qvImage');
        const qvThumbs = document.getElementById('qvThumbs');
        const qvQty = document.getElementById('qvQty');
        const qvAdd = document.getElementById('qvAdd');
        const qvDetails = document.getElementById('qvDetails');
        let qvCurrent = null;

        function openQuickView(d){
            qvCurrent = d;
            document.getElementById('qvCat').textContent = d.category || 'Collection';
            document.getElementById('qvTitle').textContent = d.title || '';
            document.getElementById('qvPrice').textContent = qvPeso(d.price);
            qvImg.src = d.image || 'https://placehold.co/600x600/eee/aaa?text=IC';
            qvImg.alt = d.title || '';
            qvDetails.href = d.url || ('/product/' + d.id);

            // Thumbnails from default + hover images (dedup, skip empties)
            const imgs = [d.image, d.hover].filter((v,i,a) => v && a.indexOf(v) === i);
            qvThumbs.innerHTML = imgs.length > 1 ? imgs.map((src,i) =>
                `<button type="button" class="qv-thumb${i===0?' active':''}" data-src="${qvEsc(src)}"><img src="${qvEsc(src)}" alt=""></button>`
            ).join('') : '';

            // Stock state
            const stockEl = document.getElementById('qvStock');
            const stock = d.stock;
            if (stock === '' || stock === null || stock === undefined || isNaN(Number(stock))) {
                stockEl.textContent = ''; stockEl.className = 'qv-stock';
                qvAdd.disabled = false;
            } else if (Number(stock) <= 0) {
                stockEl.textContent = 'Out of stock'; stockEl.className = 'qv-stock out';
                qvAdd.disabled = true;
            } else if (Number(stock) <= 5) {
                stockEl.textContent = `Only ${Number(stock)} left in stock`; stockEl.className = 'qv-stock low';
                qvAdd.disabled = false;
            } else {
                stockEl.textContent = 'In stock'; stockEl.className = 'qv-stock in';
                qvAdd.disabled = false;
            }

            const descEl = document.getElementById('qvDesc');
            descEl.textContent = d.desc || '';
            descEl.style.display = d.desc ? 'block' : 'none';

            qvQty.value = 1;
            qvAdd.disabled ? (qvAdd.textContent = 'Out of Stock') : (qvAdd.textContent = 'Add to Cart');
            qvAdd.classList.remove('added');

            qv.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function shutQuickView(){ qv.classList.remove('active'); document.body.style.overflow=''; }

        // Trigger from any .qv-btn on a product card
        document.addEventListener('click', function(e){
            const btn = e.target.closest('.qv-btn');
            if (!btn) return;
            e.preventDefault(); e.stopPropagation();
            openQuickView({
                id: btn.dataset.id, title: btn.dataset.title, price: btn.dataset.price,
                image: btn.dataset.image, hover: btn.dataset.hover, category: btn.dataset.category,
                desc: btn.dataset.desc, stock: btn.dataset.stock, url: btn.dataset.url
            });
        });

        qvThumbs.addEventListener('click', function(e){
            const t = e.target.closest('.qv-thumb');
            if (!t) return;
            qvImg.src = t.dataset.src;
            qvThumbs.querySelectorAll('.qv-thumb').forEach(x => x.classList.toggle('active', x === t));
        });

        document.getElementById('qvMinus').addEventListener('click', () => { qvQty.value = Math.max(1, (parseInt(qvQty.value)||1) - 1); });
        document.getElementById('qvPlus').addEventListener('click', () => { qvQty.value = (parseInt(qvQty.value)||1) + 1; });

        qvAdd.addEventListener('click', () => {
            if (!qvCurrent || qvAdd.disabled) return;
            const qty = Math.max(1, parseInt(qvQty.value)||1);
            window.ICCart.add({id:qvCurrent.id, title:qvCurrent.title, price:qvCurrent.price, image:qvCurrent.image}, qty);
            qvAdd.textContent = 'Added ✓'; qvAdd.classList.add('added');
            window.showCartToast(qvCurrent.title);
            setTimeout(shutQuickView, 700);
        });

        document.getElementById('qvClose').addEventListener('click', shutQuickView);
        qv.addEventListener('click', e => { if (e.target === qv) shutQuickView(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && qv.classList.contains('active')) shutQuickView(); });
    }
})();
</script>
@stack('scripts')
@include('partials.cursor')
<script>if('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(()=>{});</script>
</body>
</html>
