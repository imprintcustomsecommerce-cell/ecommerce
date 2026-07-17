{{-- resources/views/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
{{-- Hero art is the largest paint on the page — fetch it early so it isn't the LCP bottleneck --}}
<link rel="preload" as="image" href="{{ asset('hero/hero-road.webp') }}" media="(min-width: 901px)">
<link rel="preload" as="image" href="{{ asset('hero/hero-dirt.webp') }}" media="(max-width: 900px)">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Imprint Customs — Premium motorcycle & lifestyle apparel, custom merch, and exclusive collaborations. Based in Antipolo, PH since 2013.">
<meta name="keywords" content="custom apparel, motorcycle clothing, streetwear Philippines, sublimation printing, custom jersey, Imprint Customs">
<meta property="og:site_name" content="Imprint Customs">
<meta property="og:title" content="Imprint Customs - Premium Apparel & Custom Merch">
<meta property="og:description" content="Premium motorcycle & lifestyle apparel, streetwear essentials, and custom-made merchandise since 2013.">
<meta property="og:image" content="{{ asset('hero/hero-road.webp') }}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url('/') }}">
<link rel="canonical" href="{{ url('/') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Imprint Customs - Premium Apparel & Custom Merch">
<meta name="twitter:description" content="Premium motorcycle & lifestyle apparel, streetwear essentials, and custom-made merchandise since 2013.">
<meta name="twitter:image" content="{{ asset('hero/hero-road.webp') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<title>Imprint Customs - Premium Apparel & Custom Merch</title>
<style>
:root {
    --black: #000;
    --panel: #0a0a0a;
    --gold: #a57c4c;
    --gold-light: rgba(165, 124, 76, 0.1);
    --ink: #111;
    --muted: #666;
    --line: #ececec;
    --bg-soft: #f8f8f8;
    --maxw: 1400px;
    --font: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
    --radius-sm: 12px;
    --radius-md: 20px;
    --radius-lg: 32px;
    --radius-xl: 48px;
    --shadow-sm: 0 4px 12px rgba(0,0,0,0.04);
    --shadow-md: 0 12px 32px rgba(0,0,0,0.08);
    --shadow-lg: 0 24px 48px rgba(0,0,0,0.12);
    --ease-out: cubic-bezier(0.2, 0.9, 0.4, 1.05);
    --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);
}

* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
    font-family: var(--font);
    background: #fff;
    color: var(--ink);
    overflow-x: hidden;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* ================= ANNOUNCEMENT BAR ================= */
.announcement-bar {
    background: linear-gradient(90deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);
    color: #fff;
    text-align: center;
    padding: 10px 20px;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
}
.announcement-bar::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(165,124,76,0.1), transparent);
    animation: shimmer 3s infinite;
}
@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}
.announcement-bar span { color: var(--gold); font-weight: 700; }
.announcement-close {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    opacity: 0.6;
    transition: opacity 0.2s;
    font-size: 14px;
}
.announcement-close:hover { opacity: 1; }

/* ================= HEADER ================= */
.header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: var(--black);
    border-bottom: 1px solid #1a1a1a;
    backdrop-filter: blur(20px);
}
.header-inner {
    max-width: var(--maxw);
    margin: 0 auto;
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}
.logo { flex-shrink: 0; }
.logo img { height: 48px; width: auto; display: block; }

/* ================= DESKTOP NAV ================= */
.nav {
    display: flex;
    align-items: center;
    gap: 32px;
    font-size: 13px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-weight: 500;
}
.nav a {
    color: #fff;
    text-decoration: none;
    position: relative;
    padding: 6px 0;
    transition: opacity 0.2s;
}
.nav a:hover { opacity: 0.85; }
.nav a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 0%;
    height: 1.5px;
    background: var(--gold);
    transition: width 0.25s ease;
}
.nav a:hover::after { width: 100%; }

/* DROPDOWN */
.dropdown { position: relative; }
.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(14px);
    min-width: 250px;
    background: #0b0b0b;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 16px;
    padding: 10px;
    display: flex;
    flex-direction: column;
    gap: 2px;
    box-shadow: 0 24px 55px rgba(0, 0, 0, 0.55);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.22s ease, transform 0.22s var(--ease-out), visibility 0.22s;
    z-index: 1200;
    pointer-events: none;
}
.dropdown-menu::before {
    content: "";
    position: absolute;
    bottom: 100%;
    left: 0;
    right: 0;
    height: 16px;
}
.dropdown-menu::after {
    content: "";
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    border: 7px solid transparent;
    border-bottom-color: #0b0b0b;
}
.dropdown.active .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(8px);
    pointer-events: auto;
}
.dropdown-title {
    font-size: 10.5px;
    letter-spacing: 2px;
    font-weight: 700;
    color: #888;
    padding: 6px 14px 12px;
    margin-bottom: 4px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    text-transform: uppercase;
}
.dropdown-menu a {
    color: #e6e6e6;
    text-transform: none;
    letter-spacing: normal;
    font-size: 14.5px;
    font-weight: 450;
    padding: 11px 16px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: background 0.18s ease, color 0.18s ease, padding-left 0.18s ease;
}
.dropdown-menu a:hover {
    background: rgba(255, 255, 255, 0.06);
    color: #fff;
    padding-left: 22px;
}
.dropdown-menu a::after {
    content: "\203A";
    position: static;
    width: auto;
    height: auto;
    background: none;
    font-size: 18px;
    font-weight: 400;
    color: var(--gold);
    opacity: 0;
    transform: translateX(-6px);
    transition: opacity 0.18s ease, transform 0.18s ease;
}
.dropdown-menu a:hover::after {
    opacity: 1;
    transform: translateX(0);
}

/* Icons */
.ic-i { width: 20px; height: 20px; display: block; pointer-events: none; }
/* 44px tap box (WCAG 2.5.5 / Apple HIG) — the icon itself stays 20px */
.icons > span, .icons > a {
    color: #fff;
    text-decoration: none;
    line-height: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    position: relative;
    -webkit-tap-highlight-color: transparent;
    transition: color .2s, transform .15s;
}
.icons > span:hover, .icons > a:hover { color: var(--gold); transform: translateY(-1px); }
.icons {
    display: flex;
    gap: 6px;
    color: #fff;
    cursor: pointer;
    flex-shrink: 0;
    align-items: center;
}
.icons span, .icons a {
    transition: opacity 0.2s, transform 0.2s;
    cursor: pointer;
    color: #fff;
    text-decoration: none;
}
.icons span:hover, .icons a:hover {
    opacity: 0.7;
    transform: scale(1.1);
}
.cart-badge {
    position: absolute;
    top: 5px;
    right: 4px;
    pointer-events: none;
    min-width: 17px;
    height: 17px;
    padding: 0 4px;
    background: var(--gold);
    color: #fff;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    animation: badgePop 0.3s var(--ease-spring);
}
@keyframes badgePop {
    0% { transform: scale(0); }
    100% { transform: scale(1); }
}
.add-cart-btn {
    margin-top: 12px;
    width: 100%;
    padding: 10px;
    background: var(--black);
    color: #fff;
    border: none;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
}
.add-cart-btn:hover { background: var(--gold); transform: translateY(-1px); }
.add-cart-btn.added { background: #166534; }

/* ================= BURGER ================= */
.burger {
    display: none;
    font-size: 28px;
    color: #fff;
    cursor: pointer;
    user-select: none;
    line-height: 1;
    padding: 0 4px;
}

/* ================= DRAWER ================= */
.drawer {
    position: fixed;
    top: 0;
    right: -100%;
    width: min(85%, 360px);
    height: 100vh;
    background: var(--panel);
    color: #fff;
    z-index: 2100;
    transition: right 0.35s var(--ease-out);
    box-shadow: -8px 0 30px rgba(0,0,0,0.6);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}
.drawer.active { right: 0; }
.drawer-stack { position: relative; width: 100%; height: 100%; overflow: hidden; }
.drawer-view {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--panel);
    padding: 28px 22px;
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    opacity: 0;
    transition: transform 0.28s ease, opacity 0.25s ease;
    overflow-y: auto;
    visibility: hidden;
}
.drawer-view.active { transform: translateX(0); opacity: 1; visibility: visible; }
.drawer-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 18px;
    font-weight: 500;
    letter-spacing: 1px;
    padding-bottom: 18px;
    margin-bottom: 24px;
    border-bottom: 1px solid rgba(255,255,255,0.15);
}
.drawer-header .back-btn {
    cursor: pointer;
    font-size: 16px;
    font-weight: 400;
    display: flex;
    align-items: center;
    gap: 6px;
    opacity: 0.75;
    transition: opacity 0.2s;
}
.drawer-header .back-btn:hover { opacity: 1; }
.close-drawer-x { font-size: 26px; cursor: pointer; line-height: 1; opacity: 0.8; transition: opacity 0.2s; }
.close-drawer-x:hover { opacity: 1; }
.drawer-nav { display: flex; flex-direction: column; gap: 6px; }
.drawer-nav a {
    color: #fff;
    text-decoration: none;
    padding: 14px 0;
    font-size: 18px;
    font-weight: 450;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: padding-left 0.2s;
}
.drawer-nav a:active { padding-left: 6px; background: rgba(255,255,255,0.05); }
.sub-link { font-size: 20px; font-weight: 300; opacity: 0.7; }
.submenu-items { display: flex; flex-direction: column; gap: 2px; margin-top: 12px; }
.submenu-items a {
    padding: 14px 0 14px 12px;
    font-size: 17px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    justify-content: flex-start;
    gap: 12px;
    color: #fff;
    text-decoration: none;
    display: flex;
    transition: background 0.2s;
}
.submenu-items a:hover { background: rgba(255,255,255,0.05); }
.submenu-items a::before { content: "\2014"; opacity: 0.5; margin-right: 12px; font-weight: 300; }

