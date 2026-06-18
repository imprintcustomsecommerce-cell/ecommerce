{{-- resources/views/home.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Imprint Customs - Premium Apparel & Custom Merch</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    background: #fff;
    color: #111;
    overflow-x: hidden;
}

/* ================= HEADER ================= */
.header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #000;
    border-bottom: 1px solid #1a1a1a;
}

.header-inner {
    max-width: 1400px;
    margin: 0 auto;
    padding: 16px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

/* ================= LOGO ================= */
.logo {
    flex-shrink: 0;
}
.logo img {
    height: 48px;
    width: auto;
    display: block;
}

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

.nav a:hover {
    opacity: 0.85;
}

.nav a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 0%;
    height: 1.5px;
    background: #fff;
    transition: 0.2s ease;
}

.nav a:hover::after {
    width: 100%;
}

/* DROPDOWN (DESKTOP) - SLEEK ANCHORED MENU */
.dropdown {
    position: relative;
}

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
    transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.2, 0.9, 0.4, 1.05), visibility 0.22s;
    z-index: 1200;
    pointer-events: none;
}

/* invisible bridge so the menu doesn't close when crossing the gap */
.dropdown-menu::before {
    content: "";
    position: absolute;
    bottom: 100%;
    left: 0;
    right: 0;
    height: 16px;
}

/* connecting caret */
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

/* reuse the inherited ::after as a reveal chevron instead of an underline */
.dropdown-menu a::after {
    content: "›";
    position: static;
    width: auto;
    height: auto;
    background: none;
    font-size: 18px;
    font-weight: 400;
    color: #a57c4c;
    opacity: 0;
    transform: translateX(-6px);
    transition: opacity 0.18s ease, transform 0.18s ease;
}

.dropdown-menu a:hover::after {
    opacity: 1;
    transform: translateX(0);
}

