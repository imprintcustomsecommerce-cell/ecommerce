<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — Imprint Customs</title>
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
        .icons a{color:#fff;text-decoration:none;font-size:14px;font-weight:500}
        .burger{display:none;font-size:28px;color:#fff;cursor:pointer}

        /* HERO */
        .hero{background:#0a0a0a;color:#fff;padding:90px 24px;text-align:center;position:relative;overflow:hidden}
        .hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(165,124,76,.15) 0%,transparent 70%)}
        .hero-badge{display:inline-block;background:rgba(165,124,76,.15);border:1px solid rgba(165,124,76,.4);color:#a57c4c;font-size:.7rem;padding:5px 14px;border-radius:20px;text-transform:uppercase;letter-spacing:2px;font-weight:600;margin-bottom:24px}
        .hero h1{font-size:3.2rem;font-weight:800;margin-bottom:16px;letter-spacing:-.02em}
        .hero p{color:rgba(255,255,255,.65);font-size:1.1rem;max-width:600px;margin:0 auto;line-height:1.7}

        /* STORY */
        .story-section{max-width:1100px;margin:80px auto;padding:0 40px;display:flex;align-items:center;gap:80px;flex-wrap:wrap}
        .story-content{flex:1;min-width:280px}
        .story-badge{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#a57c4c;font-weight:700;margin-bottom:12px}
        .story-content h2{font-size:2.2rem;font-weight:700;line-height:1.2;margin-bottom:20px;color:#111}
        .story-content p{font-size:1rem;line-height:1.8;color:#444;margin-bottom:16px}
        .story-media{flex:1;min-width:280px}
        .story-media img{width:100%;border-radius:28px;box-shadow:0 20px 60px rgba(0,0,0,.1)}
        .story-stats{display:flex;gap:40px;margin-top:32px;flex-wrap:wrap}
        .stat{text-align:left}
        .stat-number{font-size:2.4rem;font-weight:800;color:#a57c4c;line-height:1}
        .stat-label{font-size:.8rem;color:#888;text-transform:uppercase;letter-spacing:1px;margin-top:4px}

        /* VALUES */
        .values-section{background:#f8f8f8;padding:80px 40px;margin:0}
        .values-inner{max-width:1100px;margin:0 auto;text-align:center}
        .values-inner h2{font-size:2rem;font-weight:700;margin-bottom:12px}
        .values-inner p{color:#666;font-size:1rem;margin-bottom:48px}
        .values-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:32px}
        .value-card{background:#fff;border-radius:24px;padding:36px 28px;text-align:center;box-shadow:0 2px 12px rgba(0,0,0,.04);transition:transform .25s,box-shadow .25s}
        .value-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(0,0,0,.1)}
        .value-icon{font-size:2.5rem;margin-bottom:16px}
        .value-card h3{font-size:1.1rem;font-weight:700;margin-bottom:10px}
        .value-card p{font-size:.9rem;color:#666;line-height:1.6}

        /* SERVICES */
        .services-section{max-width:1100px;margin:80px auto;padding:0 40px}
        .services-section h2{font-size:2rem;font-weight:700;text-align:center;margin-bottom:12px}
        .services-section .sub{color:#666;text-align:center;margin-bottom:48px}
        .services-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px}
        .service-pill{display:flex;align-items:center;gap:12px;background:#f8f8f8;border-radius:16px;padding:18px 22px;font-size:.95rem;font-weight:500;transition:background .2s}
        .service-pill:hover{background:#f0ede8}
        .service-pill span:first-child{font-size:1.5rem}

        /* CTA */
        .cta-section{background:#0a0a0a;color:#fff;padding:80px 40px;text-align:center;margin-top:80px}
        .cta-section h2{font-size:2.2rem;font-weight:700;margin-bottom:16px}
        .cta-section p{color:rgba(255,255,255,.6);font-size:1rem;margin-bottom:36px}
        .cta-btns{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}
        .btn-w{display:inline-block;background:#fff;color:#000;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:700;font-size:14px;transition:all .2s}
        .btn-w:hover{background:#f0f0f0;transform:translateY(-2px)}
        .btn-o{display:inline-block;background:transparent;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:600;font-size:14px;border:1px solid rgba(255,255,255,.3);transition:all .2s}
        .btn-o:hover{border-color:#fff;background:rgba(255,255,255,.05)}

        .footer{background:#0a0a0a;color:#fff;padding:64px 40px 32px;border-top:1px solid rgba(255,255,255,.05)}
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

        @media(max-width:900px){
            .nav{display:none}.burger{display:block}
            .story-section{gap:40px;padding:0 24px}
            .values-grid{grid-template-columns:1fr 1fr}
            .values-section{padding:60px 24px}
            .services-section{padding:0 24px}
            .hero h1{font-size:2.2rem}
            .footer-top{grid-template-columns:1fr 1fr;gap:32px}
            .footer{padding:48px 24px 28px}
        }
        @media(max-width:550px){
            .values-grid{grid-template-columns:1fr}
            .footer-top{grid-template-columns:1fr}
            .footer-bottom{flex-direction:column;text-align:center}
            .story-stats{gap:24px}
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
            <a href="{{ url('/about') }}" style="border-bottom:2px solid #a57c4c;">About</a>
        </nav>
        <div class="burger">☰</div>
        <div class="icons">
            <a href="{{ url('/') }}">← Home</a>
        </div>
    </div>
</header>

<div class="hero">
    <div class="hero-badge">Since 2013 — Antipolo, Philippines</div>
    <h1>A Decade of Excellence</h1>
    <p>We are a motorcycle and lifestyle apparel company driven by classic designs, quality prints, and top-of-line fabrics.</p>
</div>

<div class="story-section">
    <div class="story-content">
        <div class="story-badge">Our Story</div>
        <h2>Born from Passion.<br>Built with Purpose.</h2>
        <p>Imprint Customs started in 2013 with a simple idea: create apparel that reflects the culture and identity of motorcycle riders and lifestyle enthusiasts in the Philippines.</p>
        <p>What began as a small custom printing operation in Antipolo has grown into a full-scale apparel brand trusted by teams, communities, brands, and individuals across the country.</p>
        <p>We don't just print shirts — we create pieces that carry meaning, tell stories, and stand the test of time.</p>
        <div class="story-stats">
            <div class="stat">
                <div class="stat-number">10+</div>
                <div class="stat-label">Years in Business</div>
            </div>
            <div class="stat">
                <div class="stat-number">261+</div>
                <div class="stat-label">Products</div>
            </div>
            <div class="stat">
                <div class="stat-number">7</div>
                <div class="stat-label">Print Techniques</div>
            </div>
        </div>
    </div>
    <div class="story-media">
        <img src="{{ asset('RTC01447.jpg') }}" alt="Imprint Customs" onerror="this.src='https://placehold.co/600x500/f0ede8/a57c4c?text=Imprint+Customs';">
    </div>
</div>

<div class="values-section">
    <div class="values-inner">
        <h2>What We Stand For</h2>
        <p>Three things drive everything we make.</p>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">🎨</div>
                <h3>Classic & Trendy Designs</h3>
                <p>We balance timeless aesthetics with what's current — creating pieces that feel fresh today and still look good tomorrow.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">🖨️</div>
                <h3>Quality Print</h3>
                <p>From sublimation to embroidery, every print method we use is selected for durability, vibrancy, and precision that holds wash after wash.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">👕</div>
                <h3>Top-of-Line Fabric</h3>
                <p>Comfort and performance go hand in hand. We source fabrics that feel as good as they look — for everyday wear and active use.</p>
            </div>
        </div>
    </div>
</div>

<div class="services-section">
    <h2>Our Printing Services</h2>
    <p class="sub">We offer seven different customization techniques to meet every need and budget.</p>
    <div class="services-grid">
        <div class="service-pill"><span>👕</span> Full Sublimation</div>
        <div class="service-pill"><span>🎨</span> Spot Sublimation</div>
        <div class="service-pill"><span>🪡</span> Embroidery</div>
        <div class="service-pill"><span>🖨️</span> Screen Print</div>
        <div class="service-pill"><span>📀</span> DTF (Direct-to-Film)</div>
        <div class="service-pill"><span>🚗</span> Decal Wrap</div>
        <div class="service-pill"><span>✂️</span> Custom Tailoring</div>
    </div>
</div>

<div class="cta-section">
    <h2>Let's Create Something Together</h2>
    <p>Whether it's a team uniform, brand merch, or a personal piece — we're here to make it happen.</p>
    <div class="cta-btns">
        <a href="{{ url('/customized') }}" class="btn-w">Get a Custom Quote</a>
        <a href="{{ url('/locations') }}" class="btn-o">Visit Our Store</a>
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
</body>
</html>
