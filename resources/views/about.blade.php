@extends('layouts.store')

@section('title', 'About Us — Imprint Customs')

@section('metaDescription', 'The Imprint Customs story — a motorcycle & lifestyle apparel brand from Antipolo, PH, custom-printing since 2013.')

@push('styles')
<style>
    /* HERO */
    .about-hero{background:#0a0a0a;color:#fff;padding:90px 24px;text-align:center;position:relative;overflow:hidden}
    .about-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at center,rgba(165,124,76,.15) 0%,transparent 70%)}
    .about-hero .hero-badge{display:inline-block;background:rgba(165,124,76,.15);border:1px solid rgba(165,124,76,.4);color:var(--gold);font-size:.7rem;padding:5px 14px;border-radius:20px;text-transform:uppercase;letter-spacing:2px;font-weight:600;margin-bottom:24px;position:relative}
    .about-hero h1{font-size:clamp(2.2rem,5vw,3.2rem);font-weight:800;margin-bottom:16px;letter-spacing:-.02em;position:relative}
    .about-hero p{color:rgba(255,255,255,.65);font-size:1.1rem;max-width:600px;margin:0 auto;line-height:1.7;position:relative}

    /* STORY */
    .story-section{max-width:1100px;margin:80px auto;padding:0 40px;display:flex;align-items:center;gap:80px;flex-wrap:wrap}
    .story-content{flex:1;min-width:280px}
    .story-badge{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:12px}
    .story-content h2{font-size:2.2rem;font-weight:700;line-height:1.2;margin-bottom:20px;color:#111}
    .story-content p{font-size:1rem;line-height:1.8;color:#444;margin-bottom:16px}
    .story-media{flex:1;min-width:280px}
    .story-media img{width:100%;border-radius:28px;box-shadow:0 20px 60px rgba(0,0,0,.1)}
    .story-stats{display:flex;gap:40px;margin-top:32px;flex-wrap:wrap}
    .stat{text-align:left}
    .stat-number{font-size:2.4rem;font-weight:800;color:var(--gold);line-height:1}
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

    /* dark CTA sits flush against the dark footer */
    .cta-section + .ic-footer{margin-top:0}

    @media(max-width:900px){
        .story-section{gap:40px;padding:0 24px}
        .values-grid{grid-template-columns:1fr 1fr}
        .values-section{padding:60px 24px}
        .services-section{padding:0 24px}
        .about-hero h1{font-size:2.2rem}
    }
    @media(max-width:550px){
        .values-grid{grid-template-columns:1fr}
        .story-stats{gap:24px}
    }

    /* scroll reveal */
    .reveal{opacity:0;transform:translateY(30px);transition:opacity .6s ease,transform .6s ease}
    .reveal.visible{opacity:1;transform:translateY(0)}
    .reveal-delay-1{transition-delay:.1s}
    .reveal-delay-2{transition-delay:.2s}
    .reveal-delay-3{transition-delay:.3s}

    /* stat counter animation */
    .stat-number{display:inline-block}
</style>
@endpush

@section('content')

<div class="about-hero">
    <div class="hero-badge">Since 2013 — Antipolo, Philippines</div>
    <h1>A Decade of Excellence</h1>
    <p>We are a motorcycle and lifestyle apparel company driven by classic designs, quality prints, and top-of-line fabrics.</p>
</div>

<div class="story-section reveal">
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
            <div class="value-card reveal reveal-delay-1">
                <div class="value-icon">🎨</div>
                <h3>Classic & Trendy Designs</h3>
                <p>We balance timeless aesthetics with what's current — creating pieces that feel fresh today and still look good tomorrow.</p>
            </div>
            <div class="value-card reveal reveal-delay-2">
                <div class="value-icon">🖨️</div>
                <h3>Quality Print</h3>
                <p>From sublimation to embroidery, every print method we use is selected for durability, vibrancy, and precision that holds wash after wash.</p>
            </div>
            <div class="value-card reveal reveal-delay-3">
                <div class="value-icon">👕</div>
                <h3>Top-of-Line Fabric</h3>
                <p>Comfort and performance go hand in hand. We source fabrics that feel as good as they look — for everyday wear and active use.</p>
            </div>
        </div>
    </div>
</div>

<div class="services-section reveal">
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

@endsection

@push('scripts')
<script>
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); } });
}, { threshold: 0.15 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
@endpush