/* Icons */
.icons {
    display: flex;
    gap: 20px;
    font-size: 18px;
    color: #fff;
    cursor: pointer;
    flex-shrink: 0;
}
.icons {
    align-items: center;
}
.icons span, .icons a {
    transition: opacity 0.2s;
    cursor: pointer;
}
.icons span:hover, .icons a:hover {
    opacity: 0.7;
}
.cart-badge {
    position: absolute;
    top: -8px;
    right: -10px;
    min-width: 17px;
    height: 17px;
    padding: 0 4px;
    background: #a57c4c;
    color: #fff;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}
.add-cart-btn {
    margin-top: 12px;
    width: 100%;
    padding: 9px;
    background: #0a0a0a;
    color: #fff;
    border: none;
    border-radius: 30px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.2s;
}
.add-cart-btn:hover { background: #a57c4c; }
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

/* ================= DRAWER (DARK THEME) ================= */
.drawer {
    position: fixed;
    top: 0;
    right: -100%;
    width: min(85%, 360px);
    height: 100vh;
    background: #0a0a0a;
    color: #fff;
    z-index: 2100;
    transition: right 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    box-shadow: -8px 0 30px rgba(0,0,0,0.6);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}

.drawer.active {
    right: 0;
}

.drawer-stack {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.drawer-view {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #0a0a0a;
    padding: 28px 22px;
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    opacity: 0;
    transition: transform 0.28s ease, opacity 0.25s ease;
    overflow-y: auto;
    visibility: hidden;
}

.drawer-view.active {
    transform: translateX(0);
    opacity: 1;
    visibility: visible;
}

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

.drawer-header .back-btn:hover {
    opacity: 1;
}

.close-drawer-x {
    font-size: 26px;
    cursor: pointer;
    line-height: 1;
    opacity: 0.8;
    transition: opacity 0.2s;
}

.close-drawer-x:hover {
    opacity: 1;
}

.drawer-nav {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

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

.drawer-nav a:active {
    padding-left: 6px;
    background: rgba(255,255,255,0.05);
}

.sub-link {
    font-size: 20px;
    font-weight: 300;
    opacity: 0.7;
}

/* submenu styling inside drawer */
.submenu-items {
    display: flex;
    flex-direction: column;
    gap: 2px;
    margin-top: 12px;
}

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

.submenu-items a:hover {
    background: rgba(255,255,255,0.05);
}

.submenu-items a::before {
    content: "—";
    opacity: 0.5;
    margin-right: 12px;
    font-weight: 300;
}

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

.overlay.active {
    opacity: 1;
    visibility: visible;
}

/* ================= SEARCH MODAL ================= */
.search-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 3000;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

.search-modal.active {
    opacity: 1;
    visibility: visible;
}

.search-container {
    width: 100%;
    max-width: 800px;
    margin: 100px 20px;
    background: #fff;
    border-radius: 32px;
    overflow: hidden;
    transform: translateY(-30px);
    transition: transform 0.3s ease;
}

.search-modal.active .search-container {
    transform: translateY(0);
}

.search-header {
    padding: 24px 30px;
    background: #f8f8f8;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.search-header h3 {
    font-size: 20px;
    font-weight: 600;
    color: #111;
}

.close-search {
    font-size: 28px;
    cursor: pointer;
    color: #666;
    transition: color 0.2s;
    line-height: 1;
}

.close-search:hover {
    color: #000;
}

.search-input-wrapper {
    padding: 30px;
    border-bottom: 1px solid #e0e0e0;
}

.search-input-wrapper input {
    width: 100%;
    padding: 16px 20px;
    font-size: 18px;
    border: 2px solid #e0e0e0;
    border-radius: 60px;
    outline: none;
    transition: border-color 0.2s;
}

.search-input-wrapper input:focus {
    border-color: #a57c4c;
}

.search-results {
    max-height: 500px;
    overflow-y: auto;
    padding: 20px 30px;
}

.search-result-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none;
    color: #111;
    transition: background 0.2s;
    cursor: pointer;
}

.search-result-item:hover {
    background: #f8f8f8;
}

.search-result-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 12px;
}

.search-result-info h4 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 6px;
}

.search-result-info p {
    font-size: 14px;
    color: #666;
}

.search-result-price {
    margin-left: auto;
    font-weight: 600;
    color: #a57c4c;
}

.no-results {
    text-align: center;
    padding: 40px;
    color: #999;
}

/* ================= NEW HERO SECTION: TWO COLUMN LAYOUT ================= */
.hero-split {
    width: 100%;
    background: #fefaf5;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    position: relative;
    overflow: hidden;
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
}

/* Left Column - Content (Shop Now CTA) */
.hero-content {
    flex: 1;
    padding: 60px 40px 60px 60px;
    background: transparent;
    text-align: left;
}

.hero-badge {
    font-size: 13px;
    letter-spacing: 2px;
    text-transform: uppercase;
    font-weight: 500;
    color: #a57c4c;
    margin-bottom: 20px;
    display: inline-block;
    background: rgba(165, 124, 76, 0.1);
    padding: 6px 12px;
    border-radius: 40px;
}

.hero-title {
    font-size: clamp(2.6rem, 6vw, 4.6rem);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: #0a0a0a;
    margin-bottom: 24px;
}

.hero-title span {
    color: #a57c4c;
    font-weight: 800;
    display: inline-block;
}

.hero-description {
    font-size: 1.1rem;
    line-height: 1.5;
    color: #2c2c2c;
    margin-bottom: 36px;
    max-width: 90%;
    opacity: 0.85;
}

.cta-group {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    align-items: center;
}

.btn-primary {
    display: inline-block;
    background: #000000;
    color: #ffffff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    padding: 16px 36px;
    border-radius: 48px;
    transition: all 0.3s ease;
    border: 1px solid #000000;
    cursor: pointer;
    text-align: center;
}

.btn-primary:hover {
    background: #ffffff;
    color: #000000;
    transform: translateY(-3px);
    box-shadow: 0 15px 25px -10px rgba(0,0,0,0.2);
    border-color: #000;
}

.btn-outline {
    display: inline-block;
    background: transparent;
    color: #1f1f1f;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    letter-spacing: 0.03em;
    padding: 15px 32px;
    border-radius: 48px;
    border: 1px solid #b0b0b0;
    transition: all 0.2s ease;
}

.btn-outline:hover {
    border-color: #000;
    background: #f5f5f5;
    transform: translateY(-2px);
}

/* Right Column - Image Area */
.hero-media {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 40px 40px 20px;
    background: transparent;
}

.hero-media img {
    width: 100%;
    max-width: 100%;
    height: auto;
    object-fit: contain;
    display: block;
    border-radius: 32px;
    filter: drop-shadow(0 25px 20px rgba(0,0,0,0.08));
    transition: transform 0.4s ease;
}

.hero-media img:hover {
    transform: scale(1.01);
}

/* Trust section */
.trust-badge {
    display: flex;
    gap: 28px;
    margin-top: 38px;
    flex-wrap: wrap;
}

.trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    color: #3a3a3a;
    letter-spacing: 0.3px;
}

.trust-item span:first-child {
    font-size: 20px;
}

/* ================= FEATURED PRODUCTS SECTION (DATABASE DRIVEN) ================= */
.featured-products-section {
    max-width: 1440px;
    margin: 70px auto 40px;
    padding: 0 40px;
}

.section-header {
    text-align: center;
    margin-bottom: 48px;
}

.section-header h2 {
    font-size: 2.2rem;
    font-weight: 600;
    letter-spacing: -0.3px;
    color: #111;
    margin-bottom: 12px;
}

.section-header p {
    color: #555;
    font-size: 1rem;
    letter-spacing: 0.3px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 30px;
    margin-bottom: 40px;
}

