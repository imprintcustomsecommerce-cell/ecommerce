<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locations — Imprint Customs</title>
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
        .burger{display:none;font-size:28px;color:#fff;cursor:pointer;padding:0 4px}

        .hero{background:linear-gradient(135deg,#f5f3ef,#e8e4dd);padding:60px 24px;text-align:center}
        .hero h1{font-size:2.8rem;font-weight:700;margin-bottom:12px}
        .hero p{color:#555;font-size:1.1rem;max-width:600px;margin:0 auto}

        .locations-section{max-width:1100px;margin:60px auto 80px;padding:0 40px}
        .locations-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:32px}

        .location-card{background:#f8f8f8;border-radius:28px;overflow:hidden;transition:box-shadow .25s,transform .25s}
        .location-card:hover{box-shadow:0 16px 40px rgba(0,0,0,.1);transform:translateY(-4px)}
        .location-map{width:100%;height:220px;background:#e0ddd8;border-radius:0;overflow:hidden}
        .location-map iframe{width:100%;height:100%;border:none;display:block}
        .location-body{padding:28px}
        .location-badge{display:inline-block;background:#a57c4c;color:#fff;font-size:.7rem;padding:4px 12px;border-radius:20px;text-transform:uppercase;letter-spacing:1.5px;font-weight:600;margin-bottom:14px}
        .location-body h3{font-size:1.3rem;font-weight:700;margin-bottom:16px;color:#111}
        .location-info{display:flex;flex-direction:column;gap:10px}
        .location-info-row{display:flex;align-items:flex-start;gap:12px;font-size:.9rem;color:#444;line-height:1.5}
        .location-info-row .ico{font-size:1rem;flex-shrink:0;margin-top:2px}
        .location-info-row a{color:#a57c4c;text-decoration:none}
        .location-info-row a:hover{text-decoration:underline}
        .location-divider{height:1px;background:#e8e8e8;margin:16px 0}

        /* DEALERS */
        .dealers{background:#0a0a0a;color:#fff;padding:80px 40px;margin-top:80px}
        .dealers-inner{max-width:1100px;margin:0 auto}
        .dealers-head{text-align:center;margin-bottom:56px}
        .dealers-head .eyebrow{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#f5c518;font-weight:700;margin-bottom:10px}
        .dealers-head h2{font-size:2.4rem;font-weight:800;margin-bottom:14px;letter-spacing:-.01em}
        .dealers-head p{color:rgba(255,255,255,.6);font-size:1rem;max-width:640px;margin:0 auto;line-height:1.7}
        .dealers-head .handle{display:inline-block;margin-top:14px;color:#f5c518;font-weight:600;font-size:.9rem;text-decoration:none}
        .dealers-head .handle:hover{text-decoration:underline}

        .region{margin-bottom:48px}
        .region:last-child{margin-bottom:0}
        .region-title{text-align:center;font-size:1.8rem;font-weight:800;color:#f5c518;letter-spacing:1px;margin-bottom:24px}
        .dealer-table{width:100%;border-collapse:collapse;border:1px solid rgba(255,255,255,.25)}
        .dealer-table td{padding:16px 20px;border:1px solid rgba(255,255,255,.25);vertical-align:middle;font-size:.92rem;line-height:1.5}
        .dealer-table td.name{font-weight:700;width:34%;text-align:center;color:#fff}
        .dealer-table td.addr{color:rgba(255,255,255,.8)}
        @media(max-width:600px){
            .dealer-table td.name{width:40%;font-size:.85rem}
            .dealer-table td{padding:12px 14px;font-size:.82rem}
            .region-title{font-size:1.4rem}
            .dealers{padding:60px 24px}
        }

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

        @media(max-width:900px){
            .nav{display:none}.burger{display:block}
            .locations-section{padding:0 24px}
            .footer-top{grid-template-columns:1fr 1fr;gap:32px}
            .footer{padding:48px 24px 28px}
        }
        @media(max-width:550px){
            .hero h1{font-size:2rem}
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
            <a href="{{ url('/locations') }}" class="nav-active">Locations</a>
            <a href="{{ url('/sale') }}">Sale</a>
        </nav>
        <div class="burger">☰</div>
        <div class="icons">
            <a href="{{ url('/') }}">← Home</a>
        </div>
    </div>
</header>

<div class="hero">
    <h1>Our Locations</h1>
    <p>Visit us in-store or reach out — we're always happy to help with your custom orders.</p>
</div>

<div class="locations-section">
    <div class="locations-grid">

        <div class="location-card">
            <div class="location-map">
                <iframe
                    src="https://maps.google.com/maps?q=322-B+Marcos+Highway,+Brgy.+Mayamot,+Antipolo+City&output=embed"
                    allowfullscreen loading="lazy"
                    title="Imprint Customs HQ Map">
                </iframe>
            </div>
            <div class="location-body">
                <div class="location-badge">Headquarters</div>
                <h3>Imprint Customs HQ</h3>
                <div class="location-info">
                    <div class="location-info-row">
                        <span class="ico">📍</span>
                        <span>322-B Marcos Highway, Brgy. Mayamot, Antipolo City, Rizal</span>
                    </div>
                    <div class="location-divider"></div>
                    <div class="location-info-row">
                        <span class="ico">📞</span>
                        <span>
                            <a href="tel:+639171336688">0917-133-6688</a><br>
                            <a href="tel:+639178821288">0917-882-1288</a>
                        </span>
                    </div>
                    <div class="location-info-row">
                        <span class="ico">✉️</span>
                        <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a>
                    </div>
                    <div class="location-divider"></div>
                    <div class="location-info-row">
                        <span class="ico">🕐</span>
                        <span>Monday – Saturday: 9:00 AM – 7:00 PM<br>Sunday: By appointment</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="location-card">
            <div class="location-body" style="padding-top:36px;">
                <div class="location-badge" style="background:#111;">Online & Social</div>
                <h3>Reach Us Online</h3>
                <div class="location-info">
                    <div class="location-info-row">
                        <span class="ico">📘</span>
                        <a href="https://www.facebook.com/imprintcustomsph" target="_blank">facebook.com/imprintcustomsph</a>
                    </div>
                    <div class="location-info-row">
                        <span class="ico">📷</span>
                        <a href="https://www.instagram.com/imprintcustomsph" target="_blank">@imprintcustomsph</a>
                    </div>
                    <div class="location-info-row">
                        <span class="ico">🎵</span>
                        <a href="https://www.tiktok.com/@imprintcustomsph" target="_blank">@imprintcustomsph</a>
                    </div>
                    <div class="location-info-row">
                        <span class="ico">▶️</span>
                        <a href="https://www.youtube.com/@imprintcustomsph" target="_blank">Imprint Customs PH</a>
                    </div>
                    <div class="location-divider"></div>
                    <div class="location-info-row">
                        <span class="ico">☕</span>
                        <span>Imprint Café — <a href="https://www.facebook.com/imprintcafeph" target="_blank">Visit us on Facebook</a></span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<section class="dealers">
    <div class="dealers-inner">
        <div class="dealers-head">
            <div class="eyebrow">Shop Now • Since 2013</div>
            <h2>Our Dealers</h2>
            <p>For a convenient and reliable shopping experience, visit our trusted resellers to explore the latest offerings. We prioritize customer satisfaction and aim to make our products easily accessible to all.</p>
            <a class="handle" href="https://www.instagram.com/imprintcustoms" target="_blank">@imprintcustoms</a>
        </div>

        <div class="region">
            <div class="region-title">LUZON</div>
            <table class="dealer-table">
                <tr><td class="name">OMGears</td><td class="addr">San Jose, Candon City, Ilocos Sur</td></tr>
                <tr><td class="name">Tugpak Concept Store</td><td class="addr">Highway, Brgy. Macasanda, Gabaldon, Nueva Ecija</td></tr>
                <tr><td class="name">Bike Buddies</td><td class="addr">Unit 3 SDV Building, Maharlika Highway, Bitas, Cabanatuan City</td></tr>
                <tr><td class="name">Reed For Speed</td><td class="addr">Bancal Extension, McArthur Highway, Meycauayan City, Bulacan (in front of LEMIZ Gas Station)</td></tr>
                <tr><td class="name">DC Moto Philippines</td><td class="addr">Banga 2nd, Plaridel, Bulacan 3004</td></tr>
                <tr><td class="name">MoonCycle Motoshop</td><td class="addr">Lynderson Arcade, Maharlika Highway, San Pablo City, Laguna</td></tr>
                <tr><td class="name">Biker's Point Clothing</td><td class="addr">San Sebastian Purok 5, Batangas City (in front of Fox Fuel, beside MC Motor-shop)</td></tr>
            </table>
        </div>

        <div class="region">
            <div class="region-title">METRO MANILA</div>
            <table class="dealer-table">
                <tr><td class="name">CipherMoto</td><td class="addr">Lapu-Lapu Avenue, Thin Shell House, Dagat-Dagatan, Caloocan City</td></tr>
                <tr><td class="name">House Of Iskramboys</td><td class="addr">H12 Lapu-Lapu St., Dagat-Dagatan, Caloocan City</td></tr>
                <tr><td class="name">BryBikes Lifestyle</td><td class="addr">329-L Tandang Sora Avenue, Brgy. Pasong Tamo, Quezon City</td></tr>
                <tr><td class="name">VRS Motorrad Gear and Apparel</td><td class="addr">158-C D. Tuazon St. cor. Don Manuel St., Santa Mesa Heights, Quezon City</td></tr>
                <tr><td class="name">MotoCoach Moto Gears and Accessories</td><td class="addr">Unit F 51-71 McArthur Highway, Marulas, Valenzuela</td></tr>
                <tr><td class="name">Moto Project</td><td class="addr">102 Katipunan St., Brgy. Concepcion Uno, Marikina City</td></tr>
                <tr><td class="name">BogusMan Helmet and Riding Gears</td><td class="addr">B64 L4 A. Bonifacio St., Upper Bicutan, Taguig City</td></tr>
                <tr><td class="name">Starbike</td><td class="addr">Lower Ground Floor, 1013 Festival Mall, Alabang, Muntinlupa</td></tr>
            </table>
        </div>

        <div class="region">
            <div class="region-title">VISAYAS</div>
            <table class="dealer-table">
                <tr><td class="name">Jus10 Motogears</td><td class="addr">Radial Road, Before New Lanit Bridge, Iloilo City</td></tr>
            </table>
        </div>
    </div>
</section>

<footer class="footer" style="margin-top:0">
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
