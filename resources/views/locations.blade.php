@extends('layouts.store')

@section('title', 'Locations — Imprint Customs')

@push('meta')
<meta name="description" content="Find Imprint Customs store locations, authorized dealers, and retailers across the Philippines. Visit our flagship store in Antipolo City.">
<link rel="canonical" href="{{ url('/locations') }}">
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Imprint Customs HQ",
    "description": "Motorcycle and lifestyle apparel company — custom printing, quality fabric, classic designs since 2013.",
    "image": "https://imprintcustoms.ph/logoic.png",
    "telephone": "+639171336688",
    "email": "sales@imprintcustoms.ph",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "322-B Marcos Highway, Brgy. Mayamot",
        "addressLocality": "Antipolo City",
        "addressRegion": "Rizal",
        "addressCountry": "PH"
    },
    "openingHoursSpecification": [
        {"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday"], "opens": "09:00", "closes": "21:00"},
        {"@type": "OpeningHoursSpecification", "dayOfWeek": ["Friday","Saturday","Sunday"], "opens": "08:00", "closes": "22:00"}
    ],
    "url": "https://imprintcustoms.ph",
    "priceRange": "₱₱"
}
</script>
@endverbatim
@endpush

@push('styles')
<style>
    .locations-section{max-width:1100px;margin:60px auto 80px;padding:0 40px}
    .locations-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:32px}

    .location-card{background:#f8f8f8;border-radius:28px;overflow:hidden;transition:box-shadow .25s,transform .25s}
    .location-card:hover{box-shadow:0 16px 40px rgba(0,0,0,.1);transform:translateY(-4px)}
    .location-map{width:100%;height:220px;background:#e0ddd8;border-radius:0;overflow:hidden}
    .location-map iframe{width:100%;height:100%;border:none;display:block}
    .location-body{padding:28px}
    .location-badge{display:inline-block;background:var(--gold);color:#fff;font-size:.7rem;padding:4px 12px;border-radius:20px;text-transform:uppercase;letter-spacing:1.5px;font-weight:600;margin-bottom:14px}
    .location-body h3{font-size:1.3rem;font-weight:700;margin-bottom:16px;color:#111}
    .location-info{display:flex;flex-direction:column;gap:10px}
    .location-info-row{display:flex;align-items:flex-start;gap:12px;font-size:.9rem;color:#444;line-height:1.5}
    .location-info-row .ico{font-size:1rem;flex-shrink:0;margin-top:2px}
    .location-info-row a{color:var(--gold);text-decoration:none}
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

    /* open/closed status */
    .store-status{display:inline-flex;align-items:center;gap:6px;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;padding:5px 12px;border-radius:20px;margin-bottom:14px}
    .store-status.open{background:#ecfdf3;color:#166534}
    .store-status.closed{background:#fef2f2;color:#991b1b}
    .store-status .dot{width:8px;height:8px;border-radius:50%;animation:pulse 2s infinite}
    .store-status.open .dot{background:#16a34a}
    .store-status.closed .dot{background:#dc2626}
    @keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}

    /* dealer search */
    .dealer-search{max-width:480px;margin:0 auto 40px;position:relative}
    .dealer-search input{width:100%;padding:12px 18px 12px 44px;border:1px solid rgba(255,255,255,.2);border-radius:12px;background:rgba(255,255,255,.05);color:#fff;font-size:14px;font-family:var(--font)}
    .dealer-search input::placeholder{color:rgba(255,255,255,.4)}
    .dealer-search input:focus{outline:none;border-color:#f5c518;box-shadow:0 0 0 3px rgba(245,197,24,.15)}
    .dealer-search .s-ico{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.4)}
    .dealer-no-results{text-align:center;color:rgba(255,255,255,.5);padding:24px;display:none}

    /* dark dealers block sits flush against the dark footer */
    .dealers + .ic-footer{margin-top:0}

    @media(max-width:900px){ .locations-section{padding:0 24px} }
    @media(max-width:600px){
        .dealer-table td.name{width:40%;font-size:.85rem}
        .dealer-table td{padding:12px 14px;font-size:.82rem}
        .region-title{font-size:1.4rem}
        .dealers{padding:60px 24px}
    }
</style>
@endpush

@section('content')

<div class="page-hero">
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
                <div class="store-status" id="storeStatus"><span class="dot"></span> <span id="statusText">Checking...</span></div>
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

        <div class="dealer-search">
            <span class="s-ico">🔍</span>
            <input type="text" id="dealerSearch" placeholder="Search dealers by name or location...">
        </div>
        <div class="dealer-no-results" id="dealerNoResults">No dealers found matching your search.</div>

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

@endsection

@push('scripts')
<script>
// Store open/closed status (Philippine time)
(function(){
    const el = document.getElementById('storeStatus');
    const txt = document.getElementById('statusText');
    const now = new Date(new Date().toLocaleString('en-US',{timeZone:'Asia/Manila'}));
    const day = now.getDay(); // 0=Sun
    const hour = now.getHours();
    const min = now.getMinutes();
    const t = hour + min/60;

    let isOpen = false;
    if(day >= 1 && day <= 4) isOpen = t >= 9 && t < 21; // Mon-Thu 9am-9pm
    else if(day >= 5 || day === 0) isOpen = t >= 8 && t < 22; // Fri-Sun 8am-10pm

    el.classList.add(isOpen ? 'open' : 'closed');
    txt.textContent = isOpen ? 'Open Now' : 'Closed';
})();

// Dealer search
document.getElementById('dealerSearch').addEventListener('input', function(){
    const q = this.value.trim().toLowerCase();
    const rows = document.querySelectorAll('.dealer-table tr');
    const regions = document.querySelectorAll('.region');
    let totalVisible = 0;

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const match = !q || text.includes(q);
        row.style.display = match ? '' : 'none';
        if(match) totalVisible++;
    });

    regions.forEach(region => {
        const visibleRows = region.querySelectorAll('tr:not([style*="display: none"])');
        region.style.display = visibleRows.length ? '' : 'none';
    });

    document.getElementById('dealerNoResults').style.display = totalVisible === 0 ? 'block' : 'none';
});
</script>
@endpush