/* Product Card with Hover Image Swap */
.product-card {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.3s ease;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.02);
    text-decoration: none;
    display: block;
    color: inherit;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px rgba(0,0,0,0.1);
}

.product-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: #f8f8f8;
    border-radius: 20px;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: opacity 0.25s ease-in-out;
    position: absolute;
    top: 0;
    left: 0;
}

.default-img {
    opacity: 1;
    z-index: 1;
}

.hover-img {
    opacity: 0;
    z-index: 2;
}

.product-card:hover .default-img {
    opacity: 0;
}

.product-card:hover .hover-img {
    opacity: 1;
}

.product-info {
    padding: 20px 16px 24px;
    text-align: center;
}

.product-title {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 8px;
    color: #111;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.product-price {
    font-size: 0.95rem;
    font-weight: 500;
    color: #a57c4c;
    letter-spacing: 0.5px;
}

.product-category {
    font-size: 0.7rem;
    text-transform: uppercase;
    color: #888;
    letter-spacing: 1px;
    margin-top: 6px;
}

/* ================= COLLABORATION SECTION (NO HOVER) ================= */
.collaboration-section {
    max-width: 1440px;
    margin: 70px auto;
    padding: 0 40px;
}

.collab-header {
    text-align: center;
    margin-bottom: 48px;
}

.collab-header h2 {
    font-size: 2.2rem;
    font-weight: 600;
    letter-spacing: -0.3px;
    color: #111;
    margin-bottom: 12px;
}

.collab-header p {
    color: #555;
    font-size: 1rem;
    letter-spacing: 0.3px;
}

.collab-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}

/* Collaboration Card - No Hover Effect */
.collab-card {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(0,0,0,0.02);
    text-decoration: none;
    display: block;
    color: inherit;
}

.collab-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px rgba(0,0,0,0.1);
}

.collab-image-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: #f8f8f8;
    border-radius: 20px;
}

.collab-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.collab-card:hover .collab-image {
    transform: scale(1.05);
}

.collab-info {
    padding: 24px 20px;
    text-align: center;
}

.collab-brand {
    font-size: 0.75rem;
    text-transform: uppercase;
    color: #a57c4c;
    letter-spacing: 2px;
    font-weight: 600;
    margin-bottom: 8px;
}

.collab-title {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 12px;
    color: #111;
}

.collab-description {
    font-size: 0.9rem;
    line-height: 1.5;
    color: #666;
    margin-bottom: 16px;
}

.collab-price {
    font-size: 1rem;
    font-weight: 600;
    color: #a57c4c;
    letter-spacing: 0.5px;
}

.collab-badge {
    display: inline-block;
    background: #000;
    color: #fff;
    font-size: 0.7rem;
    padding: 4px 12px;
    border-radius: 20px;
    margin-top: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.view-all-link {
    text-align: center;
    margin-top: 40px;
}

.view-all-btn {
    display: inline-block;
    background: transparent;
    border: 1.5px solid #111;
    padding: 12px 32px;
    font-weight: 600;
    text-decoration: none;
    color: #111;
    border-radius: 40px;
    transition: all 0.25s;
    font-size: 14px;
    letter-spacing: 1px;
}

.view-all-btn:hover {
    background: #111;
    color: #fff;
}

/* Loading & Empty States */
.loading-spinner {
    text-align: center;
    padding: 60px;
    font-size: 1.2rem;
    color: #888;
}

.empty-message {
    text-align: center;
    padding: 60px;
    color: #888;
    font-size: 1rem;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
    .products-grid {
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }
}

@media (max-width: 992px) {
    .products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    .collab-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .collab-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

@media (max-width: 900px) {
    .hero-container {
        flex-direction: column-reverse;
        gap: 20px;
        padding: 20px;
    }
    .hero-content {
        padding: 30px 20px 50px 20px;
        text-align: center;
    }
    .hero-description {
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
    }
    .cta-group {
        justify-content: center;
    }
    .hero-media {
        padding: 20px 20px 0 20px;
    }
    .trust-badge {
        justify-content: center;
    }
    .featured-products-section,
    .collaboration-section {
        padding: 0 24px;
    }
}

@media (max-width: 900px) {
    .nav {
        display: none;
    }
    .burger {
        display: block;
    }
    .header-inner {
        padding: 12px 20px;
    }
    .logo img {
        height: 42px;
    }
    .icons {
        gap: 14px;
    }
}

@media (max-width: 480px) {
    .drawer {
        width: 85%;
    }
    .drawer-view {
        padding: 22px 18px;
    }
    .products-grid {
        grid-template-columns: 1fr;
    }
    .product-title {
        font-size: 0.95rem;
    }
    .search-container {
        margin: 60px 15px;
    }
}

.featured {
    width: 100%;
    margin: 40px 0;
    text-align: center;
}
.featured img {
    width: 100%;
    max-height: 900px;
    max-width: 100%;
    height: auto;
    display: block;
}
@media (min-width: 901px) {
    .featured img {
        width: 72%;
        margin: 0 auto;
    }
}
@media (max-width: 900px) {
    .featured img {
        width: 100%;
    }
}
body {
    overflow-x: hidden;
}

/* ================= WHAT WE OFFER SECTION ================= */
.offer-section {
    max-width: 1440px;
    margin: 70px auto;
    padding: 0 40px;
}

.offer-container {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 60px;
    background: #f8f8f8;
    border-radius: 48px;
    overflow: hidden;
    padding: 60px;
}

.offer-content {
    flex: 1;
}

.offer-badge {
    font-size: 12px;
    letter-spacing: 3px;
    text-transform: uppercase;
    font-weight: 600;
    color: #a57c4c;
    margin-bottom: 16px;
}

.offer-title {
    font-size: 2.5rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 24px;
    color: #111;
}

.offer-description {
    font-size: 1rem;
    line-height: 1.6;
    color: #444;
    margin-bottom: 28px;
}

.services-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px 24px;
    margin-top: 24px;
}

.service-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    color: #333;
    padding: 8px 0;
    border-bottom: 1px solid #e0e0e0;
}

