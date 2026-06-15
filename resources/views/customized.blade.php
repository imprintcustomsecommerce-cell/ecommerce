<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customized Merch — Imprint Customs</title>
    <meta name="description" content="Custom and personalized merchandise for teams, brands, and groups — full sublimation, embroidery, screen print, DTF, and more. From design to delivery, made in Antipolo, Philippines.">
    <meta name="robots" content="index,follow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Imprint Customs">
    <meta property="og:title" content="Customized Merch — Imprint Customs">
    <meta property="og:description" content="Custom and personalized merchandise for teams, brands, and groups. From design to delivery, made in Antipolo, Philippines.">
    <meta property="og:url" content="{{ url('/customized') }}">
    <meta property="og:image" content="{{ asset('RTC01447.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Customized Merch — Imprint Customs">
    <meta name="twitter:description" content="Custom and personalized merchandise for teams, brands, and groups. From design to delivery.">
    <meta name="twitter:image" content="{{ asset('RTC01447.jpg') }}">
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
        .nav-active{border-bottom:2px solid #a57c4c!important}
        .icons a{color:#fff;text-decoration:none;font-size:14px;font-weight:500}
        .burger{display:none;font-size:28px;color:#fff;cursor:pointer}

        /* DROPDOWN */
        .dropdown{position:relative}
        .dropdown-menu{position:absolute;top:100%;left:50%;transform:translateX(-50%) translateY(14px);min-width:230px;background:#0b0b0b;border:1px solid rgba(255,255,255,.08);border-radius:16px;padding:10px;display:flex;flex-direction:column;gap:2px;box-shadow:0 24px 55px rgba(0,0,0,.55);opacity:0;visibility:hidden;transition:opacity .22s ease,transform .22s cubic-bezier(.2,.9,.4,1.05),visibility .22s;z-index:1200;pointer-events:none}
        .dropdown-menu::before{content:"";position:absolute;bottom:100%;left:0;right:0;height:16px}
        .dropdown-menu::after{content:"";position:absolute;bottom:100%;left:50%;transform:translateX(-50%);border:7px solid transparent;border-bottom-color:#0b0b0b}
        .dropdown.active .dropdown-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(8px);pointer-events:auto}
        .dropdown-title{font-size:10.5px;letter-spacing:2px;font-weight:700;color:#888;padding:6px 14px 12px;margin-bottom:4px;border-bottom:1px solid rgba(255,255,255,.08);text-transform:uppercase}
        .dropdown-menu a{color:#e6e6e6;text-transform:none;letter-spacing:normal;font-size:14.5px;font-weight:450;padding:11px 16px;border-radius:10px;display:flex;align-items:center;justify-content:space-between;transition:background .18s ease,color .18s ease,padding-left .18s ease}
        .dropdown-menu a:hover{background:rgba(255,255,255,.06);color:#fff;padding-left:22px}
        .dropdown-menu a::after{content:"›";font-size:18px;font-weight:400;color:#a57c4c;opacity:0;transform:translateX(-6px);transition:opacity .18s ease,transform .18s ease}
        .dropdown-menu a:hover::after{opacity:1;transform:translateX(0)}

        .hero{background:#0a0a0a;color:#fff;padding:90px 40px;display:flex;align-items:center;justify-content:center;gap:80px;flex-wrap:wrap;min-height:460px}
        .hero-content{flex:1;min-width:280px;max-width:580px}
        .hero-badge{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#a57c4c;font-weight:700;margin-bottom:16px;display:block}
        .hero h1{font-size:3.5rem;font-weight:900;line-height:1.05;margin-bottom:20px;letter-spacing:-.02em}
        .hero h1 span{color:#a57c4c}
        .hero p{color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.7;margin-bottom:32px}
        .hero-btns{display:flex;gap:14px;flex-wrap:wrap}
        .btn-gold{display:inline-block;background:#a57c4c;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:700;font-size:14px;transition:all .2s}
        .btn-gold:hover{background:#8a6538;transform:translateY(-2px)}
        .btn-ghost{display:inline-block;background:transparent;color:#fff;text-decoration:none;padding:14px 32px;border-radius:40px;font-weight:600;font-size:14px;border:1px solid rgba(255,255,255,.25);transition:all .2s}
        .btn-ghost:hover{border-color:#fff}
        .hero-media{flex:1;min-width:280px;max-width:480px}
        .hero-media img{width:100%;border-radius:24px;box-shadow:0 30px 60px rgba(0,0,0,.4)}

        /* SECTION SHELL */
        .section{max-width:1100px;margin:80px auto;padding:0 40px}
        .section-head{text-align:center;margin-bottom:48px}
        .section-head .eyebrow{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#a57c4c;font-weight:700;margin-bottom:10px}
        .section-head h2{font-size:2.1rem;font-weight:700;margin-bottom:10px}
        .section-head p{color:#666;font-size:1rem;max-width:620px;margin:0 auto}

        /* SERVICES */
        .services-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px}
        .service-card{background:#f8f8f8;border-radius:24px;padding:32px 28px;transition:box-shadow .25s,transform .25s;border:2px solid transparent}
        .service-card:hover{box-shadow:0 16px 40px rgba(0,0,0,.1);transform:translateY(-4px);border-color:#a57c4c}
        .service-icon{font-size:2.4rem;margin-bottom:14px}
        .service-card h3{font-size:1.1rem;font-weight:700;margin-bottom:10px}
        .service-card p{font-size:.9rem;color:#555;line-height:1.65}

        /* TIMELINE */
        .timeline-section{background:#faf7f2;padding:80px 40px}
        .timeline{max-width:860px;margin:0 auto;position:relative}
        .timeline::before{content:'';position:absolute;left:35px;top:20px;bottom:20px;width:2px;background:linear-gradient(#a57c4c,#e8ddcb)}
        .tl-step{display:flex;gap:28px;position:relative;padding-bottom:40px}
        .tl-step:last-child{padding-bottom:0}
        .tl-icon{flex-shrink:0;width:72px;height:72px;background:#0a0a0a;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;border:4px solid #a57c4c;z-index:1}
        .tl-body{padding-top:6px}
        .tl-body h3{font-size:1.25rem;font-weight:800;color:#3a2a1a;margin-bottom:4px}
        .tl-body .tl-tag{display:inline-block;background:#a57c4c;color:#fff;font-size:.65rem;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:1px;margin-left:8px;vertical-align:middle}
        .tl-body p{font-size:.92rem;color:#555;line-height:1.65;margin-top:8px}
        .tl-body p a{color:#a57c4c;font-weight:600;text-decoration:none}
        .tl-body p a:hover{text-decoration:underline}

        /* ORDER WAYS */
        .ways-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
        .way-card{background:#fff;border:1px solid #eee;border-radius:20px;padding:28px 22px;text-align:center;transition:box-shadow .25s,transform .25s,border-color .25s}
        .way-card:hover{box-shadow:0 14px 34px rgba(0,0,0,.08);transform:translateY(-4px);border-color:#a57c4c}
        .way-icon{font-size:2.2rem;margin-bottom:14px}
        .way-card h4{font-size:.95rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px}
        .way-card p{font-size:.85rem;color:#555;line-height:1.55}
        .way-card a{color:#a57c4c;text-decoration:none;font-weight:600;word-break:break-word}
        .way-card a:hover{text-decoration:underline}

        /* FAQ */
        .faq-wrap{max-width:860px;margin:0 auto}
        .faq-item{border-bottom:1px solid #ececec}
        .faq-q{font-size:1.02rem;font-weight:600;cursor:pointer;display:flex;justify-content:space-between;align-items:center;padding:20px 0;gap:16px;user-select:none}
        .faq-tog{font-size:1.4rem;font-weight:300;color:#a57c4c;flex-shrink:0;transition:transform .2s;line-height:1}
        .faq-item.open .faq-tog{transform:rotate(45deg)}
        .faq-a{display:none;padding:0 0 22px;font-size:.93rem;line-height:1.75;color:#444}
        .faq-item.open .faq-a{display:block}
        .faq-a a{color:#a57c4c;font-weight:600;text-decoration:none}
        .faq-a a:hover{text-decoration:underline}
        .faq-a ul{margin:10px 0 0;padding-left:20px}
        .faq-a li{margin-bottom:6px}
        .faq-a strong{color:#222}

        /* CTA */
        .cta-section{background:#0a0a0a;color:#fff;padding:72px 40px;text-align:center;margin-top:80px}
        .cta-section h2{font-size:2rem;font-weight:700;margin-bottom:12px}
        .cta-section p{color:rgba(255,255,255,.6);font-size:1rem;margin-bottom:32px}
        .cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}

        .footer{background:#0a0a0a;color:#fff;padding:64px 40px 32px;border-top:1px solid rgba(255,255,255,.06)}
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
            .burger{display:block}
            .nav{display:none;position:absolute;top:100%;left:0;right:0;flex-direction:column;align-items:stretch;gap:0;background:#0b0b0b;padding:10px 0 16px;border-top:1px solid #1a1a1a;box-shadow:0 24px 50px rgba(0,0,0,.55);max-height:calc(100vh - 80px);overflow-y:auto}
            .nav.open{display:flex}
            .nav>a{padding:14px 24px}
            .dropdown{position:static}
            .dropdown>a{padding:14px 24px}
            .dropdown-menu{position:static;transform:none!important;opacity:1!important;visibility:visible!important;pointer-events:auto!important;display:flex;box-shadow:none;background:#141414;min-width:0;margin:0 12px 8px;border-radius:12px}
            .dropdown-menu::before,.dropdown-menu::after{display:none}
            .hero{padding:60px 24px;gap:40px}.hero h1{font-size:2.5rem}
            .section{padding:0 24px}
            .timeline-section{padding:60px 24px}
            .ways-grid{grid-template-columns:1fr 1fr}
            .footer-top{grid-template-columns:1fr 1fr;gap:32px}
            .footer{padding:48px 24px 28px}
        }
        @media(max-width:550px){
            .hero h1{font-size:2rem}
            .ways-grid{grid-template-columns:1fr}
            .timeline::before{left:27px}
            .tl-icon{width:56px;height:56px;font-size:1.4rem}
            .tl-step{gap:18px}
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
                <a href="{{ url('/accessories') }}">Accessories</a>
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
            <a href="{{ url('/customized') }}" class="nav-active">Customized Merch</a>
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
                    <a href="{{ url('/about') }}">About Us</a>
                </div>
            </div>
        </nav>
        <div class="burger">☰</div>
        <div class="icons">
            <a href="{{ url('/') }}">← Home</a>
        </div>
    </div>
</header>

<div class="hero">
    <div class="hero-content">
        <span class="hero-badge">Customized Merch</span>
        <h1>Your Vision,<br><span>Our Craft.</span></h1>
        <p>Imprint Customs develops customized and personalized merchandise for individuals, teams, brands, and groups. We handle everything — from design to delivery.</p>
        <div class="hero-btns">
            <a href="{{ url('/customize') }}" class="btn-gold">Create Your Own Merch →</a>
            <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry" class="btn-ghost">Get a Free Quote</a>
        </div>
    </div>
    <div class="hero-media">
        <img src="{{ asset('RTC01447.jpg') }}" alt="Custom Printing Services" onerror="this.src='https://placehold.co/600x500/1a1a1a/a57c4c?text=Custom+Printing';">
    </div>
</div>

<!-- PRINTING TECHNIQUES -->
<div class="section">
    <div class="section-head">
        <div class="eyebrow">What We Do</div>
        <h2>Our Printing Techniques</h2>
        <p>Seven specialized methods — we'll recommend the right one for your project.</p>
    </div>
    <div class="services-grid">
        <div class="service-card"><div class="service-icon">👕</div><h3>Full Sublimation</h3><p>All-over vibrant full-color printing fused directly into the fabric. Best for jerseys, activewear, and bold all-over designs — colors that never crack or peel.</p></div>
        <div class="service-card"><div class="service-icon">🎨</div><h3>Spot Sublimation</h3><p>Targeted sublimation on specific garment areas. Perfect for colorful graphics on panels while keeping the rest of the garment clean.</p></div>
        <div class="service-card"><div class="service-icon">🪡</div><h3>Embroidery</h3><p>Elegant stitched logos and text directly into the fabric. A premium, textured finish that elevates polos, caps, and uniforms.</p></div>
        <div class="service-card"><div class="service-icon">🖨️</div><h3>Screen Print</h3><p>Classic bold prints with thick ink layering. Ideal for large quantities with simple, high-contrast designs. Cost-effective and durable.</p></div>
        <div class="service-card"><div class="service-icon">📀</div><h3>DTF (Direct-to-Film)</h3><p>Highly detailed transfer prints on any fabric. Great for complex art with gradients, fine lines, and multiple colors.</p></div>
        <div class="service-card"><div class="service-icon">🚗</div><h3>Decal Wrap</h3><p>Custom vinyl decals and wraps for helmets, vehicles, and gear. Weather-resistant and precision-cut for a clean finish.</p></div>
        <div class="service-card"><div class="service-icon">✂️</div><h3>Custom Tailoring</h3><p>Fully custom-sewn garments built to your exact specifications and measurements — ideal for team uniforms and premium one-off pieces.</p></div>
    </div>
</div>

<!-- ORDER PROCESS TIMELINE -->
<div class="timeline-section" id="order-process">
    <div class="section-head">
        <div class="eyebrow">Timeline</div>
        <h2>Order Process</h2>
        <p>Here's exactly what happens from your first message to delivery day.</p>
    </div>
    <div class="timeline">
        <div class="tl-step">
            <div class="tl-icon">🎨</div>
            <div class="tl-body">
                <h3>Designing <span class="tl-tag">2–3 days</span></h3>
                <p>Choose a fabric and let's work on the design. If you already have a design, send us the high-resolution file at <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry">sales@imprintcustoms.ph</a>. If not, we'd gladly create one for you. <strong>Design fee is ₱500</strong> — refundable if you order 24 pcs and above. Includes <strong>2 rounds of revisions</strong>.</p>
            </div>
        </div>
        <div class="tl-step">
            <div class="tl-icon">💳</div>
            <div class="tl-body">
                <h3>Down Payment <span class="tl-tag">at least 50%</span></h3>
                <p>We require a 50% down payment to start the project. Send us your payment confirmation (screenshot of the electronic fund transfer or photo of the bank deposit) and we'll message you once your payment has been verified.</p>
            </div>
        </div>
        <div class="tl-step">
            <div class="tl-icon">👕</div>
            <div class="tl-body">
                <h3>Sample Making <span class="tl-tag">2–3 days</span></h3>
                <p>We'll proceed with a Pre-Production Sample for your approval before full production. This sample will be included in your order.</p>
            </div>
        </div>
        <div class="tl-step">
            <div class="tl-icon">⚙️</div>
            <div class="tl-body">
                <h3>Production <span class="tl-tag">10–15 days</span></h3>
                <p>Allow 10–15 days for us to thoughtfully craft and produce your item. Each piece is quality-checked to ensure it meets your standards. (Timeline depends on the quantity of your order.)</p>
            </div>
        </div>
        <div class="tl-step">
            <div class="tl-icon">✅</div>
            <div class="tl-body">
                <h3>Final Payment</h3>
                <p>Pay the balance one day before delivery or pick-up. You may also pay upon pick-up.</p>
            </div>
        </div>
    </div>
</div>

<!-- 4 WAYS TO ORDER -->
<div class="section">
    <div class="section-head">
        <div class="eyebrow">Get Started</div>
        <h2>4 Ways to Place Your Order</h2>
        <p>Reach us whichever way is most convenient for you.</p>
    </div>
    <div class="ways-grid">
        <div class="way-card">
            <div class="way-icon">🏬</div>
            <h4>Walk-In</h4>
            <p>Visit Imprint Customs HQ at 322-B Marcos Highway, Antipolo City.</p>
        </div>
        <div class="way-card">
            <div class="way-icon">✉️</div>
            <h4>Email</h4>
            <p>Email us with subject "Customized Inquiry"<br><a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry">sales@imprintcustoms.ph</a></p>
        </div>
        <div class="way-card">
            <div class="way-icon">📞</div>
            <h4>Call / Viber</h4>
            <p>Call or message us via<br><a href="tel:+639171336688">0917-133-6688</a></p>
        </div>
        <div class="way-card">
            <div class="way-icon">💬</div>
            <h4>Private Message</h4>
            <p>DM our official Facebook<br><a href="https://www.facebook.com/imprintcustomsph" target="_blank">@imprintcustoms</a></p>
        </div>
    </div>
</div>

<!-- FAQ -->
<div class="section">
    <div class="section-head">
        <div class="eyebrow">Good to Know</div>
        <h2>Customized Merch FAQs</h2>
        <p>Answers to the most common questions about custom orders.</p>
    </div>
    <div class="faq-wrap">

        <div class="faq-item">
            <div class="faq-q">How do I place an order? <span class="faq-tog">+</span></div>
            <div class="faq-a">
                There are <strong>4 ways to place your order</strong>:
                <ul>
                    <li><strong>Walk-in:</strong> Visit Imprint Customs HQ at 322-B Marcos Highway, Antipolo City.</li>
                    <li><strong>Email:</strong> <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry">sales@imprintcustoms.ph</a> — subject "Customized Inquiry".</li>
                    <li><strong>Call / Viber:</strong> <a href="tel:+639171336688">0917-133-6688</a>.</li>
                    <li><strong>Private Message:</strong> DM our official Facebook account <a href="https://www.facebook.com/imprintcustomsph" target="_blank">@imprintcustoms</a>.</li>
                </ul>
                For more questions, contact our customer service at <a href="tel:+639171336688">0917-133-6688</a> or <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a>.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-q">What courier do you use for shipping within the country? <span class="faq-tog">+</span></div>
            <div class="faq-a">We use <strong>Lalamove</strong> within Metro Manila, <strong>LBC or J&amp;T</strong> for transactions outside Metro Manila, and <strong>DHL</strong> for international shipping.</div>
        </div>

        <div class="faq-item">
            <div class="faq-q">How much is the shipping fee? <span class="faq-tog">+</span></div>
            <div class="faq-a">The shipping fee depends on the quantity and weight of the order. The initial delivery price may vary depending on the weight of the item(s) and the delivery location.</div>
        </div>

        <div class="faq-item">
            <div class="faq-q">Where's the size chart? <span class="faq-tog">+</span></div>
            <div class="faq-a">The size chart is included in the photo carousel when you view a product you want to purchase. We also have a dedicated <a href="{{ url('/sizechart') }}">Size Chart page</a>.</div>
        </div>

        <div class="faq-item">
            <div class="faq-q">Do you accept international orders? <span class="faq-tog">+</span></div>
            <div class="faq-a">Yes! Just follow the same steps on how to order, and we'll ship internationally via DHL.</div>
        </div>

        <div class="faq-item">
            <div class="faq-q">Where is your flagship store located? What are your store hours? <span class="faq-tog">+</span></div>
            <div class="faq-a">
                <strong>Imprint Customs HQ</strong> — 322-B Marcos Highway, Brgy. Mayamot, Antipolo City (searchable on Waze / Google Maps).<br><br>
                <strong>Store hours:</strong><br>
                Monday – Thursday: 9:00 AM – 9:00 PM<br>
                Friday – Sunday: 8:00 AM – 10:00 PM
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-q">How do I contact you? <span class="faq-tog">+</span></div>
            <div class="faq-a">
                <ul>
                    <li><strong>Sponsorships &amp; partnerships:</strong> <a href="mailto:marketing@imprintcustoms.ph">marketing@imprintcustoms.ph</a></li>
                    <li><strong>General concerns / customer service:</strong> <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a> or <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a></li>
                    <li><strong>Product inquiries / orders placed:</strong> <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a> or <a href="mailto:imprintcustoms.thestore@gmail.com">imprintcustoms.thestore@gmail.com</a></li>
                    <li><strong>Business proposals &amp; sales reports:</strong> <a href="mailto:marketing@imprintcustoms.ph">marketing@imprintcustoms.ph</a></li>
                    <li><strong>Customized merch inquiries:</strong> <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a></li>
                    <li><strong>Store merch inquiries:</strong> <a href="mailto:imprintcustoms.thestore@gmail.com">imprintcustoms.thestore@gmail.com</a></li>
                </ul>
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-q">I have a design and want to make it a reality — can you help? <span class="faq-tog">+</span></div>
            <div class="faq-a">Yes! Please call us at <a href="tel:+639179773485">0917-977-3485</a> / <a href="tel:+639171336688">0917-133-6688</a> or email <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry">sales@imprintcustoms.ph</a>.</div>
        </div>

        <div class="faq-item">
            <div class="faq-q">Can I get free stickers? <span class="faq-tog">+</span></div>
            <div class="faq-a">Yes! We give away free stickers with every customized merch order. 🎉</div>
        </div>

    </div>
</div>

<!-- CTA -->
<div class="cta-section">
    <h2>Ready to Start Your Custom Order?</h2>
    <p>Send us your idea and we'll take it from design to delivery.</p>
    <div class="cta-btns">
        <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry" class="btn-gold">Email a Customized Inquiry</a>
        <a href="{{ url('/locations') }}" class="btn-ghost">Visit Our Store</a>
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
                <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a>
                <a href="tel:+639171336688">0917-133-6688</a>
                <a href="tel:+639179773485">0917-977-3485</a>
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
// FAQ accordion
document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => q.closest('.faq-item').classList.toggle('open'));
});

// Mobile menu toggle
(function(){
    const burger = document.querySelector('.burger');
    const nav = document.querySelector('.nav');
    if (burger && nav) {
        burger.addEventListener('click', (e) => { e.stopPropagation(); nav.classList.toggle('open'); });
        nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.remove('open')));
        document.addEventListener('click', (e) => {
            if (!nav.contains(e.target) && !burger.contains(e.target)) nav.classList.remove('open');
        });
    }
})();

// Desktop dropdowns (hover, with small close delay)
(function(){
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
})();
</script>
</body>
</html>