/* ================= OVERLAY ================= */
.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.75);
    backdrop-filter: blur(4px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s;
    z-index: 2000;
    cursor: pointer;
}
.overlay.active { opacity: 1; visibility: visible; }

/* ================= SEARCH MODAL ================= */
.search-modal {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.95);
    z-index: 3000;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}
.search-modal.active { opacity: 1; visibility: visible; }
.search-container {
    width: 100%;
    max-width: 800px;
    margin: 100px 20px;
    background: #fff;
    border-radius: var(--radius-lg);
    overflow: hidden;
    transform: translateY(-30px) scale(0.97);
    transition: transform 0.3s var(--ease-out);
}
.search-modal.active .search-container { transform: translateY(0) scale(1); }
.search-header {
    padding: 24px 30px;
    background: var(--bg-soft);
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.search-header h3 { font-size: 20px; font-weight: 700; color: var(--ink); }
.close-search { font-size: 28px; cursor: pointer; color: #666; transition: color 0.2s; line-height: 1; }
.close-search:hover { color: #000; }
.search-input-wrapper { padding: 30px; border-bottom: 1px solid #e0e0e0; }
.search-input-wrapper input {
    width: 100%;
    padding: 16px 20px;
    font-size: 18px;
    border: 2px solid #e0e0e0;
    border-radius: 60px;
    outline: none;
    font-family: var(--font);
    transition: border-color 0.2s, box-shadow 0.2s;
}
.search-input-wrapper input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 4px var(--gold-light);
}
.search-results { max-height: 500px; overflow-y: auto; padding: 20px 30px; }
.search-result-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none;
    color: var(--ink);
    transition: background 0.2s, transform 0.15s;
    cursor: pointer;
    border-radius: var(--radius-sm);
}
.search-result-item:hover { background: var(--bg-soft); transform: translateX(4px); }
.search-result-image { width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); }
.search-result-info h4 { font-size: 16px; font-weight: 600; margin-bottom: 6px; }
.search-result-info p { font-size: 14px; color: #666; }
.search-result-price { margin-left: auto; font-weight: 600; color: var(--gold); }
.no-results { text-align: center; padding: 40px; color: #999; }

/* ================= HERO SECTION ================= */
/* Full-bleed rider hero */
.hero-split {
    width: 100%;
    min-height: min(88vh, 780px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    position: relative;
    overflow: hidden;
    background: #08090c url('/hero/hero-road.webp') no-repeat;
    background-size: cover;
    background-position: 62% center;
}
/* Dark scrim so the headline stays readable over the photo */
.hero-split::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg,
        rgba(6,7,10,.94) 0%,
        rgba(6,7,10,.80) 38%,
        rgba(6,7,10,.34) 68%,
        rgba(6,7,10,.10) 100%);
    pointer-events: none;
    z-index: 1;
}
.hero-container {
    max-width: 1440px;
    width: 100%;
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    position: relative;
    z-index: 2;
}
.hero-content {
    flex: 1;
    max-width: 680px;
    padding: 96px 40px 96px 60px;
    background: transparent;
    text-align: left;
}
.hero-badge {
    font-size: 12px;
    letter-spacing: 2px;
    text-transform: uppercase;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 24px;
    display: inline-block;
    background: rgba(165,124,76,.16);
    border: 1px solid rgba(165,124,76,.45);
    backdrop-filter: blur(4px);
    padding: 8px 16px;
    border-radius: 40px;
    animation: fadeInUp 0.6s ease-out;
}
.hero-title {
    font-size: clamp(2.6rem, 6vw, 4.6rem);
    font-weight: 800;
    line-height: 1.08;
    letter-spacing: -0.03em;
    color: #fff;
    margin-bottom: 24px;
    text-shadow: 0 2px 24px rgba(0,0,0,.45);
    animation: fadeInUp 0.6s ease-out 0.1s both;
}
.hero-title span {
    color: var(--gold);
    font-weight: 900;
    display: inline-block;
    position: relative;
}
.hero-title span::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 0;
    width: 100%;
    height: 5px;
    background: var(--gold);
    border-radius: 3px;
    opacity: .55;
}
.hero-description {
    font-size: 1.15rem;
    line-height: 1.6;
    color: #d6d3cf;
    margin-bottom: 40px;
    max-width: 90%;
    text-shadow: 0 1px 12px rgba(0,0,0,.5);
    animation: fadeInUp 0.6s ease-out 0.2s both;
}
.cta-group {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    align-items: center;
    animation: fadeInUp 0.6s ease-out 0.3s both;
}
.btn-primary {
    display: inline-block;
    background: var(--black);
    color: #ffffff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 17px 38px;
    border-radius: var(--radius-xl);
    transition: all 0.3s ease;
    border: 2px solid var(--black);
    cursor: pointer;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.5s;
}
.btn-primary:hover::before { left: 100%; }
.btn-primary:hover {
    background: #ffffff;
    color: var(--black);
    transform: translateY(-3px);
    box-shadow: 0 15px 30px -10px rgba(0,0,0,0.25);
}
.btn-outline {
    display: inline-block;
    background: transparent;
    color: #1f1f1f;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    letter-spacing: 0.03em;
    padding: 16px 34px;
    border-radius: var(--radius-xl);
    border: 1.5px solid #c0c0c0;
    transition: all 0.25s ease;
}
.btn-outline:hover {
    border-color: var(--gold);
    color: var(--gold);
    background: var(--gold-light);
    transform: translateY(-2px);
}
/* Hero CTAs sit on a dark photo, so they need their own treatment */
.hero-content .btn-primary {
    background: var(--gold);
    border-color: var(--gold);
    color: #fff;
}
.hero-content .btn-primary:hover {
    background: #fff;
    border-color: #fff;
    color: var(--black);
}
.hero-content .btn-outline {
    color: #fff;
    border-color: rgba(255,255,255,.45);
    backdrop-filter: blur(4px);
}
.hero-content .btn-outline:hover {
    border-color: #fff;
    color: #fff;
    background: rgba(255,255,255,.12);
}

/* Trust badges */
.trust-badge {
    display: flex;
    gap: 28px;
    margin-top: 42px;
    flex-wrap: wrap;
    animation: fadeInUp 0.6s ease-out 0.4s both;
}
.trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    color: #e8e5e1;
    letter-spacing: 0.3px;
    padding: 8px 14px;
    background: rgba(255,255,255,0.10);
    border-radius: 40px;
    border: 1px solid rgba(255,255,255,0.18);
    backdrop-filter: blur(6px);
}
.trust-item span:first-child { font-size: 18px; }

/* ================= SCROLL ANIMATIONS ================= */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInRight {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 1; transform: translateX(0); }
}
.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}
.reveal.visible {
    opacity: 1;
    transform: translateY(0);
}
.reveal-delay-1 { transition-delay: 0.1s; }
.reveal-delay-2 { transition-delay: 0.2s; }
.reveal-delay-3 { transition-delay: 0.3s; }

/* ================= SOCIAL PROOF BAR ================= */
.social-proof {
    background: var(--bg-soft);
    padding: 24px 40px;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
}
.social-proof-inner {
    max-width: var(--maxw);
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 48px;
    flex-wrap: wrap;
}
.proof-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    color: var(--muted);
    font-weight: 500;
}
.proof-number {
    font-size: 22px;
    font-weight: 800;
    color: var(--ink);
    letter-spacing: -0.5px;
}

/* ================= FEATURED PRODUCTS ================= */
.featured-products-section {
    max-width: 1440px;
    margin: 80px auto 40px;
    padding: 0 40px;
}
.section-header {
    text-align: center;
    margin-bottom: 52px;
}
.section-header h2 {
    font-size: 2.4rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: var(--ink);
    margin-bottom: 14px;
}
.section-header p {
    color: var(--muted);
    font-size: 1.05rem;
    letter-spacing: 0.2px;
    max-width: 500px;
    margin: 0 auto;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 28px;
    margin-bottom: 40px;
}
.product-card {
    background: #fff;
    border-radius: var(--radius-md);
    overflow: hidden;
    transition: all 0.35s ease;
    cursor: pointer;
    box-shadow: var(--shadow-sm);
    text-decoration: none;
    display: block;
    color: inherit;
    border: 1px solid rgba(0,0,0,0.04);
}
.product-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
    border-color: transparent;
}
.product-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: var(--bg-soft);
    border-radius: var(--radius-md) var(--radius-md) 0 0;
}
.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: opacity 0.3s ease-in-out, transform 0.5s ease;
    position: absolute;
    top: 0;
    left: 0;
}
.default-img { opacity: 1; z-index: 1; }
.hover-img { opacity: 0; z-index: 2; }
.product-card:hover .default-img { opacity: 0; }
.product-card:hover .hover-img { opacity: 1; transform: scale(1.05); }
.product-info { padding: 20px 16px 24px; text-align: center; }
.product-title {
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.product-price {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--gold);
    letter-spacing: 0.3px;
}
.product-category {
    font-size: 0.7rem;
    text-transform: uppercase;
    color: #999;
    letter-spacing: 1.5px;
    margin-top: 6px;
    font-weight: 500;
}