.service-item span:first-child {
    font-size: 18px;
}

.offer-media {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

.offer-media img {
    width: 100%;
    max-width: 500px;
    height: auto;
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.offer-media img:hover {
    transform: scale(1.02);
}

/* Responsive */
@media (max-width: 992px) {
    .services-list {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 900px) {
    .offer-container {
        flex-direction: column;
        text-align: center;
        padding: 40px 30px;
    }
    .offer-content {
        text-align: center;
    }
    .services-list {
        text-align: left;
    }
}

@media (max-width: 480px) {
    .offer-title {
        font-size: 1.8rem;
    }
    .offer-section {
        padding: 0 24px;
    }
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
            <!-- Change this part in the desktop navigation -->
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
                    <a href="https://www.facebook.com/imprintcafeph" target="_blank">Imprint Café</a>
                </div>
            </div>
        </nav>
        <div class="burger" id="burger">☰</div>
        <div class="icons">
            <span id="searchIcon">🔍</span>
            <a href="{{ url('/login') }}" title="Account / Login" style="color:#fff;text-decoration:none">👤</a>
            <a href="{{ url('/cart') }}" class="cart-link" title="Cart" style="color:#fff;text-decoration:none;position:relative;display:inline-flex">🛒<span class="cart-badge" id="cartBadge" style="display:none">0</span></a>
        </div>
    </div>
</header>

<div class="overlay" id="overlay"></div>

<aside class="drawer" id="drawer">
    <div class="drawer-stack" id="drawerStack">
        <div class="drawer-view active" id="mainMenuView" data-view="main">
            <div class="drawer-header">
                <span>MENU</span>
                <span class="close-drawer-x" id="closeDrawerBtn">✕</span>
            </div>
          <!-- In the drawer, update the main navigation -->
<nav class="drawer-nav" id="mainDrawerNav">
    <a href="#" data-submenu="apparelSub">Apparel <span class="sub-link">›</span></a>
    <a href="#" data-submenu="accessoriesSub">Accessories <span class="sub-link">›</span></a>
    <a href="{{ url('/customized') }}">Customized Merch</a>
    <a href="#" data-submenu="collabSub">Collaboration <span class="sub-link">›</span></a>
    <a href="#" data-submenu="moreSub">More <span class="sub-link">›</span></a>
</nav>
        </div>
        <!-- Update the Apparel submenu with proper links -->
<div class="drawer-view" id="apparelSub" data-view="sub">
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
        <div class="drawer-view" id="accessoriesSub" data-view="sub">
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
        <div class="drawer-view" id="collabSub" data-view="sub">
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
        <div class="drawer-view" id="moreSub" data-view="sub">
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

<!-- ================= SEARCH MODAL ================= -->
<div class="search-modal" id="searchModal">
    <div class="search-container">
        <div class="search-header">
            <h3>Search Products</h3>
            <span class="close-search" id="closeSearchBtn">✕</span>
        </div>
        <div class="search-input-wrapper">
            <input type="text" id="searchInput" placeholder="Search for hoodies, shirts, accessories..." autocomplete="off">
        </div>
        <div id="searchResults" class="search-results">
            <!-- Results will appear here -->
        </div>
    </div>
</div>

<!-- Hero Section: two columns -->
<section class="hero-split">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">Limited Release • Since 2013</div>
            <h1 class="hero-title">
                Define Your <span>Edge</span><br>Custom Culture.
            </h1>
            <p class="hero-description">
                Premium apparel, streetwear essentials, and custom-made merchandise. 
                Elevate your style with bold designs, unmatched comfort, and craftsmanship that speaks.
            </p>
            <div class="cta-group">
                        <a href="{{ url('/apparel') }}" class="btn-primary">Shop Now →</a>
                <a href="{{ url('/accessories') }}" class="btn-outline">Explore Collections</a>
            </div>
            <div class="trust-badge">
                <div class="trust-item"><span>✨</span> <span>Premium Quality</span></div>
                <div class="trust-item"><span>⚡</span> <span>Fast Delivery</span></div>
                <div class="trust-item"><span>💎</span> <span>Custom Designs</span></div>
            </div>
        </div>
        <div class="hero-media">
            <img src="{{ asset('home.png') }}" alt="Imprint Customs Signature Collection" onerror="this.src='https://placehold.co/800x900/eee/222?text=IC+Collection';">
        </div>
    </div>
</section>

<!-- ================= FEATURED PRODUCTS SECTION ================= -->
<section class="featured-products-section" id="featuredProductsSection">
    <div class="section-header">
        <h2>Featured Drops</h2>
        <p>Handpicked just for you — limited edition releases and bestsellers</p>
    </div>
    
    <div id="featuredProductsContainer">
        <div class="loading-spinner">Loading featured products...</div>
    </div>
    
    <div class="view-all-link">
        <a href="{{ url('/apparel') }}" class="view-all-btn">View All Products →</a>
    </div>
</section>

<!-- ================= COLLABORATION SECTION (NO HOVER) ================= -->
<section class="collaboration-section" id="collaborationSection">
    <div class="collab-header">
        <h2>Exclusive Collaborations</h2>
        <p>Limited edition drops from iconic partnerships</p>
    </div>

    <div id="collaborationsContainer">
        <div class="loading-spinner">Loading collaborations...</div>
    </div>

    <div class="view-all-link">
        <a href="{{ url('/collaboration') }}" class="view-all-btn">View All Collaborations →</a>
    </div>
</section>

<!-- featured.png section -->
<section class="featured">
    <img src="{{ asset('featured.png') }}" alt="Featured Collection" onerror="this.src='https://placehold.co/1200x400/eee/111?text=Featured+Collection';">
</section>

<!-- ================= WHAT WE OFFER SECTION ================= -->
<section class="offer-section">
    <div class="offer-container">
        <div class="offer-content">
            <div class="offer-badge">WHAT WE OFFER</div>
            <h2 class="offer-title">Custom Apparel & <br>Premium Printing Services</h2>
            <p class="offer-description">
                We design, print and sell our own brand of apparel. We also specialize in different transfer types to provide our customers with a wide variety of options.
            </p>
            <div class="services-list">
                <div class="service-item"><span>👕</span> Full Sublimation</div>
                <div class="service-item"><span>🎨</span> Spot Sublimation</div>
                <div class="service-item"><span>🪡</span> Embroidery</div>
                <div class="service-item"><span>🖨️</span> Screen Print</div>
                <div class="service-item"><span>📀</span> DTF (Direct-to-Film)</div>
                <div class="service-item"><span>🚗</span> Decal Wrap</div>
                <div class="service-item"><span>✂️</span> Custom Tailoring</div>
            </div>
        </div>
        <div class="offer-media">
            <img src="{{ asset('RTC01447.jpg') }}" alt="Custom Apparel Printing Services" onerror="this.src='https://placehold.co/600x500/eee/111?text=Custom+Printing';">
        </div>
    </div>
</section>

<style>
/* ================= FOOTER ================= */
.footer {
    background: #0a0a0a;
    color: #fff;
    padding: 64px 40px 32px;
    margin-top: 80px;
}
.footer-inner {
    max-width: 1400px;
    margin: 0 auto;
}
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
.footer-brand img {
    height: 40px;
}
.footer-col h4 {
    font-size: 0.75rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    font-weight: 600;
    color: #a57c4c;
    margin-bottom: 20px;
}
.footer-col a {
    display: block;
    color: #bbb;
    text-decoration: none;
    font-size: 0.9rem;
    margin-bottom: 12px;
    transition: color 0.2s;
}
.footer-col a:hover { color: #fff; }
.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 28px;
    flex-wrap: wrap;
    gap: 12px;
}
.footer-bottom p {
    font-size: 0.8rem;
    color: #666;
}
.footer-socials {
    display: flex;
    gap: 16px;
}
.footer-socials a {
    color: #666;
    text-decoration: none;
    font-size: 18px;
    transition: color 0.2s;
}
.footer-socials a:hover { color: #fff; }
@media (max-width: 900px) {
    .footer-top {
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }
    .footer { padding: 48px 24px 28px; }
}
@media (max-width: 550px) {
    .footer-top { grid-template-columns: 1fr; }
    .footer-bottom { flex-direction: column; text-align: center; }
}
</style>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="{{ asset('logoic.png') }}" alt="Imprint Customs" style="height:300px;width:auto;" onerror="this.style.display='none'">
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
    },
    updateBadge(){ const b=document.getElementById('cartBadge'); if(!b)return; const c=this.count(); b.textContent=c; b.style.display=c>0?'flex':'none'; }
};
document.addEventListener('DOMContentLoaded', ()=>window.ICCart.updateBadge());
document.addEventListener('click', function(e){
    const b = e.target.closest('.add-cart-btn');
    if (!b) return;
    e.preventDefault(); e.stopPropagation();
    window.ICCart.add({ id:b.dataset.id, title:b.dataset.title, price:b.dataset.price, image:b.dataset.image }, 1);
    const t = b.textContent; b.textContent = 'Added ✓'; b.classList.add('added');
    setTimeout(()=>{ b.textContent = t; b.classList.remove('added'); }, 1200);
});

// Global products array for search
let allProducts = [];

// ========== FETCH FEATURED PRODUCTS FROM LARAVEL API ==========
async function fetchFeaturedProducts() {
    const container = document.getElementById('featuredProductsContainer');
    
    try {
        const response = await fetch('/api/featured-products');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const products = await response.json();
        
        if (!products || products.length === 0) {
            container.innerHTML = '<div class="empty-message">✨ No featured products available at the moment. Check back soon!</div>';
            return;
        }
        
        const limitedProducts = products.slice(0, 5);
        renderProductCards(limitedProducts, container);
        
    } catch (error) {
        console.error('Error fetching featured products:', error);
        container.innerHTML = '<div class="empty-message">⚠️ Unable to load products. Please refresh the page or try again later.</div>';
    }
}

// Render product cards with hover image swap functionality
function renderProductCards(products, container) {
    let html = '<div class="products-grid">';
    
    products.forEach(product => {
        let defaultImg = product.default_image || 'https://placehold.co/600x600/eee/aaa?text=No+Image';
        let hoverImg = product.hover_image || product.default_image || 'https://placehold.co/600x600/eee/aaa?text=No+Image';
        if (defaultImg && !defaultImg.startsWith('http') && !defaultImg.startsWith('/')) defaultImg = '/' + defaultImg;
        if (hoverImg && !hoverImg.startsWith('http') && !hoverImg.startsWith('/')) hoverImg = '/' + hoverImg;
        const altText = product.alt_text || product.title;
        
        let priceFormatted = '';
        if (product.price) {
            priceFormatted = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(product.price);
        } else {
            priceFormatted = 'Price upon request';
        }
        
        const categoryDisplay = product.category_name || product.category || 'Collection';
        
        html += `
            <a href="/product/${product.id}" class="product-card">
                <div class="product-image-wrapper">
                    <img class="product-image default-img" src="${defaultImg}" alt="${altText}" loading="lazy">
                    <img class="product-image hover-img" src="${hoverImg}" alt="${altText} - hover view" loading="lazy">
                </div>
                <div class="product-info">
                    <div class="product-title">${escapeHtml(product.title)}</div>
                    <div class="product-price">${priceFormatted}</div>
                    <div class="product-category">${escapeHtml(categoryDisplay)}</div>
                    ${product.price ? `<button type="button" class="add-cart-btn" data-id="${product.id}" data-title="${escapeHtml(product.title)}" data-price="${product.price}" data-image="${defaultImg}">Add to Cart</button>` : ''}
                </div>
            </a>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

// ========== FETCH COLLABORATIONS FROM LARAVEL API ==========
async function fetchCollaborations() {
    const container = document.getElementById('collaborationsContainer');
    
    try {
        const response = await fetch('/api/collaborations');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const collaborations = await response.json();
        
        if (!collaborations || collaborations.length === 0) {
            container.innerHTML = '<div class="empty-message">🤝 New collaborations coming soon. Stay tuned!</div>';
            return;
        }
        
        renderCollaborationCards(collaborations, container);
        
    } catch (error) {
        console.error('Error fetching collaborations:', error);
        container.innerHTML = '<div class="empty-message">⚠️ Unable to load collaborations. Please refresh the page or try again later.</div>';
    }
}

// Render collaboration cards (NO HOVER IMAGE SWAP - single image only)
function renderCollaborationCards(collaborations, container) {
    let html = '<div class="collab-grid">';
    
    collaborations.forEach(collab => {
        const imageUrl = collab.image_url || 'https://placehold.co/600x600/1a1a1a/fff?text=Collaboration';
        const altText = collab.alt_text || collab.title;
        
        let priceFormatted = '';
        if (collab.price) {
            priceFormatted = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(collab.price);
        } else {
            priceFormatted = 'Price upon request';
        }
        
        html += `
            <a href="/collaboration/${collab.id}" class="collab-card">
                <div class="collab-image-wrapper">
                    <img class="collab-image" src="${imageUrl}" alt="${altText}" loading="lazy">
                </div>
                <div class="collab-info">
                    <div class="collab-brand">${escapeHtml(collab.brand || 'Exclusive Collab')}</div>
                    <div class="collab-title">${escapeHtml(collab.title)}</div>
                    <div class="collab-description">${escapeHtml(collab.description || 'Limited edition collaboration piece')}</div>
                    <div class="collab-price">${priceFormatted}</div>
                    ${collab.is_limited ? '<div class="collab-badge">Limited Edition</div>' : ''}
                </div>
            </a>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

// ========== FETCH ALL PRODUCTS FOR SEARCH ==========
async function fetchAllProductsForSearch() {
    try {
        const response = await fetch('/api/products');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const products = await response.json();
        allProducts = products || [];
        
    } catch (error) {
        console.error('Error fetching products for search:', error);
        allProducts = [];
    }
}

// ========== SEARCH FUNCTIONALITY ==========
function performSearch(query) {
    if (!query.trim()) {
        document.getElementById('searchResults').innerHTML = '<div class="no-results">🔍 Start typing to search products...</div>';
        return;
    }
    
    const searchTerm = query.toLowerCase().trim();
    const filteredProducts = allProducts.filter(product => {
        return product.title.toLowerCase().includes(searchTerm) ||
               (product.category_name && product.category_name.toLowerCase().includes(searchTerm)) ||
               (product.category && product.category.toLowerCase().includes(searchTerm)) ||
               (product.description && product.description.toLowerCase().includes(searchTerm));
    });
    
    if (filteredProducts.length === 0) {
        document.getElementById('searchResults').innerHTML = `
            <div class="no-results">
                😞 No products found for "${escapeHtml(query)}"<br>
                <small>Try searching for "hoodie", "shirt", or "accessories"</small>
            </div>
        `;
        return;
    }
    
    let resultsHtml = '';
    filteredProducts.slice(0, 10).forEach(product => {
        // FIX: Handle image path correctly
        let imageUrl = product.default_image || product.image || 'https://placehold.co/60x60/eee/aaa?text=No+Image';
        
        // Add leading slash if it's a relative path from public folder
        if (imageUrl && !imageUrl.startsWith('http') && !imageUrl.startsWith('https') && !imageUrl.startsWith('/') && imageUrl !== 'https://placehold.co/60x60/eee/aaa?text=No+Image') {
            imageUrl = '/' + imageUrl;
        }
        
        let priceFormatted = '';
        if (product.price) {
            priceFormatted = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'PHP',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(product.price);
        } else {
            priceFormatted = 'Price upon request';
        }
        
        resultsHtml += `
            <a href="/product/${product.id}" class="search-result-item">
                <img class="search-result-image" src="${imageUrl}" alt="${escapeHtml(product.title)}" onerror="this.onerror=null; this.src='https://via.placeholder.com/60x60/eee/aaa?text=Image+Not+Found';">
                <div class="search-result-info">
                    <h4>${escapeHtml(product.title)}</h4>
                    <p>${escapeHtml(product.category_name || product.category || 'Collection')}</p>
                </div>
                <div class="search-result-price">${priceFormatted}</div>
            </a>
        `;
    });
    
    if (filteredProducts.length > 10) {
        resultsHtml += `<div class="no-results" style="text-align:center; padding:15px;">+ ${filteredProducts.length - 10} more results</div>`;
    }
    
    document.getElementById('searchResults').innerHTML = resultsHtml;
}

// ========== SEARCH MODAL CONTROLS ==========
let searchDebounceTimer;

function openSearchModal() {
    const modal = document.getElementById('searchModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    document.getElementById('searchInput').focus();
    // Preload products when search is opened
    if (allProducts.length === 0) {
        fetchAllProductsForSearch();
    }
}

function closeSearchModal() {
    const modal = document.getElementById('searchModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
    document.getElementById('searchInput').value = '';
    document.getElementById('searchResults').innerHTML = '<div class="no-results">🔍 Start typing to search products...</div>';
}

// Simple XSS protection
function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// ========== DRAWER & NAVIGATION LOGIC ==========
document.addEventListener("DOMContentLoaded", () => {
    // Load featured products and collaborations
    fetchFeaturedProducts();
    fetchCollaborations();
    fetchAllProductsForSearch(); // Load products for search
    
    // Search Modal Elements
    const searchIcon = document.getElementById('searchIcon');
    const searchModal = document.getElementById('searchModal');
    const closeSearchBtn = document.getElementById('closeSearchBtn');
    const searchInput = document.getElementById('searchInput');
    
    // Open search modal
    searchIcon.addEventListener('click', (e) => {
        e.stopPropagation();
        openSearchModal();
    });
    
    // Close search modal
    closeSearchBtn.addEventListener('click', closeSearchModal);
    searchModal.addEventListener('click', (e) => {
        if (e.target === searchModal) {
            closeSearchModal();
        }
    });
    
    // Search on input with debounce
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            performSearch(e.target.value);
        }, 300);
    });
    
    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && searchModal.classList.contains('active')) {
            closeSearchModal();
        }
    });
    
    const burger = document.getElementById("burger");
    const drawer = document.getElementById("drawer");
    const overlay = document.getElementById("overlay");
    const closeDrawerBtn = document.getElementById("closeDrawerBtn");

    function closeDrawer() {
        drawer.classList.remove("active");
        overlay.classList.remove("active");
        const allViews = document.querySelectorAll('.drawer-view');
        allViews.forEach(view => view.classList.remove('active'));
        const mainView = document.getElementById("mainMenuView");
        if (mainView) mainView.classList.add("active");
        document.body.style.overflow = "";
    }

    function openDrawer() {
        drawer.classList.add("active");
        overlay.classList.add("active");
        const allViews = document.querySelectorAll('.drawer-view');
        allViews.forEach(view => view.classList.remove('active'));
        const mainView = document.getElementById("mainMenuView");
        if (mainView) mainView.classList.add("active");
        document.body.style.overflow = "hidden";
    }

    function showSubMenu(submenuId) {
        const targetSub = document.getElementById(submenuId);
        if (!targetSub) return;
        const allViews = document.querySelectorAll('.drawer-view');
        allViews.forEach(view => view.classList.remove('active'));
        targetSub.classList.add('active');
    }

    function goBackToMain() {
        const allViews = document.querySelectorAll('.drawer-view');
        allViews.forEach(view => view.classList.remove('active'));
        const mainMenu = document.getElementById("mainMenuView");
        if (mainMenu) mainMenu.classList.add("active");
    }
const mainNavLinks = document.querySelectorAll('#mainDrawerNav a');
mainNavLinks.forEach(link => {
    link.addEventListener('click', (e) => {
        const href = link.getAttribute('href');
        
        // If it's a real link (starts with / or http), navigate there
        if (href && href !== '#' && !href.startsWith('javascript')) {
            // Let the browser handle the navigation
            return;
        }
        
        e.preventDefault();
        const submenuAttr = link.getAttribute('data-submenu');
        if (submenuAttr && submenuAttr !== 'none') {
            showSubMenu(submenuAttr);
        } else if (submenuAttr === 'none') {
            closeDrawer();
            // If there's a real href, navigate after closing drawer
            if (href && href !== '#') {
                window.location.href = href;
            }
        }
    });
});

    document.querySelectorAll('.back-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            goBackToMain();
        });
    });

    const allCloseSub = document.querySelectorAll('.close-sub-x');
    allCloseSub.forEach(closeSpan => {
        closeSpan.addEventListener('click', (e) => {
            e.stopPropagation();
            closeDrawer();
        });
    });

    if (closeDrawerBtn) closeDrawerBtn.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    burger.addEventListener('click', (e) => {
        e.stopPropagation();
        openDrawer();
    });
    drawer.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && drawer.classList.contains('active')) closeDrawer();
    });

   const submenuItemLinks = document.querySelectorAll('.submenu-items a');
