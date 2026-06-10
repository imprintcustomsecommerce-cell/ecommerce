<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sale — Imprint Customs</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;background:#fff;color:#111;overflow-x:hidden}
        .header{position:sticky;top:0;z-index:1000;background:#000;border-bottom:1px solid #1a1a1a}
        .header-inner{max-width:1400px;margin:0 auto;padding:16px 24px;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .logo{flex-shrink:0;text-decoration:none}
        .logo img{height:48px;width:auto;display:block}
        .nav{display:flex;align-items:center;gap:32px;font-size:13px;letter-spacing:.1em;text-transform:uppercase;font-weight:500}
        .nav a{color:#fff;text-decoration:none;padding:6px 0;transition:opacity .2s}
        .nav a:hover{opacity:.75}
        .nav-active{border-bottom:2px solid #e53e3e!important;color:#ff6b6b!important}
        .icons a{color:#fff;text-decoration:none;font-size:14px;font-weight:500}
        .burger{display:none;font-size:28px;color:#fff;cursor:pointer}

        .hero{background:linear-gradient(135deg,#1a0000,#4a0a00);padding:80px 24px;text-align:center;color:#fff;position:relative;overflow:hidden}
        .hero::before{content:'SALE';position:absolute;font-size:20rem;font-weight:900;color:rgba(255,255,255,.03);top:50%;left:50%;transform:translate(-50%,-50%);white-space:nowrap;pointer-events:none}
        .hero-badge{display:inline-block;background:#e53e3e;color:#fff;font-size:.75rem;padding:5px 16px;border-radius:20px;text-transform:uppercase;letter-spacing:2px;font-weight:700;margin-bottom:20px;animation:pulse 2s infinite}
        @keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.05)}}
        .hero h1{font-size:4rem;font-weight:900;margin-bottom:12px;letter-spacing:-.02em}
        .hero p{color:rgba(255,255,255,.7);font-size:1.1rem;margin-bottom:32px}
        .hero-btns{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}
        .btn-red{display:inline-block;background:#e53e3e;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:700;font-size:14px;transition:all .2s}
        .btn-red:hover{background:#c53030;transform:translateY(-2px)}
        .btn-ghost{display:inline-block;background:transparent;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:600;font-size:14px;border:1px solid rgba(255,255,255,.3);transition:all .2s}
        .btn-ghost:hover{border-color:#fff}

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
        .product-category{font-size:.7rem;text-transform:uppercase;color:#a57c4c;letter-spacing:1px;margin-bottom:8px}
        .product-price-wrap{display:flex;align-items:center;justify-content:center;gap:8px}
        .product-price{font-size:.95rem;font-weight:700;color:#e53e3e}
        .product-price-orig{font-size:.85rem;color:#aaa;text-decoration:line-through}
        .loading,.empty{text-align:center;padding:70px;font-size:1.1rem;color:#888;grid-column:1/-1}

        .footer{background:#0a0a0a;color:#fff;padding:64px 40px 32px;margin-top:80px}
        .footer-inner{max-width:1400px;margin:0 auto}
        .footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;padding-bottom:48px;border-bottom:1px solid rgba(255,255,255,.1)}
        .footer-brand p{color:#aaa;font-size:.9rem;line-height:1.7;margin-top:16px;max-width:300px}
        .footer-brand img{height:48px;width:auto}
        .footer-col h4{font-size:.75rem;letter-spacing:2px;text-transform:uppercase;font-weight:600;color:#a57c4c;margin-bottom:20px}
        .footer-col a,.footer-col span{display:block;color:#bbb;text-decoration:none;font-size:.9rem;margin-bottom:12px;transition:color .2s}
        .footer-col a:hover{color:#fff}
        .footer-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:28px;flex-wrap:wrap;gap:12px}
        .footer-bottom p{font-size:.8rem;color:#666}
        .footer-socials{display:flex;gap:16px}
        .footer-socials a{color:#666;text-decoration:none;font-size:18px;transition:color .2s}
        .footer-socials a:hover{color:#fff}

        @media(max-width:1100px){.products-grid{grid-template-columns:repeat(3,1fr)}}
        @media(max-width:900px){
            .nav{display:none}.burger{display:block}
            .products-grid{grid-template-columns:repeat(2,1fr);gap:20px}
            .products-section{padding:0 24px}
            .hero h1{font-size:2.8rem}
            .footer-top{grid-template-columns:1fr 1fr;gap:32px}
            .footer{padding:48px 24px 28px}
        }
        @media(max-width:550px){
            .products-grid{grid-template-columns:1fr}
            .footer-top{grid-template-columns:1fr}
            .footer-bottom{flex-direction:column;text-align:center}
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header-inner">
        <a class="logo" href="{{ url('/') }}">
            <img src="{{ asset('IMPRINT CUSTOMS LOGO\'S 2.png') }}" alt="Imprint Customs" onerror="this.onerror=null;this.src='https://placehold.co/200x60/111/fff?text=IMPRINT+CUSTOMS';">
        </a>
        <nav class="nav">
            <a href="{{ url('/apparel') }}">Apparel</a>
            <a href="{{ url('/accessories') }}">Accessories</a>
            <a href="{{ url('/customized') }}">Customized Merch</a>
            <a href="{{ url('/collaboration') }}">Collaboration</a>
            <a href="{{ url('/sale') }}" class="nav-active">Sale</a>
        </nav>
        <div class="burger">☰</div>
        <div class="icons">
            <a href="{{ url('/') }}">← Home</a>
        </div>
    </div>
</header>

<div class="hero">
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

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="{{ asset('logoic.png') }}" alt="Imprint Customs" onerror="this.style.display='none'">
                <p>Motorcycle and lifestyle apparel company based in Antipolo, Philippines. Classic designs, quality print, top-of-line fabric — since 2013.</p>
            </div>
            <div class="footer-col">
                <h4>Shop</h4>
                <a href="{{ url('/apparel') }}">Apparel</a>
                <a href="{{ url('/accessories') }}">Accessories</a>
                <a href="{{ url('/customized') }}">Customized Merch</a>
                <a href="{{ url('/collaboration') }}">Collaboration</a>
                <a href="{{ url('/sale') }}">Sale</a>
            </div>
            <div class="footer-col">
                <h4>Info</h4>
                <a href="{{ url('/faqs') }}">FAQs</a>
                <a href="{{ url('/sizechart') }}">Size Chart</a>
                <a href="{{ url('/locations') }}">Locations</a>
                <a href="{{ url('/about') }}">About Us</a>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a>
                <a href="tel:+639171336688">0917-133-6688</a>
                <a href="tel:+639178821288">0917-882-1288</a>
                <span style="color:#888;font-size:.85rem;margin-top:4px;">322-B Marcos Highway, Brgy. Mayamot, Antipolo City</span>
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
            if(img&&!img.startsWith('http'))img='/'+img;
            if(hov&&!hov.startsWith('http'))hov='/'+hov;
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
</body>
</html>
