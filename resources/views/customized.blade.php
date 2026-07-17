@extends('layouts.store')

@section('title', 'Customized Merch — Imprint Customs')

{{-- Has its own complete OG block below — skip the layout's generic defaults. --}}
@section('customMeta')@endsection

@push('meta')
<meta name="description" content="Custom and personalized merchandise for teams, brands, and groups — full sublimation, embroidery, screen print, DTF, and more. From design to delivery, made in Antipolo, Philippines.">
<meta name="robots" content="index,follow">
<link rel="canonical" href="{{ url('/customized') }}">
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
@endpush

@push('styles')
<style>
    .cust-hero{background:#0a0a0a;color:#fff;padding:90px 40px;display:flex;align-items:center;justify-content:center;gap:80px;flex-wrap:wrap;min-height:460px}
    .cust-hero .hero-content{flex:1;min-width:280px;max-width:580px}
    .cust-hero .hero-badge{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:16px;display:block}
    .cust-hero h1{font-size:clamp(2rem,6vw,3.5rem);font-weight:900;line-height:1.05;margin-bottom:20px;letter-spacing:-.02em}
    .cust-hero h1 span{color:var(--gold)}
    .cust-hero p{color:rgba(255,255,255,.65);font-size:1.05rem;line-height:1.7;margin-bottom:32px}
    .cust-hero .hero-btns{display:flex;gap:14px;flex-wrap:wrap}
    .cust-hero .hero-media{flex:1;min-width:280px;max-width:480px}
    .cust-hero .hero-media img{width:100%;border-radius:24px;box-shadow:0 30px 60px rgba(0,0,0,.4)}

    /* SECTION SHELL */
    .section{max-width:1100px;margin:80px auto;padding:0 40px}
    .section-head{text-align:center;margin-bottom:48px}
    .section-head .eyebrow{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:10px}
    .section-head h2{font-size:2.1rem;font-weight:700;margin-bottom:10px}
    .section-head p{color:#666;font-size:1rem;max-width:620px;margin:0 auto}

    /* SERVICES */
    .services-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px}
    .service-card{background:#f8f8f8;border-radius:24px;padding:32px 28px;transition:box-shadow .25s,transform .25s;border:2px solid transparent}
    .service-card:hover{box-shadow:0 16px 40px rgba(0,0,0,.1);transform:translateY(-4px);border-color:var(--gold)}
    .service-icon{font-size:2.4rem;margin-bottom:14px}
    .service-card h3{font-size:1.1rem;font-weight:700;margin-bottom:10px}
    .service-card p{font-size:.9rem;color:#555;line-height:1.65}

    /* TIMELINE */
    .timeline-section{background:#faf7f2;padding:80px 40px}
    .timeline{max-width:860px;margin:0 auto;position:relative}
    .timeline::before{content:'';position:absolute;left:35px;top:20px;bottom:20px;width:2px;background:linear-gradient(var(--gold),#e8ddcb)}
    .tl-step{display:flex;gap:28px;position:relative;padding-bottom:40px}
    .tl-step:last-child{padding-bottom:0}
    .tl-icon{flex-shrink:0;width:72px;height:72px;background:#0a0a0a;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;border:4px solid var(--gold);z-index:1}
    .tl-body{padding-top:6px}
    .tl-body h3{font-size:1.25rem;font-weight:800;color:#3a2a1a;margin-bottom:4px}
    .tl-body .tl-tag{display:inline-block;background:var(--gold);color:#fff;font-size:.65rem;font-weight:700;padding:3px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:1px;margin-left:8px;vertical-align:middle}
    .tl-body p{font-size:.92rem;color:#555;line-height:1.65;margin-top:8px}
    .tl-body p a{color:var(--gold);font-weight:600;text-decoration:none}
    .tl-body p a:hover{text-decoration:underline}

    /* ORDER WAYS */
    .ways-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
    .way-card{background:#fff;border:1px solid #eee;border-radius:20px;padding:28px 22px;text-align:center;transition:box-shadow .25s,transform .25s,border-color .25s}
    .way-card:hover{box-shadow:0 14px 34px rgba(0,0,0,.08);transform:translateY(-4px);border-color:var(--gold)}
    .way-icon{font-size:2.2rem;margin-bottom:14px}
    .way-card h4{font-size:.95rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px}
    .way-card p{font-size:.85rem;color:#555;line-height:1.55}
    .way-card a{color:var(--gold);text-decoration:none;font-weight:600;word-break:break-word}
    .way-card a:hover{text-decoration:underline}

    /* FAQ */
    .faq-wrap{max-width:860px;margin:0 auto}
    .faq-item{border-bottom:1px solid var(--line)}
    .faq-q{font-size:1.02rem;font-weight:600;cursor:pointer;display:flex;justify-content:space-between;align-items:center;padding:20px 0;gap:16px;user-select:none}
    .faq-tog{font-size:1.4rem;font-weight:300;color:var(--gold);flex-shrink:0;transition:transform .2s;line-height:1}
    .faq-item.open .faq-tog{transform:rotate(45deg)}
    .faq-a{display:none;padding:0 0 22px;font-size:.93rem;line-height:1.75;color:#444}
    .faq-item.open .faq-a{display:block}
    .faq-a a{color:var(--gold);font-weight:600;text-decoration:none}
    .faq-a a:hover{text-decoration:underline}
    .faq-a ul{margin:10px 0 0;padding-left:20px}
    .faq-a li{margin-bottom:6px}
    .faq-a strong{color:#222}

    /* CTA */
    .cta-section{background:#0a0a0a;color:#fff;padding:72px 40px;text-align:center;margin-top:80px}
    .cta-section h2{font-size:2rem;font-weight:700;margin-bottom:12px}
    .cta-section p{color:rgba(255,255,255,.6);font-size:1rem;margin-bottom:32px}
    .cta-section .cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}
    .cta-section + .ic-footer{margin-top:0}

    @media(max-width:900px){
        .cust-hero{padding:60px 24px;gap:40px}
        .section{padding:0 24px}
        .timeline-section{padding:60px 24px}
        .ways-grid{grid-template-columns:1fr 1fr}
    }
    @media(max-width:550px){
        .ways-grid{grid-template-columns:1fr}
        .timeline::before{left:27px}
        .tl-icon{width:56px;height:56px;font-size:1.4rem}
        .tl-step{gap:18px}
    }

    /* Scroll-reveal */
    .reveal{opacity:0;transform:translateY(32px);transition:opacity .7s ease,transform .7s ease}
    .reveal.visible{opacity:1;transform:translateY(0)}

    /* Smooth FAQ accordion */
    .faq-a{max-height:0;overflow:hidden;transition:max-height .4s ease,padding .4s ease;padding:0 24px}
    .faq-item.open .faq-a{max-height:600px;padding:16px 24px 20px}
    .faq-item.open .faq-tog{transform:rotate(45deg)}
    .faq-tog{transition:transform .3s ease;display:inline-block}
</style>
@endpush

@section('content')

<div class="cust-hero">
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
<div class="section reveal">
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
<div class="timeline-section reveal" id="order-process">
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
<div class="section reveal">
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
<div class="section reveal">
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
<div class="cta-section reveal">
    <h2>Ready to Start Your Custom Order?</h2>
    <p>Send us your idea and we'll take it from design to delivery.</p>
    <div class="cta-btns">
        <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry" class="btn-gold">Email a Customized Inquiry</a>
        <a href="{{ url('/locations') }}" class="btn-ghost">Visit Our Store</a>
    </div>
</div>

@endsection

@push('scripts')
<script>
// FAQ accordion — single-open
document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => {
        const item = q.closest('.faq-item');
        const wasOpen = item.classList.contains('open');
        document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
        if (!wasOpen) item.classList.add('open');
    });
});

// Scroll-reveal
const revealEls = document.querySelectorAll('.reveal');
const revealObs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revealObs.unobserve(e.target); } });
}, { threshold: 0.15 });
revealEls.forEach(el => revealObs.observe(el));
</script>
@endpush