submenuItemLinks.forEach(link => {
    link.addEventListener('click', () => {
        closeDrawer();
        // Navigation will happen naturally because it's a real link
    });
});

    // Desktop dropdown enhancement
    const dropdowns = document.querySelectorAll('.dropdown');
    let activeDropdown = null;
    let hoverTimeout;
    dropdowns.forEach(drop => {
        const trigger = drop.querySelector('a');
        if (!trigger) return;
        trigger.addEventListener('mouseenter', () => {
            clearTimeout(hoverTimeout);
            if (activeDropdown && activeDropdown !== drop) activeDropdown.classList.remove('active');
            drop.classList.add('active');
            activeDropdown = drop;
        });
        drop.addEventListener('mouseleave', () => {
            hoverTimeout = setTimeout(() => {
                if (!drop.matches(':hover') && !drop.querySelector('.dropdown-menu:hover')) {
                    drop.classList.remove('active');
                    if (activeDropdown === drop) activeDropdown = null;
                }
            }, 150);
        });
        const menu = drop.querySelector('.dropdown-menu');
        if (menu) {
            menu.addEventListener('mouseenter', () => {
                clearTimeout(hoverTimeout);
                drop.classList.add('active');
            });
            menu.addEventListener('mouseleave', () => {
                hoverTimeout = setTimeout(() => {
                    drop.classList.remove('active');
                    if (activeDropdown === drop) activeDropdown = null;
                }, 150);
            });
        }
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown')) {
            dropdowns.forEach(d => d.classList.remove('active'));
            activeDropdown = null;
        }
    });

    const dropdownLinks = document.querySelectorAll('.dropdown-menu a');
    dropdownLinks.forEach(link => {
        link.addEventListener('click', () => {
            dropdowns.forEach(d => d.classList.remove('active'));
            activeDropdown = null;
        });
    });

});
</script>
</body>
</html>