/* ================= COLLABORATION SECTION ================= */
.collaboration-section {
    max-width: 1440px;
    margin: 80px auto;
    padding: 0 40px;
}
.collab-header { text-align: center; margin-bottom: 52px; }
.collab-header h2 {
    font-size: 2.4rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: var(--ink);
    margin-bottom: 14px;
}
.collab-header p { color: var(--muted); font-size: 1.05rem; }

/* Featured collaboration banner */
.collab-feature {
    max-width: 1200px;
    margin: 0 auto 48px;
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    background: #f4f2ee;
}
.collab-feature-media { position: relative; min-height: 320px; background: #f4f2ee; }
.collab-feature-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
.collab-feature-body {
    background: var(--panel);
    color: #fff;
    padding: 48px 44px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.collab-feature-tag {
    align-self: flex-start;
    font-size: .68rem; letter-spacing: 2px; text-transform: uppercase; font-weight: 700;
    color: var(--gold);
    border: 1px solid rgba(165,124,76,.5);
    background: rgba(165,124,76,.12);
    padding: 6px 14px; border-radius: 40px; margin-bottom: 20px;
}
.collab-feature-body h3 { font-size: clamp(1.5rem, 3vw, 2.1rem); font-weight: 800; line-height: 1.12; letter-spacing: -.02em; margin-bottom: 14px; }
.collab-feature-body h3 span { color: var(--gold); }
.collab-feature-body p { color: #b9b4ad; font-size: .96rem; line-height: 1.65; margin-bottom: 26px; max-width: 42ch; }
.collab-feature-body .btn-gold { align-self: flex-start; }

@media (max-width: 820px) {
    .collab-feature { grid-template-columns: 1fr; margin-bottom: 36px; }
    .collab-feature-media { min-height: 260px; aspect-ratio: 16/10; }
    .collab-feature-body { padding: 32px 26px; }
}
.collab-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 36px;
}
.collab-card {
    background: #fff;
    border-radius: var(--radius-md);
    overflow: hidden;
    transition: transform 0.35s ease, box-shadow 0.35s ease;
    cursor: pointer;
    box-shadow: var(--shadow-sm);
    text-decoration: none;
    display: block;
    color: inherit;
    border: 1px solid rgba(0,0,0,0.04);
}
.collab-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
}
.collab-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: var(--bg-soft);
}
.collab-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}
.collab-card:hover .collab-image { transform: scale(1.06); }
.collab-info { padding: 24px 20px; text-align: center; }
.collab-brand {
    font-size: 0.72rem;
    text-transform: uppercase;
    color: var(--gold);
    letter-spacing: 2px;
    font-weight: 700;
    margin-bottom: 8px;
}
.collab-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 12px; color: var(--ink); }
.collab-description { font-size: 0.9rem; line-height: 1.5; color: var(--muted); margin-bottom: 16px; }
.collab-price { font-size: 1rem; font-weight: 700; color: var(--gold); }
.collab-badge {
    display: inline-block;
    background: var(--black);
    color: #fff;
    font-size: 0.68rem;
    padding: 5px 14px;
    border-radius: 20px;
    margin-top: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

/* View All */
.view-all-link { text-align: center; margin-top: 44px; }
.view-all-btn {
    display: inline-block;
    background: transparent;
    border: 2px solid var(--ink);
    padding: 14px 36px;
    font-weight: 600;
    text-decoration: none;
    color: var(--ink);
    border-radius: 40px;
    transition: all 0.25s ease;
    font-size: 14px;
    letter-spacing: 0.5px;
}
.view-all-btn:hover {
    background: var(--ink);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Loading & Empty */
.loading-spinner { text-align: center; padding: 60px; font-size: 1rem; color: #888; }
.empty-message { text-align: center; padding: 60px; color: #888; font-size: 1rem; }

/* Touch tap targets — coarse pointers only, so desktop is unchanged */
@media (pointer: coarse) {
    .add-cart-btn { min-height: 44px; }
    .qv-btn { min-height: 44px; }
    .drops-nav { width: 44px; height: 44px; }
    .qv-close, .qv-stepper button { min-width: 44px; min-height: 44px; }
    .qv-thumb { width: 52px; height: 52px; }
}

/* ================= DROPS CAROUSEL ================= */
.drops {
    max-width: 1440px;
    margin: 80px auto;
    padding: 0 40px;
    position: relative;
}
.drops-head { text-align: center; margin-bottom: 32px; }
.drops-head h2 {
    font-size: clamp(1.7rem, 3.4vw, 2.3rem);
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
}
.drops-head p { color: var(--muted); font-size: 0.98rem; }

.drops-viewport { overflow: hidden; border-radius: var(--radius-md); }
.drops-track {
    display: flex;
    gap: 18px;
    transition: transform .55s cubic-bezier(.2,.9,.4,1.05);
    will-change: transform;
}
.drop-slide {
    flex: 0 0 calc((100% - 36px) / 3); /* 3 across on desktop */
    border-radius: var(--radius-md);
    overflow: hidden;
    background: var(--bg-soft);
    position: relative;
    aspect-ratio: 1 / 1;
}
.drop-slide img {
    position: absolute;
    inset: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    transition: opacity .45s ease, transform .6s ease;
}
/* Real product shot sits on top; the chibi artwork fades in underneath it on hover. */
.drop-photo { opacity: 1; z-index: 2; }
.drop-chibi { opacity: 0; z-index: 1; }
.drop-slide.has-chibi:hover .drop-photo { opacity: 0; }
.drop-slide.has-chibi:hover .drop-chibi { opacity: 1; }
.drop-slide:hover img { transform: scale(1.04); }

/* Little hint that there's a second image to see */
.drop-slide.has-chibi::after {
    content: '✦';
    position: absolute;
    top: 10px; right: 12px;
    z-index: 3;
    font-size: 13px;
    color: var(--gold);
    background: rgba(10,10,10,.55);
    width: 26px; height: 26px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    opacity: .85;
    transition: opacity .3s, transform .3s;
}
.drop-slide.has-chibi:hover::after { opacity: 0; transform: scale(.6); }

.drops-nav {
    position: absolute;
    top: 50%;
    width: 46px; height: 46px;
    border-radius: 50%;
    background: rgba(255,255,255,.94);
    border: 1px solid var(--line);
    box-shadow: var(--shadow-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #222;
    cursor: pointer; z-index: 3;
    transition: background .2s, transform .15s, opacity .2s;
}
.drops-nav:hover { background: #fff; transform: translateY(-50%) scale(1.08); }
.drops-nav.prev { left: 8px; transform: translateY(-50%); }
.drops-nav.next { right: 8px; transform: translateY(-50%); }
.drops-nav:disabled { opacity: .35; cursor: default; }

.drops-dots { display: flex; justify-content: center; gap: 2px; margin-top: 14px; }
/* The visible dot is small, but the button carries a 44px-tall hit area around it */
.drops-dot {
    width: 24px; height: 44px;
    background: none; border: none; padding: 0; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    -webkit-tap-highlight-color: transparent;
}
.drops-dot::before {
    content: '';
    width: 8px; height: 8px; border-radius: 50%;
    background: #d8d4cf;
    transition: width .25s, background .25s;
}
.drops-dot.active::before { width: 26px; border-radius: 5px; background: var(--gold); }
.drops-dot:hover::before { background: #b9b3ab; }
.drops-dot.active:hover::before { background: var(--gold); }

@media (max-width: 900px) {
    .drop-slide { flex: 0 0 calc((100% - 18px) / 2); } /* 2 across */
}
@media (max-width: 560px) {
    .drops { padding: 0 20px; }
    .drop-slide { flex: 0 0 100%; }
    /* Keep arrows at the 44px touch minimum here — small screens are where
       they're tapped, not clicked, so shrinking them would be backwards. */
    .drops-nav { width: 44px; height: 44px; font-size: 18px; }
}

/* ================= WHAT WE OFFER ================= */
.offer-section {
    max-width: 1440px;
    margin: 80px auto;
    padding: 0 40px;
}
.offer-container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 60px;
    background: linear-gradient(135deg, #f9f9f9 0%, #f2f0ed 100%);
    border-radius: var(--radius-xl);
    overflow: hidden;
    padding: 70px;
    border: 1px solid var(--line);
}
.offer-content { flex: 1; }
.offer-badge {
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 18px;
    display: inline-block;
    background: var(--gold-light);
    padding: 6px 14px;
    border-radius: 30px;
}
.offer-title {
    font-size: 2.5rem;
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 24px;
    color: var(--ink);
    letter-spacing: -0.5px;
}
.offer-description {
    font-size: 1rem;
    line-height: 1.7;
    color: #555;
    margin-bottom: 28px;
}
.services-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px 24px;
    margin-top: 24px;
}
.service-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 0.9rem;
    color: #333;
    padding: 12px 16px;
    background: rgba(255,255,255,0.8);
    border-radius: var(--radius-sm);
    border: 1px solid rgba(0,0,0,0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}
.service-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}
.service-item span:first-child { font-size: 20px; }
.offer-media { flex: 1; display: flex; justify-content: center; align-items: center; }
.offer-media img {
    width: 100%;
    max-width: 500px;
    height: auto;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-md);
    transition: transform 0.4s ease;
}
.offer-media img:hover { transform: scale(1.03) rotate(0.5deg); }

/* ================= NEWSLETTER SECTION ================= */
.newsletter-section {
    max-width: 1440px;
    margin: 0 auto 80px;
    padding: 0 40px;
}
.newsletter-container {
    background: var(--black);
    border-radius: var(--radius-xl);
    padding: 64px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.newsletter-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 30% 50%, rgba(165,124,76,0.08) 0%, transparent 50%);
    pointer-events: none;
}
.newsletter-container h2 {
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    margin-bottom: 12px;
    position: relative;
}
.newsletter-container p {
    color: #aaa;
    font-size: 1rem;
    margin-bottom: 32px;
    position: relative;
}
.newsletter-form {
    display: flex;
    gap: 12px;
    max-width: 480px;
    margin: 0 auto;
    position: relative;
}
.newsletter-form input {
    flex: 1;
    padding: 16px 24px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.15);
    background: rgba(255,255,255,0.05);
    color: #fff;
    font-size: 15px;
    font-family: var(--font);
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.newsletter-form input::placeholder { color: #666; }
.newsletter-note { min-height: 20px; margin-top: 14px; font-size: .88rem; font-weight: 600; }
.newsletter-note.ok { color: #86efac; }
.newsletter-note.err { color: #fca5a5; }
.newsletter-form input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(165,124,76,0.2);
}
.newsletter-form button {
    padding: 16px 32px;
    border-radius: 50px;
    border: none;
    background: var(--gold);
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: all 0.2s;
    font-family: var(--font);
    white-space: nowrap;
}
.newsletter-form button:hover {
    background: #8a6538;
    transform: translateY(-2px);
}

/* ================= CART TOAST ================= */
.cart-toast {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: var(--panel);
    color: #fff;
    padding: 16px 24px;
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-lg);
    display: flex;
    align-items: center;
    gap: 12px;
    z-index: 5000;
    transform: translateY(120%);
    opacity: 0;
    transition: transform 0.35s var(--ease-out), opacity 0.3s ease;
    font-size: 14px;
    font-weight: 500;
    border: 1px solid rgba(255,255,255,0.1);
}
.cart-toast.active { transform: translateY(0); opacity: 1; }
.cart-toast .toast-icon { font-size: 18px; }
.cart-toast .toast-action {
    margin-left: 12px;
    background: var(--gold);
    color: #fff;
    padding: 6px 14px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: background 0.2s;
}
.cart-toast .toast-action:hover { background: #8a6538; }

/* ================= FOOTER ================= */
.footer {
    background: var(--panel);
    color: #fff;
    padding: 80px 40px 32px;
    margin-top: 0;
}
.footer-inner { max-width: var(--maxw); margin: 0 auto; }
.footer-top {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 48px;
    padding-bottom: 48px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.footer-brand p {
    color: #aaa;
    font-size: 0.9rem;
    line-height: 1.7;
    margin-top: 16px;
    max-width: 300px;
}
.footer-brand img { height: 260px; width: auto; }
.footer-col h4 {
    font-size: 0.75rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    font-weight: 700;
    color: var(--gold);
    margin-bottom: 20px;
}
.footer-col a {
    display: block;
    color: #bbb;
    text-decoration: none;
    font-size: 0.9rem;
    margin-bottom: 12px;
    transition: color 0.2s, transform 0.2s;
}
.footer-col a:hover { color: #fff; transform: translateX(3px); }
.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 28px;
    flex-wrap: wrap;
    gap: 12px;
}
.footer-bottom p { font-size: 0.8rem; color: #666; }
.footer-socials { display: flex; gap: 16px; }
.footer-socials a {
    color: #777;
    text-decoration: none;
    line-height: 0;
    display: inline-flex;
    padding: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
    transition: color 0.2s, background 0.2s, transform 0.2s;
}
.footer-socials a:hover { color: #fff; background: var(--gold); transform: translateY(-2px); }
.footer-socials .ic-i { width: 17px; height: 17px; }
.footer-socials a:hover { color: #fff; transform: translateY(-2px); }

/* ================= BACK TO TOP ================= */
.back-to-top {
    position: fixed;
    bottom: 24px;
    left: 24px;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--black);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    cursor: pointer;
    z-index: 900;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
    box-shadow: var(--shadow-md);
}
.back-to-top.visible { opacity: 1; visibility: visible; transform: translateY(0); }
.back-to-top:hover { background: var(--gold); transform: translateY(-2px); }

/* ================= RESPONSIVE ================= */
@media (max-width: 1200px) {
    .products-grid { grid-template-columns: repeat(4, 1fr); gap: 24px; }
}
@media (max-width: 992px) {
    .products-grid { grid-template-columns: repeat(3, 1fr); gap: 22px; }
    .collab-grid { grid-template-columns: repeat(2, 1fr); gap: 28px; }
    .services-list { grid-template-columns: 1fr; }
}
@media (max-width: 900px) {
    /* Portrait rider shot crops far better on narrow screens than the wide action frame */
    .hero-split {
        background-image: url('/hero/hero-dirt.webp');
        background-position: 50% 18%;
        min-height: min(84vh, 640px);
        align-items: flex-end;
    }
    .hero-split::before {
        background: linear-gradient(180deg,
            rgba(6,7,10,.45) 0%,
            rgba(6,7,10,.62) 45%,
            rgba(6,7,10,.93) 100%);
    }
    .hero-container { gap: 20px; padding: 12px; }
    .hero-content { max-width: 100%; padding: 24px 20px 36px 20px; text-align: center; }
    .hero-description { max-width: 100%; margin: 0 auto 26px; font-size: 1rem; }
    .hero-badge { margin-bottom: 16px; }
    .hero-title { margin-bottom: 16px; }
    .cta-group { justify-content: center; gap: 12px; }
    .trust-badge { justify-content: center; margin-top: 24px; gap: 10px; }
    .trust-item { font-size: 12px; padding: 6px 12px; }
    .featured-products-section, .collaboration-section { padding: 0 24px; }
    .nav { display: none; }
    .burger { display: block; }
    .header-inner { padding: 12px 20px; }
    .logo img { height: 42px; }
    .icons { gap: 14px; }
    .offer-container { flex-direction: column; text-align: center; padding: 40px 30px; }
    .offer-content { text-align: center; }
    .services-list { text-align: left; }
    .footer-top { grid-template-columns: 1fr 1fr; gap: 32px; }
    .footer { padding: 48px 24px 28px; }
    .social-proof-inner { gap: 24px; }
    .newsletter-container { padding: 48px 30px; }
    .newsletter-form { flex-direction: column; }
    .featured img { width: 100%; }
}
@media (min-width: 901px) {
    .featured img { width: 72%; margin: 0 auto; }
}
@media (max-width: 768px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .collab-grid { grid-template-columns: 1fr; gap: 24px; }
}
@media (max-width: 550px) {
    .footer-top { grid-template-columns: 1fr; }
    .footer-bottom { flex-direction: column; text-align: center; }
}
@media (max-width: 480px) {
    .drawer { width: 85%; }
    .drawer-view { padding: 22px 18px; }
    .products-grid { grid-template-columns: 1fr; }
    .product-title { font-size: 0.95rem; }
    .search-container { margin: 60px 15px; }
    .offer-title { font-size: 1.8rem; }
    .offer-section, .newsletter-section { padding: 0 16px; }
    .announcement-bar { font-size: 11px; padding: 8px 36px 8px 16px; }
}

/* ===== SALE / DISCOUNT ===== */
.pct-badge{position:absolute;top:12px;left:12px;background:#dc2626;color:#fff;font-size:.72rem;font-weight:800;letter-spacing:.3px;padding:5px 11px;border-radius:20px;z-index:4;box-shadow:0 2px 8px rgba(220,38,38,.35)}
.product-price-wrap{display:flex;align-items:baseline;justify-content:center;gap:8px;flex-wrap:wrap}
.product-price.sale{color:#dc2626}
.product-price-orig{font-size:.82rem;font-weight:500;color:#aaa;text-decoration:line-through}

/* ===== QUICK VIEW ===== */
.qv-btn{position:absolute;left:12px;bottom:12px;right:12px;background:rgba(10,10,10,.92);color:#fff;border:none;border-radius:24px;padding:10px;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;cursor:pointer;z-index:4;opacity:0;transform:translateY(8px);transition:opacity .2s,transform .2s,background .2s;font-family:var(--font)}
.product-card:hover .qv-btn{opacity:1;transform:translateY(0)}
.qv-btn:hover{background:var(--gold)}
@media(max-width:900px){.qv-btn{opacity:1;transform:translateY(0)}}
.qv-modal{position:fixed;inset:0;z-index:4000;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(0,0,0,.72);backdrop-filter:blur(5px);opacity:0;visibility:hidden;transition:opacity .28s,visibility .28s}
.qv-modal.active{opacity:1;visibility:visible}
.qv-card{background:#fff;border-radius:26px;width:min(880px,100%);max-height:90vh;overflow:hidden;display:grid;grid-template-columns:1fr 1fr;transform:translateY(18px) scale(.98);transition:transform .28s var(--ease-out);box-shadow:0 30px 80px rgba(0,0,0,.4)}
.qv-modal.active .qv-card{transform:translateY(0) scale(1)}
.qv-media{position:relative;background:var(--bg-soft);aspect-ratio:1/1;overflow:hidden}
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
</style>
</head>
<body>
@include('partials.icons')

<!-- Announcement Bar -->
<div class="announcement-bar" id="announcementBar">
    Free shipping on orders over <span>&#8369;2,500</span> &nbsp;|&nbsp; Use code <span>IMPRINT10</span> for 10% off
    <span class="announcement-close" id="closeAnnouncement">&times;</span>
</div>

<header class="header">
    <div class="header-inner">
        <a class="logo" href="{{ url('/') }}">
            <img src="{{ asset('IMPRINT CUSTOMS LOGO\'S 2.png') }}" alt="Imprint Customs" onerror="this.onerror=null; this.src='https://placehold.co/200x60/111/fff?text=IMPRINT+CUSTOMS';">
        </a>
        <nav class="nav">
            <div class="dropdown">
                <a href="#">Apparel</a>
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
                <a href="#">Accessories</a>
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
                <a href="{{ url('/collaboration') }}">Collaboration</a>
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
                    <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Caf&eacute;</a>
                </div>
            </div>
        </nav>
        <div class="burger" id="burger">&#9776;</div>
        <div class="icons">
            <span id="searchIcon" role="button" tabindex="0" aria-label="Search"><svg class="ic-i"><use href="#ic-search"></use></svg></span>
            <a href="{{ url('/wishlist') }}" title="Wishlist" aria-label="Wishlist"><svg class="ic-i"><use href="#ic-heart"></use></svg></a>
            <a href="{{ url('/login') }}" title="Account / Login" aria-label="Account / Login"><svg class="ic-i"><use href="#ic-user"></use></svg></a>
            <a href="{{ url('/cart') }}" class="cart-link" title="Cart" aria-label="Cart"><svg class="ic-i"><use href="#ic-bag"></use></svg><span class="cart-badge" id="cartBadge" style="display:none">0</span></a>
        </div>
    </div>
</header>

<div class="overlay" id="overlay"></div>

<aside class="drawer" id="drawer">
    <div class="drawer-stack" id="drawerStack">
        <div class="drawer-view active" id="mainMenuView" data-view="main">
            <div class="drawer-header">
                <span>MENU</span>
                <span class="close-drawer-x" id="closeDrawerBtn">&times;</span>
            </div>
            <nav class="drawer-nav" id="mainDrawerNav">
                <a href="#" data-submenu="apparelSub">Apparel <span class="sub-link">&#8250;</span></a>
                <a href="#" data-submenu="accessoriesSub">Accessories <span class="sub-link">&#8250;</span></a>
                <a href="{{ url('/customized') }}">Customized Merch</a>
                <a href="#" data-submenu="collabSub">Collaboration <span class="sub-link">&#8250;</span></a>
                <a href="#" data-submenu="moreSub">More <span class="sub-link">&#8250;</span></a>
            </nav>
        </div>
        <div class="drawer-view" id="apparelSub" data-view="sub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">&larr; Back</span>
                <span class="close-drawer-x close-sub-x">&times;</span>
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
        <div class="drawer-view" id="accessoriesSub" data-view="sub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">&larr; Back</span>
                <span class="close-drawer-x close-sub-x">&times;</span>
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
        <div class="drawer-view" id="collabSub" data-view="sub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">&larr; Back</span>
                <span class="close-drawer-x close-sub-x">&times;</span>
            </div>
            <div class="submenu-items">
                <a href="{{ url('/collaboration?brand=Makina') }}">Makina</a>
                <a href="{{ url('/collaboration?brand=Secret Fresh') }}">Secret Fresh</a>
                <a href="{{ url('/collaboration?brand=JMAC') }}">JMAC</a>
            </div>
        </div>
        <div class="drawer-view" id="moreSub" data-view="sub">
            <div class="drawer-header">
                <span class="back-btn" data-back="mainMenuView">&larr; Back</span>
                <span class="close-drawer-x close-sub-x">&times;</span>
            </div>
            <div class="submenu-items">
                <a href="{{ url('/faqs') }}">FAQs</a>
                <a href="{{ url('/sizechart') }}">Size Chart</a>
                <a href="{{ url('/locations') }}">Locations</a>
                <a href="{{ url('/sale') }}">Sale</a>
                <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Caf&eacute;</a>
            </div>
        </div>
    </div>
</aside>

<!-- Search Modal -->
<div class="search-modal" id="searchModal">
    <div class="search-container">
        <div class="search-header">
            <h3>Search Products</h3>
            <span class="close-search" id="closeSearchBtn">&times;</span>
        </div>
        <div class="search-input-wrapper">
            <input type="text" id="searchInput" placeholder="Search for hoodies, shirts, accessories..." autocomplete="off">
        </div>
        <div id="searchResults" class="search-results"></div>
    </div>
</div>

<!-- Hero Section -->
<section class="hero-split">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">Limited Release &bull; Since 2013</div>
            <h1 class="hero-title">
                Define Your <span>Edge</span><br>Custom Culture.
            </h1>
            <p class="hero-description">
                Premium apparel, streetwear essentials, and custom-made merchandise.
                Elevate your style with bold designs, unmatched comfort, and craftsmanship that speaks.
            </p>
            <div class="cta-group">
                <a href="{{ url('/apparel') }}" class="btn-primary">Shop Now &rarr;</a>
                <a href="{{ url('/accessories') }}" class="btn-outline">Explore Collections</a>
            </div>
            <div class="trust-badge">
                <div class="trust-item"><span>&#10024;</span> <span>Premium Quality</span></div>
                <div class="trust-item"><span>&#9889;</span> <span>Fast Delivery</span></div>
                <div class="trust-item"><span>&#128142;</span> <span>Custom Designs</span></div>
            </div>
        </div>
    </div>
</section>

<!-- Social Proof Bar -->
<section class="social-proof reveal">
    <div class="social-proof-inner">
        <div class="proof-item">
            <span class="proof-number">10+</span>
            <span>Years in Business</span>
        </div>
        <div class="proof-item">
            <span class="proof-number">50K+</span>
            <span>Happy Customers</span>
        </div>
        <div class="proof-item">
            <span class="proof-number">500+</span>
            <span>Custom Designs</span>
        </div>
        <div class="proof-item">
            <span class="proof-number">4.9&#9733;</span>
            <span>Customer Rating</span>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products-section reveal" id="featuredProductsSection">
    <div class="section-header">
        <h2>Featured Drops</h2>
        <p>Handpicked just for you &mdash; limited edition releases and bestsellers</p>
    </div>
    <div id="featuredProductsContainer">
        <div class="loading-spinner">Loading featured products...</div>
    </div>
    <div class="view-all-link">
        <a href="{{ url('/apparel') }}" class="view-all-btn">View All Products &rarr;</a>
    </div>
</section>

<!-- Collaborations -->
<section class="collaboration-section reveal" id="collaborationSection">
    <div class="collab-header">
        <h2>Exclusive Collaborations</h2>
        <p>Limited edition drops from iconic partnerships</p>
    </div>

    <div class="collab-feature">
        <div class="collab-feature-media">
            <img src="{{ asset('hero/collab-boa.webp') }}" alt="Boys of Aerox x Imprint Customs collaboration jackets" loading="lazy"
                 onerror="this.closest('.collab-feature').style.display='none'">
        </div>
        <div class="collab-feature-body">
            <span class="collab-feature-tag">Latest Collab</span>
            <h3>Boys of Aerox <span>&times;</span> Imprint Customs</h3>
            <p>The official BOA windbreaker &mdash; "Bad Boys with a Good Heart." A limited run made with the Boys of Aerox community, printed and built in-house.</p>
            <a href="{{ url('/collaboration') }}" class="btn-gold">Explore the Collab &rarr;</a>
        </div>
    </div>

    <div id="collaborationsContainer">
        <div class="loading-spinner">Loading collaborations...</div>
    </div>
    <div class="view-all-link">
        <a href="{{ url('/collaboration') }}" class="view-all-btn">View All Collaborations &rarr;</a>
    </div>
</section>

<!-- Drops carousel -->
@php
    // Each drop shows the real product shot, swapping to its chibi artwork on hover.
    // 'chibi' => false for drops that don't have an illustrated version yet.
    $drops = [
        ['slug' => 'larrie',  'name' => 'Larrie',  'chibi' => true],
        ['slug' => 'mateo',   'name' => 'Mateo',   'chibi' => true],
        ['slug' => 'sachiko', 'name' => 'Sachiko', 'chibi' => true],
        ['slug' => 'jian',    'name' => 'Jian',    'chibi' => true],
        ['slug' => 'norse',   'name' => 'Norse',   'chibi' => true],
        ['slug' => 'umbra',   'name' => 'Umbra',   'chibi' => true],
        ['slug' => 'tiago',   'name' => 'Tiago',   'chibi' => true],
        ['slug' => 'winnie',  'name' => 'Winnie',  'chibi' => true],
        ['slug' => 'iris',    'name' => 'Iris',    'chibi' => true],
        ['slug' => 'ixia',    'name' => 'Ixia',    'chibi' => true],
        ['slug' => 'sierra',  'name' => 'Sierra',  'chibi' => false],
        ['slug' => 'lumen',   'name' => 'Lumen',   'chibi' => false],
    ];
@endphp
<section class="drops reveal" id="dropsSection" aria-roledescription="carousel" aria-label="Latest drops">
    <div class="drops-head">
        <h2>Latest Drops</h2>
        <p>Fresh designs, straight off the press &mdash; hover to see the artwork</p>
    </div>

    <button class="drops-nav prev" id="dropsPrev" aria-label="Previous drops">&#8249;</button>
    <div class="drops-viewport" id="dropsViewport">
        <div class="drops-track" id="dropsTrack">
            @foreach($drops as $d)
                <a class="drop-slide{{ $d['chibi'] ? ' has-chibi' : '' }}" href="{{ url('/apparel') }}"
                   aria-label="{{ $d['name'] }} — shop apparel">
                    <img class="drop-photo" src="{{ asset('ads/'.$d['slug'].'-photo.webp') }}"
                         alt="{{ $d['name'] }} by Imprint Customs" loading="lazy"
                         onerror="this.closest('.drop-slide').remove()">
                    @if($d['chibi'])
                        <img class="drop-chibi" src="{{ asset('ads/'.$d['slug'].'.webp') }}"
                             alt="" aria-hidden="true" loading="lazy"
                             onerror="this.remove(); this.closest?.('.drop-slide')?.classList.remove('has-chibi')">
                    @endif
                </a>
            @endforeach
        </div>
    </div>
    <button class="drops-nav next" id="dropsNext" aria-label="More drops">&#8250;</button>

    <div class="drops-dots" id="dropsDots"></div>
</section>

<!-- What We Offer -->
<section class="offer-section reveal">
    <div class="offer-container">
        <div class="offer-content">
            <div class="offer-badge">WHAT WE OFFER</div>
            <h2 class="offer-title">Custom Apparel & <br>Premium Printing Services</h2>
            <p class="offer-description">
                We design, print and sell our own brand of apparel. We also specialize in different transfer types to provide our customers with a wide variety of options.
            </p>
            <div class="services-list">
                <div class="service-item"><span>&#128085;</span> Full Sublimation</div>
                <div class="service-item"><span>&#127912;</span> Spot Sublimation</div>
                <div class="service-item"><span>&#129697;</span> Embroidery</div>
                <div class="service-item"><span>&#128424;</span> Screen Print</div>
                <div class="service-item"><span>&#128192;</span> DTF (Direct-to-Film)</div>
                <div class="service-item"><span>&#128663;</span> Decal Wrap</div>
                <div class="service-item"><span>&#9986;</span> Custom Tailoring</div>
            </div>
        </div>
        <div class="offer-media">
            <img src="{{ asset('RTC01447.jpg') }}" alt="Custom Apparel Printing Services" loading="lazy" onerror="this.src='https://placehold.co/600x500/eee/111?text=Custom+Printing';">
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter-section reveal">
    <div class="newsletter-container">
        <h2>Stay in the Loop</h2>
        <p>Get early access to drops, exclusive deals, and community updates.</p>
        <form class="newsletter-form" id="newsletterForm">
            <input type="email" name="email" placeholder="Enter your email" autocomplete="email" required>
            <input type="text" name="company" tabindex="-1" autocomplete="off" aria-hidden="true"
                   style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
            <button type="submit">Subscribe</button>
        </form>
        <p class="newsletter-note" id="newsletterNote" role="status" aria-live="polite"></p>
    </div>
</section>

<!-- Cart Toast -->
<div class="cart-toast" id="cartToast">
    <span class="toast-icon">&#10003;</span>
    <span class="toast-text">Added to cart</span>
    <a href="{{ url('/cart') }}" class="toast-action">View Cart</a>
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

<!-- Back to Top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">&uarr;</button>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="{{ asset('logoic.png') }}" alt="Imprint Customs" onerror="this.style.display='none'">
                <p>Motorcycle and lifestyle apparel company based in Antipolo, Philippines. Classic designs, quality print, top-of-line fabric &mdash; since 2013.</p>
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
            <p>&copy; {{ date('Y') }} Imprint Customs. All rights reserved.</p>
            <div class="footer-socials">
                <a href="https://www.facebook.com/imprintcustomsph" target="_blank" rel="noopener" title="Facebook" aria-label="Imprint Customs on Facebook"><svg class="ic-i"><use href="#ic-facebook"></use></svg></a>
                <a href="https://www.instagram.com/imprintcustomsph" target="_blank" rel="noopener" title="Instagram" aria-label="Imprint Customs on Instagram"><svg class="ic-i"><use href="#ic-instagram"></use></svg></a>
                <a href="https://www.youtube.com/@@imprintcustoms" target="_blank" rel="noopener" title="YouTube" aria-label="Imprint Customs on YouTube"><svg class="ic-i"><use href="#ic-youtube"></use></svg></a>
                <a href="https://www.tiktok.com/@@imprintcustoms" target="_blank" rel="noopener" title="TikTok" aria-label="Imprint Customs on TikTok"><svg class="ic-i"><use href="#ic-tiktok"></use></svg></a>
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
    add(item, qty){
        qty = Math.max(1, parseInt(qty)||1);
        const items = this.get();
        const ex = items.find(i=>String(i.id)===String(item.id));
        if (ex) ex.qty = (Number(ex.qty)||0) + qty;
        else items.push({ id:item.id, title:item.title, price:Number(item.price)||0, image:item.image||'', qty });
        this.save(items);
        showCartToast(item.title);
    },
    updateBadge(){ const b=document.getElementById('cartBadge'); if(!b)return; const c=this.count(); b.textContent=c; b.style.display=c>0?'flex':'none'; }
};

function showCartToast(title) {
    const toast = document.getElementById('cartToast');
    const text = toast.querySelector('.toast-text');
    text.textContent = (title ? '"' + title + '"' : 'Item') + ' added to cart';
    toast.classList.add('active');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => toast.classList.remove('active'), 3500);
}

document.addEventListener('DOMContentLoaded', ()=>window.ICCart.updateBadge());

/* ---------- SALE PRICING HELPERS ---------- */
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

document.addEventListener('click', function(e){
    const b = e.target.closest('.add-cart-btn');
    if (!b) return;
    e.preventDefault(); e.stopPropagation();
    window.ICCart.add({ id:b.dataset.id, title:b.dataset.title, price:b.dataset.price, image:b.dataset.image }, 1);
    const t = b.textContent; b.textContent = 'Added ✓'; b.classList.add('added');
    setTimeout(()=>{ b.textContent = t; b.classList.remove('added'); }, 1200);
});

/* ---------- QUICK VIEW (homepage) ---------- */
(function(){
    const qv = document.getElementById('icQuickView');
    if (!qv) return;
    const esc = s => !s ? '' : String(s).replace(/[&<>"]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));
    const peso = p => !p ? 'Price upon request'
        : new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(Number(p));
    const qvImg = document.getElementById('qvImage');
    const qvThumbs = document.getElementById('qvThumbs');
    const qvQty = document.getElementById('qvQty');
    const qvAdd = document.getElementById('qvAdd');
    const qvDetails = document.getElementById('qvDetails');
    let current = null;

    function open(d){
        current = d;
        document.getElementById('qvCat').textContent = d.category || 'Collection';
        document.getElementById('qvTitle').textContent = d.title || '';
        document.getElementById('qvPrice').textContent = peso(d.price);
        qvImg.src = d.image || 'https://placehold.co/600x600/eee/aaa?text=IC';
        qvImg.alt = d.title || '';
        qvDetails.href = '/product/' + d.id;

        const imgs = [d.image, d.hover].filter((v,i,a) => v && a.indexOf(v) === i);
        qvThumbs.innerHTML = imgs.length > 1 ? imgs.map((src,i) =>
            `<button type="button" class="qv-thumb${i===0?' active':''}" data-src="${esc(src)}"><img src="${esc(src)}" alt=""></button>`
        ).join('') : '';

        const stockEl = document.getElementById('qvStock');
        const stock = d.stock;
        if (stock === '' || stock === null || stock === undefined || isNaN(Number(stock))) {
            stockEl.textContent = ''; stockEl.className = 'qv-stock'; qvAdd.disabled = false;
        } else if (Number(stock) <= 0) {
            stockEl.textContent = 'Out of stock'; stockEl.className = 'qv-stock out'; qvAdd.disabled = true;
        } else if (Number(stock) <= 5) {
            stockEl.textContent = `Only ${Number(stock)} left in stock`; stockEl.className = 'qv-stock low'; qvAdd.disabled = false;
        } else {
            stockEl.textContent = 'In stock'; stockEl.className = 'qv-stock in'; qvAdd.disabled = false;
        }

        const descEl = document.getElementById('qvDesc');
        descEl.textContent = d.desc || '';
        descEl.style.display = d.desc ? 'block' : 'none';

        qvQty.value = 1;
        qvAdd.textContent = qvAdd.disabled ? 'Out of Stock' : 'Add to Cart';
        qvAdd.classList.remove('added');
        qv.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function shut(){ qv.classList.remove('active'); document.body.style.overflow=''; }

    document.addEventListener('click', function(e){
        const btn = e.target.closest('.qv-btn');
        if (!btn) return;
        e.preventDefault(); e.stopPropagation();
        open({
            id: btn.dataset.id, title: btn.dataset.title, price: btn.dataset.price,
            image: btn.dataset.image, hover: btn.dataset.hover, category: btn.dataset.category,
            desc: btn.dataset.desc, stock: btn.dataset.stock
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
        if (!current || qvAdd.disabled) return;
        const qty = Math.max(1, parseInt(qvQty.value)||1);
        window.ICCart.add({id:current.id, title:current.title, price:current.price, image:current.image}, qty);
        qvAdd.textContent = 'Added ✓'; qvAdd.classList.add('added');
        setTimeout(shut, 700);
    });
    document.getElementById('qvClose').addEventListener('click', shut);
    qv.addEventListener('click', e => { if (e.target === qv) shut(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && qv.classList.contains('active')) shut(); });
})();

let allProducts = [];

/* ---------- FETCH FEATURED PRODUCTS ---------- */
async function fetchFeaturedProducts() {
    const container = document.getElementById('featuredProductsContainer');
    try {
        const response = await fetch('/api/featured-products');
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const products = await response.json();
        if (!products || products.length === 0) {
            container.innerHTML = '<div class="empty-message">No featured products available at the moment. Check back soon!</div>';
            return;
        }
        renderProductCards(products.slice(0, 5), container);
    } catch (error) {
        container.innerHTML = '<div class="empty-message">Unable to load products. Please refresh the page.</div>';
    }
}

function renderProductCards(products, container) {
    let html = '<div class="products-grid">';
    products.forEach(product => {
        let defaultImg = product.default_image || 'https://placehold.co/600x600/eee/aaa?text=No+Image';
        let hoverImg = product.hover_image || product.default_image || defaultImg;
        if (defaultImg && !defaultImg.startsWith('http') && !defaultImg.startsWith('/')) defaultImg = '/' + defaultImg;
        if (hoverImg && !hoverImg.startsWith('http') && !hoverImg.startsWith('/')) hoverImg = '/' + hoverImg;
        const altText = product.alt_text || product.title;
        const peso = v => new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(Number(v));
        const priceBlock = product.price ? window.ICSale.priceHtml(product, peso) : '<div class="product-price">Price upon request</div>';
        const effPrice = window.ICSale.effective(product);
        const categoryDisplay = product.category_name || product.category || 'Collection';
        html += `
            <a href="/product/${product.id}" class="product-card">
                <div class="product-image-wrapper">
                    ${window.ICSale.badgeHtml(product)}
                    <img class="product-image default-img" src="${defaultImg}" alt="${escapeHtml(altText)}" loading="lazy">
                    <img class="product-image hover-img" src="${hoverImg}" alt="${escapeHtml(altText)} - hover" loading="lazy">
                    <button type="button" class="qv-btn" data-id="${product.id}" data-title="${escapeHtml(product.title)}" data-price="${effPrice||''}" data-image="${defaultImg}" data-hover="${hoverImg}" data-category="${escapeHtml(categoryDisplay)}" data-desc="${escapeHtml(product.description||'')}" data-stock="${product.stock_quantity??''}">Quick View</button>
                </div>
                <div class="product-info">
                    <div class="product-title">${escapeHtml(product.title)}</div>
                    ${priceBlock}
                    <div class="product-category">${escapeHtml(categoryDisplay)}</div>
                    ${product.price ? `<button type="button" class="add-cart-btn" data-id="${product.id}" data-title="${escapeHtml(product.title)}" data-price="${effPrice}" data-image="${defaultImg}">Add to Cart</button>` : ''}
                </div>
            </a>`;
    });
    html += '</div>';
    container.innerHTML = html;
}

/* ---------- FETCH COLLABORATIONS ---------- */
async function fetchCollaborations() {
    const container = document.getElementById('collaborationsContainer');
    try {
        const response = await fetch('/api/collaborations');
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const collaborations = await response.json();
        if (!collaborations || collaborations.length === 0) {
            container.innerHTML = '<div class="empty-message">New collaborations coming soon. Stay tuned!</div>';
            return;
        }
        renderCollaborationCards(collaborations, container);
    } catch (error) {
        container.innerHTML = '<div class="empty-message">Unable to load collaborations. Please refresh the page.</div>';
    }
}

function renderCollaborationCards(collaborations, container) {
    let html = '<div class="collab-grid">';
    collaborations.forEach(collab => {
        const imageUrl = collab.image_url || 'https://placehold.co/600x600/1a1a1a/fff?text=Collaboration';
        const altText = collab.alt_text || collab.title;
        let priceFormatted = collab.price
            ? new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(collab.price)
            : 'Price upon request';
        html += `
            <a href="/collaboration/${collab.id}" class="collab-card">
                <div class="collab-image-wrapper">
                    <img class="collab-image" src="${imageUrl}" alt="${escapeHtml(altText)}" loading="lazy">
                </div>
                <div class="collab-info">
                    <div class="collab-brand">${escapeHtml(collab.brand || 'Exclusive Collab')}</div>
                    <div class="collab-title">${escapeHtml(collab.title)}</div>
                    <div class="collab-description">${escapeHtml(collab.description || 'Limited edition collaboration piece')}</div>
                    <div class="collab-price">${priceFormatted}</div>
                    ${collab.is_limited ? '<div class="collab-badge">Limited Edition</div>' : ''}
                </div>
            </a>`;
    });
    html += '</div>';
    container.innerHTML = html;
}

/* ---------- SEARCH ---------- */
async function fetchAllProductsForSearch() {
    try {
        const response = await fetch('/api/products');
        if (!response.ok) throw new Error('HTTP ' + response.status);
        allProducts = (await response.json()) || [];
    } catch (error) { allProducts = []; }
}

function performSearch(query) {
    const resultsEl = document.getElementById('searchResults');
    if (!query.trim()) { resultsEl.innerHTML = '<div class="no-results">Start typing to search products...</div>'; return; }
    const searchTerm = query.toLowerCase().trim();
    const filtered = allProducts.filter(p =>
        (p.title||'').toLowerCase().includes(searchTerm) ||
        (p.category_name||p.category||'').toLowerCase().includes(searchTerm) ||
        (p.description||'').toLowerCase().includes(searchTerm)
    );
    if (!filtered.length) {
        resultsEl.innerHTML = `<div class="no-results">No products found for "${escapeHtml(query)}"<br><small>Try searching for "hoodie", "shirt", or "accessories"</small></div>`;
        return;
    }
    let html = '';
    filtered.slice(0, 10).forEach(p => {
        let img = p.default_image || p.image || 'https://placehold.co/60x60/eee/aaa?text=IC';
        if (img && !img.startsWith('http') && !img.startsWith('/')) img = '/' + img;
        let price = p.price ? new Intl.NumberFormat('en-PH',{style:'currency',currency:'PHP',minimumFractionDigits:0,maximumFractionDigits:0}).format(p.price) : 'Price upon request';
        html += `<a href="/product/${p.id}" class="search-result-item">
            <img class="search-result-image" src="${img}" alt="${escapeHtml(p.title)}" onerror="this.src='https://placehold.co/60x60/eee/aaa?text=IC'">
            <div class="search-result-info"><h4>${escapeHtml(p.title)}</h4><p>${escapeHtml(p.category_name||p.category||'Collection')}</p></div>
            <div class="search-result-price">${price}</div></a>`;
    });
    if (filtered.length > 10) html += `<div class="no-results" style="padding:15px;">+ ${filtered.length - 10} more results</div>`;
    resultsEl.innerHTML = html;
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>"']/g, function(m) {
        switch(m) { case '&': return '&amp;'; case '<': return '&lt;'; case '>': return '&gt;'; case '"': return '&quot;'; case "'": return '&#39;'; }
    });
}

/* ---------- INIT ---------- */
document.addEventListener("DOMContentLoaded", () => {
    fetchFeaturedProducts();
    fetchCollaborations();
    fetchAllProductsForSearch();

    // Announcement bar
    const announcementBar = document.getElementById('announcementBar');
    const closeAnnouncement = document.getElementById('closeAnnouncement');
    if (closeAnnouncement) {
        closeAnnouncement.addEventListener('click', () => {
            announcementBar.style.transform = 'translateY(-100%)';
            announcementBar.style.opacity = '0';
            setTimeout(() => announcementBar.style.display = 'none', 300);
        });
    }

    // Search Modal
    const searchIcon = document.getElementById('searchIcon');
    const searchModal = document.getElementById('searchModal');
    const closeSearchBtn = document.getElementById('closeSearchBtn');
    const searchInput = document.getElementById('searchInput');
    let searchDebounce;

    function openSearch() { searchModal.classList.add('active'); document.body.style.overflow='hidden'; searchInput.focus(); if(!allProducts.length) fetchAllProductsForSearch(); }
    function closeSearch() { searchModal.classList.remove('active'); document.body.style.overflow=''; searchInput.value=''; document.getElementById('searchResults').innerHTML=''; }

    searchIcon.addEventListener('click', e => { e.stopPropagation(); openSearch(); });
    closeSearchBtn.addEventListener('click', closeSearch);
    searchModal.addEventListener('click', e => { if(e.target===searchModal) closeSearch(); });
    searchInput.addEventListener('input', e => { clearTimeout(searchDebounce); searchDebounce = setTimeout(() => performSearch(e.target.value), 250); });

    // Drawer
    const burger = document.getElementById("burger");
    const drawer = document.getElementById("drawer");
    const overlay = document.getElementById("overlay");
    const closeDrawerBtn = document.getElementById("closeDrawerBtn");

    function closeDrawer() {
        drawer.classList.remove("active");
        overlay.classList.remove("active");
        document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
        document.getElementById("mainMenuView").classList.add("active");
        document.body.style.overflow = "";
    }
    function openDrawer() {
        drawer.classList.add("active");
        overlay.classList.add("active");
        document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
        document.getElementById("mainMenuView").classList.add("active");
        document.body.style.overflow = "hidden";
    }

    burger.addEventListener('click', e => { e.stopPropagation(); openDrawer(); });
    closeDrawerBtn.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    drawer.addEventListener('click', e => e.stopPropagation());

    document.querySelectorAll('#mainDrawerNav a').forEach(link => {
        link.addEventListener('click', e => {
            const href = link.getAttribute('href');
            if (href && href !== '#') return;
            e.preventDefault();
            const sub = link.getAttribute('data-submenu');
            if (sub) {
                document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
                const el = document.getElementById(sub);
                if (el) el.classList.add('active');
            }
        });
    });

    document.querySelectorAll('.back-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('.drawer-view').forEach(v => v.classList.remove('active'));
            document.getElementById("mainMenuView").classList.add("active");
        });
    });

    document.querySelectorAll('.close-sub-x').forEach(x => x.addEventListener('click', closeDrawer));
    document.querySelectorAll('.submenu-items a').forEach(link => link.addEventListener('click', closeDrawer));

    // Keyboard
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { if (searchModal.classList.contains('active')) closeSearch(); if (drawer.classList.contains('active')) closeDrawer(); }
    });

    // Desktop dropdowns
    const dropdowns = document.querySelectorAll('.dropdown');
    let hoverTimeout;
    dropdowns.forEach(drop => {
        const trigger = drop.querySelector('a');
        if (!trigger) return;
        trigger.addEventListener('mouseenter', () => { clearTimeout(hoverTimeout); dropdowns.forEach(d => d !== drop && d.classList.remove('active')); drop.classList.add('active'); });
        drop.addEventListener('mouseleave', () => { hoverTimeout = setTimeout(() => { if (!drop.matches(':hover')) drop.classList.remove('active'); }, 150); });
        const menu = drop.querySelector('.dropdown-menu');
        if (menu) {
            menu.addEventListener('mouseenter', () => { clearTimeout(hoverTimeout); drop.classList.add('active'); });
            menu.addEventListener('mouseleave', () => { hoverTimeout = setTimeout(() => drop.classList.remove('active'), 150); });
        }
    });
    document.addEventListener('click', e => { if (!e.target.closest('.dropdown')) dropdowns.forEach(d => d.classList.remove('active')); });

    // Scroll Reveal
    const reveals = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); revealObserver.unobserve(entry.target); } });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    reveals.forEach(el => revealObserver.observe(el));

    // Back to top
    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
        backToTop.classList.toggle('visible', window.scrollY > 600);
    }, { passive: true });
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // Newsletter form
    document.getElementById('newsletterForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const input = this.querySelector('input[name="email"]');
        const btn = this.querySelector('button');
        const note = document.getElementById('newsletterNote');
        if (!input.value) return;

        btn.disabled = true;
        const original = btn.textContent;
        btn.textContent = 'Subscribing…';
        note.textContent = '';
        note.className = 'newsletter-note';

        try {
            const res = await fetch('{{ route('subscribe') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ email: input.value, company: this.querySelector('input[name="company"]').value })
            });
            const d = await res.json().catch(() => ({}));

            if (res.ok && d.ok) {
                btn.textContent = 'Subscribed ✓';
                btn.style.background = '#166534';
                note.textContent = d.message || 'Thanks for subscribing!';
                note.classList.add('ok');
                input.value = '';
                setTimeout(() => { btn.textContent = original; btn.style.background = ''; btn.disabled = false; }, 3000);
            } else if (res.status === 429) {
                note.textContent = 'Too many attempts — please wait a minute.';
                note.classList.add('err');
                btn.textContent = original; btn.disabled = false;
            } else {
                note.textContent = (d.errors && d.errors.email) ? d.errors.email[0] : 'Please enter a valid email.';
                note.classList.add('err');
                btn.textContent = original; btn.disabled = false;
            }
        } catch (err) {
            note.textContent = 'Network error — please try again.';
            note.classList.add('err');
            btn.textContent = original; btn.disabled = false;
        }
    });
});
</script>

<!-- Structured Data for SEO -->
<script type="application/ld+json">
@verbatim
{
    "@context": "https://schema.org",
    "@type": "ClothingStore",
    "name": "Imprint Customs",
    "description": "Premium motorcycle & lifestyle apparel, custom merch, and exclusive collaborations since 2013.",
    "url": "https://imprintcustoms.ph",
    "logo": "https://imprintcustoms.ph/logoic.png",
    "telephone": "+639171336688",
    "email": "imprint.customs@gmail.com",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "322-B Marcos Highway, Brgy. Mayamot",
        "addressLocality": "Antipolo City",
        "addressCountry": "PH"
    },
    "foundingDate": "2013",
    "sameAs": [
        "https://www.facebook.com/imprintcustomsph",
        "https://www.instagram.com/imprintcustomsph",
        "https://www.youtube.com/@imprintcustoms",
        "https://www.tiktok.com/@imprintcustoms"
    ]
}
@endverbatim
</script>
<script>
/* ---------- DROPS CAROUSEL ---------- */
(function(){
    const track = document.getElementById('dropsTrack');
    const viewport = document.getElementById('dropsViewport');
    const prev = document.getElementById('dropsPrev');
    const next = document.getElementById('dropsNext');
    const dotsWrap = document.getElementById('dropsDots');
    if (!track || !viewport) return;

    const slides = () => Array.from(track.querySelectorAll('.drop-slide'));
    let page = 0;

    // How many slides fit per view, derived from real widths so it always
    // matches whatever the CSS breakpoints decided.
    function perView(){
        const s = slides()[0];
        if (!s) return 1;
        const slideW = s.getBoundingClientRect().width;
        const gap = parseFloat(getComputedStyle(track).gap) || 0;
        return Math.max(1, Math.round(viewport.getBoundingClientRect().width / (slideW + gap)));
    }
    function pageCount(){ return Math.max(1, Math.ceil(slides().length / perView())); }

    function go(p, animate = true){
        const pages = pageCount();
        page = (p + pages) % pages; // wrap both directions
        const s = slides()[0];
        if (!s) return;
        const gap = parseFloat(getComputedStyle(track).gap) || 0;
        const step = (s.getBoundingClientRect().width + gap) * perView();
        track.style.transition = animate ? '' : 'none';
        track.style.transform = `translateX(-${page * step}px)`;
        if (!animate) requestAnimationFrame(() => track.style.transition = '');
        paintDots();
    }

    function paintDots(){
        const pages = pageCount();
        if (dotsWrap.children.length !== pages) {
            dotsWrap.innerHTML = '';
            for (let i = 0; i < pages; i++) {
                const b = document.createElement('button');
                b.className = 'drops-dot';
                b.type = 'button';
                b.setAttribute('aria-label', `Go to slide group ${i + 1}`);
                b.addEventListener('click', () => { go(i); restart(); });
                dotsWrap.appendChild(b);
            }
        }
        Array.from(dotsWrap.children).forEach((d, i) => d.classList.toggle('active', i === page));
    }

    prev.addEventListener('click', () => { go(page - 1); restart(); });
    next.addEventListener('click', () => { go(page + 1); restart(); });

    // Auto-advance, but never fight the user: pause on hover/focus/offscreen.
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let timer = null;
    function start(){ if (!calm && !timer) timer = setInterval(() => go(page + 1), 4500); }
    function stop(){ clearInterval(timer); timer = null; }
    function restart(){ stop(); start(); }

    ['mouseenter','focusin','touchstart'].forEach(e => viewport.addEventListener(e, stop, {passive:true}));
    ['mouseleave','focusout'].forEach(e => viewport.addEventListener(e, start));
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());

    let rt;
    window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(() => go(0, false), 150); }, {passive:true});

    paintDots();
    start();
})();
</script>
@include('partials.cursor')
</body>
</html>
