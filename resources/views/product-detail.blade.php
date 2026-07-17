@extends('layouts.store')

@section('title', ($product->title ?? 'Product') . ' — Imprint Customs')

{{-- This page pushes its own product-specific OG/JSON-LD below, so skip the
     layout's generic social tags to avoid duplicates. --}}
@section('customMeta')@endsection

@php
    $imgUrl = function ($x) {
        if (!$x) return 'https://placehold.co/800x800/eee/aaa?text=No+Image';
        return \Illuminate\Support\Str::startsWith($x, ['http://', 'https://', '/']) ? $x : '/' . $x;
    };

    $gallery = [];
    foreach ($images as $pair) {
        if (!empty($pair->image_url_default)) $gallery[] = $pair->image_url_default;
        if (!empty($pair->image_url_hover) && $pair->image_url_hover !== $pair->image_url_default) $gallery[] = $pair->image_url_hover;
    }
    $gallery = array_values(array_unique($gallery));
    if (empty($gallery)) $gallery = [null];

    $hasPrice = $product->price && (float) $product->price > 0;

    // Sale pricing (catalog products only). When a sale_price is set and genuinely
    // lower than the regular price, that's the price charged and displayed.
    $salePrice = ($detailBase ?? 'product') === 'product' ? ($product->sale_price ?? null) : null;
    $onSale = $hasPrice && $salePrice !== null && (float) $salePrice > 0 && (float) $salePrice < (float) $product->price;
    $effectivePrice = $onSale ? (float) $salePrice : (float) $product->price;
    $salePct = $onSale ? (int) round((1 - (float) $salePrice / (float) $product->price) * 100) : 0;

    $priceLabel = $hasPrice ? '₱' . number_format($effectivePrice, 0) : 'Price upon request';

    $cat = $product->category ?? '';
    $catUrl = \Illuminate\Support\Str::contains(strtolower($cat), 'access') ? url('/accessories') : url('/apparel');
    $subject = rawurlencode('Inquiry: ' . ($product->title ?? 'Product') . ($product->product_code ? ' (' . $product->product_code . ')' : ''));

    $inquireOnly = $inquireOnly ?? false;   // collab/limited items: inquiry instead of cart
    $detailBase = $detailBase ?? 'product';  // base path for related-item links
    if ($detailBase === 'collaboration') {
        $catUrl = url('/collaboration');
    }

    // Reviews only apply to catalog products, not one-off collaboration inquiry items
    // (collaboration IDs live in a separate table/id-space from products).
    $reviews = $detailBase === 'product' ? ($reviews ?? collect()) : collect();
    $reviewCount = $detailBase === 'product' ? ($reviewCount ?? 0) : 0;
    $avgRating = $detailBase === 'product' ? ($avgRating ?? null) : null;
    $userReview = $detailBase === 'product' ? ($userReview ?? null) : null;

    // Stock tracking only applies to catalog products (collaboration items have no stock field).
    $stockQty = $detailBase === 'product' ? ($product->stock_quantity ?? null) : null;
    $outOfStock = $stockQty !== null && (int) $stockQty <= 0;
@endphp

@push('meta')
@php $ogDesc = \Illuminate\Support\Str::limit(strip_tags($product->description ?? ($product->title.' — custom merch by Imprint Customs')), 150); @endphp
@php $ogImg = \Illuminate\Support\Str::startsWith($gallery[0] ?? '', ['http','/']) ? ($gallery[0] ?? '') : asset($gallery[0] ?? 'logoic.png'); @endphp
<meta name="description" content="{{ $ogDesc }}">
<meta property="og:site_name" content="Imprint Customs">
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $product->title }} — Imprint Customs">
<meta property="og:description" content="{{ $ogDesc }}">
<meta property="og:image" content="{{ $ogImg }}">
<meta property="og:url" content="{{ url('/product/'.$product->id) }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $product->title }} — Imprint Customs">
<meta name="twitter:description" content="{{ $ogDesc }}">
<meta name="twitter:image" content="{{ $ogImg }}">
<link rel="canonical" href="{{ url('/product/'.$product->id) }}">
@verbatim
<script type="application/ld+json">
@endverbatim
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->title,
    'description' => \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 200),
    'image' => \Illuminate\Support\Str::startsWith($gallery[0] ?? '', ['http','/']) ? url($gallery[0] ?? '') : asset($gallery[0] ?? 'logoic.png'),
    'sku' => $product->product_code ?? '',
    'brand' => ['@type' => 'Brand', 'name' => 'Imprint Customs'],
    'offers' => [
        '@type' => 'Offer',
        'url' => url('/product/'.$product->id),
        'priceCurrency' => 'PHP',
        'price' => $hasPrice ? number_format($effectivePrice, 2, '.', '') : '0',
        'availability' => 'https://schema.org/InStock',
        'seller' => ['@type' => 'Organization', 'name' => 'Imprint Customs']
    ]
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@verbatim
</script>
@endverbatim
@verbatim
<script type="application/ld+json">
@endverbatim
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_filter([
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        $cat ? ['@type' => 'ListItem', 'position' => 2, 'name' => $cat, 'item' => $catUrl] : null,
        ['@type' => 'ListItem', 'position' => $cat ? 3 : 2, 'name' => $product->title]
    ])
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
@verbatim
</script>
@endverbatim
@endpush

@push('styles')
<style>
    .pd-wrap{max-width:1200px;margin:32px auto 80px;padding:0 40px}
    .pd-crumbs{font-size:.8rem;color:#888;margin-bottom:24px;display:flex;gap:8px;flex-wrap:wrap}
    .pd-crumbs a{color:#888;text-decoration:none}
    .pd-crumbs a:hover{color:var(--gold)}
    .pd-crumbs span{color:#ccc}
    .pd-crumbs .cur{color:#111;font-weight:600}

    .pd-grid{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:start}

    /* gallery */
    .pd-main{width:100%;aspect-ratio:1/1;background:#fafaf8;border-radius:24px;overflow:hidden;border:1px solid var(--line)}
    .pd-main img{width:100%;height:100%;object-fit:cover;display:block}
    .pd-thumbs{display:flex;gap:12px;margin-top:14px;flex-wrap:wrap}
    .pd-thumb{width:72px;height:72px;border-radius:14px;overflow:hidden;cursor:pointer;border:2px solid transparent;background:#fafaf8;transition:border-color .15s}
    .pd-thumb.active{border-color:var(--gold)}
    .pd-thumb img{width:100%;height:100%;object-fit:cover;display:block}

    /* info */
    .pd-cat{font-size:.7rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:12px}
    .pd-title{font-size:2.2rem;font-weight:800;line-height:1.15;letter-spacing:-.01em;margin-bottom:14px}
    .pd-price{font-size:1.5rem;font-weight:800;color:#111;margin-bottom:24px}
    .pd-price-row{display:flex;align-items:baseline;gap:14px;flex-wrap:wrap;margin-bottom:24px}
    .pd-price-row .pd-price{margin-bottom:0;color:#dc2626}
    .pd-price-orig{font-size:1.05rem;font-weight:500;color:#aaa;text-decoration:line-through}
    .pd-save-badge{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;font-size:.78rem;font-weight:800;padding:3px 12px;border-radius:20px}
    .pd-stock-msg{font-size:.85rem;font-weight:700;margin-top:-14px;margin-bottom:24px}
    .pd-stock-out{color:#b91c1c}
    .pd-stock-low{color:#c2410c}
    .btn-primary:disabled{background:#ddd;color:#888;border-color:#ddd;cursor:not-allowed}
    .btn-primary:disabled:hover{background:#ddd;color:#888;transform:none}
    .pd-desc{font-size:1rem;line-height:1.8;color:#444;margin-bottom:28px}
    .pd-meta{font-size:.85rem;color:#777;border-top:1px solid var(--line);padding-top:18px;margin-bottom:28px}
    .pd-meta b{color:#333}
    .pd-buy{display:flex;gap:14px;align-items:center;margin-bottom:18px;flex-wrap:wrap}
    .qty-stepper{display:flex;align-items:center;border:1.5px solid var(--line);border-radius:12px;overflow:hidden}
    .qty-stepper button{width:42px;height:46px;border:none;background:#fafaf8;font-size:20px;cursor:pointer;color:#333;transition:background .15s}
    .qty-stepper button:hover{background:#f0ece4}
    .qty-stepper input{width:54px;height:46px;border:none;text-align:center;font-size:15px;font-family:var(--font);outline:none;-moz-appearance:textfield}
    .qty-stepper input::-webkit-outer-spin-button,.qty-stepper input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0}
    #addToCartBtn{flex:1;min-width:170px}
    #addToCartBtn.added{background:#166534;border-color:#166534}
    .btn-outline{display:inline-block;background:#fff;color:#111;text-decoration:none;font-size:15px;font-weight:600;padding:14px 28px;border-radius:48px;border:1px solid #ddd;transition:all .2s}
    .btn-outline:hover{border-color:#111}
    .pd-actions{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:18px}
    .pd-note{font-size:.82rem;color:#999;line-height:1.6}
    .pd-note a{color:var(--gold);text-decoration:none;font-weight:600}

    /* image zoom */
    .pd-main{cursor:zoom-in;position:relative;overflow:hidden}
    .pd-main img{transition:transform .3s ease}
    .pd-main.zoomed{cursor:zoom-out}
    .pd-main.zoomed img{transform:scale(2)}

    /* gallery nav arrows */
    .pd-nav{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,.9);border:none;display:flex;align-items:center;justify-content:center;font-size:18px;color:#333;cursor:pointer;z-index:5;opacity:0;transition:opacity .2s,background .2s,transform .15s;box-shadow:0 2px 10px rgba(0,0,0,.12)}
    .pd-main:hover .pd-nav{opacity:1}
    .pd-nav:hover{background:#fff;transform:translateY(-50%) scale(1.08)}
    .pd-nav.prev{left:12px}
    .pd-nav.next{right:12px}
    .pd-counter{position:absolute;bottom:12px;right:12px;background:rgba(10,10,10,.72);color:#fff;font-size:.72rem;font-weight:600;padding:4px 10px;border-radius:20px;z-index:5;letter-spacing:.5px}
    @media(max-width:850px){.pd-nav{opacity:1;width:36px;height:36px}}

    /* inline size guide table */
    .pd-size-table{width:100%;border-collapse:collapse;font-size:.82rem;margin:12px 0 10px}
    .pd-size-table th{background:#111;color:#fff;padding:7px 10px;font-size:.68rem;letter-spacing:.5px;text-transform:uppercase;font-weight:600}
    .pd-size-table td{padding:7px 10px;text-align:center;border-bottom:1px solid var(--line);color:#444}
    .pd-size-table td:first-child{font-weight:700;color:#111;background:#f8f8f8}
    .pd-size-table tr:last-child td{border-bottom:none}
    .pd-size-note{font-size:.8rem;color:#888;margin:0}
    .pd-size-note a{color:var(--gold);font-weight:600;text-decoration:none}

    /* info tabs */
    .pd-tabs{margin-top:28px;border-top:1px solid var(--line);padding-top:4px}
    .pd-tab-head{display:flex;justify-content:space-between;align-items:center;padding:14px 0;cursor:pointer;font-size:.9rem;font-weight:700;color:#333;border-bottom:1px solid var(--line)}
    .pd-tab-head:hover{color:var(--gold)}
    .pd-tab-tog{font-size:1.2rem;transition:transform .3s;color:#999}
    .pd-tab-item.open .pd-tab-tog{transform:rotate(45deg)}
    .pd-tab-body{max-height:0;overflow:hidden;transition:max-height .4s ease;font-size:.88rem;color:#555;line-height:1.7}
    .pd-tab-item.open .pd-tab-body{max-height:400px;padding-bottom:14px}

    /* share */
    .pd-share{display:flex;gap:10px;align-items:center;margin-top:20px;padding-top:18px;border-top:1px solid var(--line)}
    .pd-share-label{font-size:.75rem;letter-spacing:1px;text-transform:uppercase;color:#999;font-weight:600}
    .pd-share a{width:34px;height:34px;border-radius:50%;background:var(--bg-soft);display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;transition:background .2s,transform .2s;color:#555}
    .pd-share a:hover{background:#e8e4dd;transform:scale(1.1)}

    /* sticky add-to-cart bar (shown on all viewports once the main buy button scrolls out of view) */
    .pd-sticky-bar{display:none;position:fixed;bottom:0;left:0;right:0;background:rgba(255,255,255,.97);backdrop-filter:blur(8px);border-top:1px solid var(--line);padding:12px 20px;z-index:800;box-shadow:0 -4px 16px rgba(0,0,0,.08);align-items:center;gap:16px;animation:pdStickyUp .25s ease}
    @keyframes pdStickyUp{from{transform:translateY(100%)}to{transform:translateY(0)}}
    .pd-sticky-inner{width:100%;max-width:1200px;margin:0 auto;display:flex;align-items:center;gap:16px}
    .pd-sticky-bar .sticky-thumb{width:44px;height:44px;border-radius:10px;object-fit:cover;flex-shrink:0;background:#fafaf8}
    .pd-sticky-bar .sticky-info{flex:1;min-width:0}
    .pd-sticky-bar .sticky-title{font-size:.9rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .pd-sticky-bar .sticky-price{font-size:.9rem;font-weight:800;color:var(--gold)}
    .pd-sticky-bar .btn-primary{padding:12px 28px;font-size:13px;white-space:nowrap}
    @media(max-width:850px){
        .pd-wrap{margin-bottom:80px}
        .pd-sticky-bar .sticky-thumb{display:none}
        .pd-sticky-bar .btn-primary{padding:12px 22px}
    }

    /* related */
    .pd-related{max-width:1200px;margin:0 auto 90px;padding:0 40px}
    .pd-related h2{font-size:1.5rem;font-weight:800;margin-bottom:24px;text-align:center}
    .pd-related-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
    .rel-card{background:#fff;border-radius:20px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 8px 18px rgba(0,0,0,.04);transition:transform .3s,box-shadow .3s;display:block}
    .rel-card:hover{transform:translateY(-6px);box-shadow:0 18px 36px rgba(0,0,0,.1)}
    .rel-img{width:100%;aspect-ratio:1/1;object-fit:cover;background:#fafaf8;display:block}
    .rel-info{padding:14px 14px 18px;text-align:center}
    .rel-title{font-size:.92rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .rel-price{font-size:.85rem;font-weight:700;color:var(--gold);margin-top:4px}

    @media(max-width:850px){
        .pd-wrap{padding:0 24px}
        .pd-grid{grid-template-columns:1fr;gap:28px}
        .pd-title{font-size:1.7rem}
        .pd-related{padding:0 24px}
        .pd-related-grid{grid-template-columns:1fr 1fr;gap:16px}
    }

    /* reviews */
    .pd-rating-summary{display:flex;align-items:center;gap:8px;text-decoration:none;color:#555;font-size:.85rem;margin-bottom:14px}
    .pd-stars{color:#d4a531;font-size:1rem;letter-spacing:1px}
    .pd-reviews{max-width:1200px;margin:0 auto 90px;padding:0 40px}
    .pd-reviews h2{font-size:1.5rem;font-weight:800;margin-bottom:24px}
    .pd-reviews-layout{display:grid;grid-template-columns:1fr 1.4fr;gap:48px;align-items:start}
    .pdr-summary{background:var(--bg-soft);border-radius:20px;padding:28px}
    .pdr-avg{font-size:2.6rem;font-weight:800}
    .pdr-summary .pd-stars{font-size:1.3rem}
    .pdr-count{color:#777;font-size:.85rem;margin-top:6px}
    .pdr-list{display:flex;flex-direction:column;gap:20px}
    .pdr-item{border-bottom:1px solid var(--line);padding-bottom:18px}
    .pdr-item .pd-stars{font-size:.9rem}
    .pdr-name{font-weight:700;font-size:.92rem;margin-top:6px}
    .pdr-date{color:#999;font-size:.78rem;margin-left:8px;font-weight:400}
    .pdr-comment{font-size:.9rem;color:#444;line-height:1.6;margin-top:6px}
    .pdr-empty{color:#888;font-size:.9rem}
    .pdr-form{margin-top:24px;background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px}
    .pdr-form h3{font-size:1rem;font-weight:700;margin-bottom:14px}
    .pdr-star-input{display:flex;gap:6px;margin-bottom:16px;font-size:1.6rem}
    .pdr-star-input button{background:none;border:none;cursor:pointer;color:#ddd;padding:0;line-height:1;transition:color .1s}
    .pdr-star-input button.active{color:#d4a531}
    .pdr-form textarea{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:14px;font-family:var(--font);resize:vertical;min-height:90px;margin-bottom:14px}
    .pdr-form textarea:focus{outline:none;border-color:var(--gold)}
    .pdr-status{background:#ecfdf5;color:#166534;border:1px solid #a7f3d0;padding:10px 16px;border-radius:12px;font-size:.85rem;margin-bottom:16px}
    .pdr-errors{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;padding:10px 16px;border-radius:12px;font-size:.85rem;margin-bottom:16px}
    .pdr-login-note{font-size:.88rem;color:#666}
    .pdr-login-note a{color:var(--gold);font-weight:700;text-decoration:none}

    @media(max-width:850px){
        .pd-reviews{padding:0 24px}
        .pd-reviews-layout{grid-template-columns:1fr;gap:28px}
    }
</style>
@endpush

@section('content')

<div class="pd-wrap">
    <div class="pd-crumbs">
        <a href="{{ url('/') }}">Home</a>
        <span>/</span>
        @if($cat)<a href="{{ $catUrl }}">{{ $cat }}</a><span>/</span>@endif
        <span class="cur">{{ $product->title }}</span>
    </div>

    <div class="pd-grid">
        <div class="pd-gallery">
            <div class="pd-main">
                <img id="pdMainImg" src="{{ $imgUrl($gallery[0]) }}" alt="{{ $product->alt_text ?? $product->title }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/800x800/eee/aaa?text=No+Image'">
                @if(count($gallery) > 1)
                    <button type="button" class="pd-nav prev" id="pdPrev" aria-label="Previous image">‹</button>
                    <button type="button" class="pd-nav next" id="pdNext" aria-label="Next image">›</button>
                    <div class="pd-counter"><span id="pdCounterCur">1</span> / {{ count($gallery) }}</div>
                @endif
            </div>
            @if(count($gallery) > 1)
                <div class="pd-thumbs">
                    @foreach($gallery as $i => $g)
                        <div class="pd-thumb {{ $i === 0 ? 'active' : '' }}" data-full="{{ $imgUrl($g) }}">
                            <img src="{{ $imgUrl($g) }}" alt="View {{ $i + 1 }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/120x120/eee/aaa?text=IC'">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="pd-info">
            @if($cat)<div class="pd-cat">{{ $cat }}</div>@endif
            <h1 class="pd-title">{{ $product->title }}</h1>
            @if($detailBase === 'product')
                <a href="#pdReviews" class="pd-rating-summary">
                    <span class="pd-stars">{!! str_repeat('★', round($avgRating ?? 0)) . str_repeat('☆', 5 - round($avgRating ?? 0)) !!}</span>
                    @if($reviewCount)
                        <span>{{ $avgRating }} ({{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})</span>
                    @else
                        <span>No reviews yet</span>
                    @endif
                </a>
            @endif
            @if($onSale)
                <div class="pd-price-row">
                    <div class="pd-price">₱{{ number_format($effectivePrice, 0) }}</div>
                    <span class="pd-price-orig">₱{{ number_format((float) $product->price, 0) }}</span>
                    <span class="pd-save-badge">Save {{ $salePct }}%</span>
                </div>
            @else
                <div class="pd-price">{{ $priceLabel }}</div>
            @endif

            @if($outOfStock)
                <div class="pd-stock-msg pd-stock-out">Out of Stock</div>
            @elseif($stockQty !== null && $stockQty <= 5)
                <div class="pd-stock-msg pd-stock-low">Only {{ $stockQty }} left in stock!</div>
            @endif

            @if(!empty($product->description))
                <div class="pd-desc">{{ $product->description }}</div>
            @endif

            <div class="pd-meta">
                @if($product->product_code)<div>Item code: <b>{{ $product->product_code }}</b></div>@endif
                <div style="margin-top:6px">Made to order · Quality-checked · Ships nationwide &amp; international</div>
            </div>

            @if($hasPrice && !$inquireOnly)
                <div class="pd-buy">
                    @if($outOfStock)
                        <button class="btn-primary" disabled>Out of Stock</button>
                    @else
                        <div class="qty-stepper">
                            <button type="button" id="qtyMinus" aria-label="Decrease">−</button>
                            <input type="number" id="pdQty" value="1" min="1" @if($stockQty !== null) max="{{ $stockQty }}" @endif inputmode="numeric">
                            <button type="button" id="qtyPlus" aria-label="Increase">+</button>
                        </div>
                        <button class="btn-primary" id="addToCartBtn"
                                data-id="{{ $product->id }}"
                                data-title="{{ $product->title }}"
                                data-price="{{ $effectivePrice }}"
                                data-image="{{ $imgUrl($gallery[0]) }}">Add to Cart</button>
                    @endif
                </div>
            @endif

            @if($inquireOnly)
                <p style="font-size:.88rem;color:#777;margin-bottom:16px">This is a limited collaboration piece — message us to check availability and place your order.</p>
            @endif

            <div class="pd-actions">
                <button class="btn-outline" id="pdWishlistBtn"
                    data-id="{{ $product->id }}"
                    data-title="{{ $product->title }}"
                    data-price="{{ $product->price ?? '' }}"
                    data-image="{{ $imgUrl($gallery[0]) }}"
                    style="cursor:pointer">🤍 Save to Wishlist</button>
                <a class="{{ $inquireOnly ? 'btn-primary' : 'btn-outline' }}" href="mailto:sales@imprintcustoms.ph?subject={{ $subject }}">{{ $inquireOnly ? 'Inquire to Order' : 'Inquire About This Item' }}</a>
                <a class="btn-gold" href="{{ url('/customize') }}">Customize Your Own</a>
            </div>

            <p class="pd-note">
                Questions? Call or Viber <a href="tel:+639171336688">0917-133-6688</a>
                or message us on <a href="https://www.facebook.com/imprintcustomsph" target="_blank">Facebook</a>.
            </p>

            <div class="pd-tabs">
                <div class="pd-tab-item">
                    <div class="pd-tab-head">Shipping & Delivery <span class="pd-tab-tog">+</span></div>
                    <div class="pd-tab-body">
                        <p style="margin:10px 0 6px"><strong>Metro Manila:</strong> Lalamove (same-day / next-day)</p>
                        <p style="margin:0 0 6px"><strong>Provincial:</strong> LBC or J&T (3–5 business days)</p>
                        <p style="margin:0 0 6px"><strong>International:</strong> DHL (7–14 business days)</p>
                        <p style="margin:0">Shipping fee is calculated based on weight and location. Our team will confirm the exact fee before payment.</p>
                    </div>
                </div>
                <div class="pd-tab-item">
                    <div class="pd-tab-head">Size Guide <span class="pd-tab-tog">+</span></div>
                    <div class="pd-tab-body">
                        <table class="pd-size-table">
                            <thead><tr><th>Size</th><th>Width (in)</th><th>Length (in)</th></tr></thead>
                            <tbody>
                                <tr><td>XS</td><td>18</td><td>25.5</td></tr>
                                <tr><td>S</td><td>19</td><td>26.5</td></tr>
                                <tr><td>M</td><td>20</td><td>27.5</td></tr>
                                <tr><td>L</td><td>21.5</td><td>28.5</td></tr>
                                <tr><td>XL</td><td>22</td><td>29</td></tr>
                                <tr><td>2XL</td><td>23</td><td>29.5</td></tr>
                            </tbody>
                        </table>
                        <p class="pd-size-note">Standard cotton tee measurements (garment laid flat). For jerseys, longsleeves, hoodies &amp; more, see the full <a href="{{ url('/sizechart') }}">Size Chart</a>.</p>
                    </div>
                </div>
                <div class="pd-tab-item">
                    <div class="pd-tab-head">Returns & Exchanges <span class="pd-tab-tog">+</span></div>
                    <div class="pd-tab-body">
                        <p style="margin:10px 0 6px">We accept returns/exchanges for manufacturing defects within 7 days of delivery. Items must be unworn and unwashed.</p>
                        <p style="margin:0">Contact us at <a href="mailto:sales@imprintcustoms.ph" style="color:var(--gold);font-weight:600">sales@imprintcustoms.ph</a> with your order number and photos of the issue.</p>
                    </div>
                </div>
            </div>

            <div class="pd-share">
                <span class="pd-share-label">Share</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/product/'.$product->id)) }}" target="_blank" title="Share on Facebook">f</a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($product->title.' — Imprint Customs') }}&url={{ urlencode(url('/product/'.$product->id)) }}" target="_blank" title="Share on X">X</a>
                <a href="#" id="copyLinkBtn" title="Copy link">&#128279;</a>
            </div>
        </div>
    </div>
</div>

@if($detailBase === 'product')
<div class="pd-reviews" id="pdReviews">
    <h2>Customer Reviews</h2>
    <div class="pd-reviews-layout">
        <div class="pdr-summary">
            <div class="pdr-avg">{{ $avgRating ?? '—' }}</div>
            <div class="pd-stars">{!! str_repeat('★', round($avgRating ?? 0)) . str_repeat('☆', 5 - round($avgRating ?? 0)) !!}</div>
            <div class="pdr-count">Based on {{ $reviewCount }} {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}</div>

            @if (session('status') === 'review-submitted')
                <div class="pdr-status" style="margin-top:18px">Thanks! Your review has been posted.</div>
            @endif

            @if ($errors->any())
                <div class="pdr-errors" style="margin-top:18px">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @auth
                @if ($userReview)
                    <p class="pdr-login-note" style="margin-top:18px">You've already reviewed this product. Thanks for sharing your feedback!</p>
                @else
                    <form class="pdr-form" method="POST" action="{{ route('reviews.store', $product->id) }}">
                        @csrf
                        <h3>Write a Review</h3>
                        <input type="hidden" name="rating" id="pdrRatingInput" value="0">
                        <div class="pdr-star-input" id="pdrStarInput">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" data-star="{{ $i }}">★</button>
                            @endfor
                        </div>
                        <textarea name="comment" placeholder="Share your thoughts about this product (optional)">{{ old('comment') }}</textarea>
                        <button type="submit" class="btn-primary">Submit Review</button>
                    </form>
                @endif
            @else
                <p class="pdr-login-note" style="margin-top:18px"><a href="{{ route('login') }}">Log in</a> to write a review.</p>
            @endauth
        </div>

        <div class="pdr-list">
            @forelse ($reviews as $rev)
                <div class="pdr-item">
                    <div class="pd-stars">{!! str_repeat('★', $rev->rating) . str_repeat('☆', 5 - $rev->rating) !!}</div>
                    <div class="pdr-name">{{ $rev->reviewer_name }}<span class="pdr-date">{{ \Illuminate\Support\Carbon::parse($rev->created_at)->format('M d, Y') }}</span></div>
                    @if ($rev->comment)
                        <div class="pdr-comment">{{ $rev->comment }}</div>
                    @endif
                </div>
            @empty
                <p class="pdr-empty">No reviews yet — be the first to share your thoughts!</p>
            @endforelse
        </div>
    </div>
</div>
@endif

@if($hasPrice && !$inquireOnly)
<div class="pd-sticky-bar" id="pdStickyBar">
    <div class="pd-sticky-inner">
        <img class="sticky-thumb" src="{{ $imgUrl($gallery[0]) }}" alt="" onerror="this.style.display='none'">
        <div class="sticky-info">
            <div class="sticky-title">{{ $product->title }}</div>
            <div class="sticky-price">{{ $priceLabel }}</div>
        </div>
        @if($outOfStock)
            <button class="btn-primary" disabled>Out of Stock</button>
        @else
            <button class="btn-primary" id="stickyAddBtn"
                    data-id="{{ $product->id }}"
                    data-title="{{ $product->title }}"
                    data-price="{{ $effectivePrice }}"
                    data-image="{{ $imgUrl($gallery[0]) }}">Add to Cart</button>
        @endif
    </div>
</div>
@endif

@if($related->isNotEmpty())
<div class="pd-related">
    <h2>You May Also Like</h2>
    <div class="pd-related-grid">
        @foreach($related as $r)
            <a href="{{ url('/'.$detailBase.'/'.$r->id) }}" class="rel-card">
                <img class="rel-img" src="{{ $imgUrl($r->image_url_default) }}" alt="{{ $r->title }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/400x400/eee/aaa?text=No+Image'">
                <div class="rel-info">
                    <div class="rel-title">{{ $r->title }}</div>
                    <div class="rel-price">{{ ($r->price && (float)$r->price > 0) ? '₱'.number_format((float)$r->price, 0) : 'Inquire' }}</div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif

<!-- Recently Viewed -->
<div class="pd-related" id="recentlyViewed" style="display:none">
    <h2>Recently Viewed</h2>
    <div class="pd-related-grid" id="recentlyViewedGrid"></div>
</div>

@endsection

@push('scripts')
<script>
// Track recently viewed products
(function(){
    const KEY = 'ic_recently_viewed';
    const MAX = 8;
    try {
        let items = JSON.parse(localStorage.getItem(KEY)) || [];
        const current = {
            id: '{{ $product->id }}',
            title: {!! json_encode($product->title) !!},
            price: '{{ $priceLabel }}',
            image: '{{ $imgUrl($gallery[0]) }}'
        };
        items = items.filter(i => String(i.id) !== String(current.id));
        items.unshift(current);
        if (items.length > MAX) items = items.slice(0, MAX);
        localStorage.setItem(KEY, JSON.stringify(items));
    } catch(e){}
})();

(function(){
    const main = document.getElementById('pdMainImg');
    const mainWrap = main ? main.closest('.pd-main') : null;

    // Thumbnail + arrow gallery (index-based so thumbs, arrows and keyboard stay in sync)
    const thumbs = Array.from(document.querySelectorAll('.pd-thumb'));
    const counterEl = document.getElementById('pdCounterCur');
    let galleryIdx = 0;
    function showImage(i){
        if (!thumbs.length) return;
        galleryIdx = (i + thumbs.length) % thumbs.length; // wrap around
        const t = thumbs[galleryIdx];
        main.src = t.getAttribute('data-full');
        thumbs.forEach(x => x.classList.remove('active'));
        t.classList.add('active');
        if (counterEl) counterEl.textContent = galleryIdx + 1;
        if (mainWrap) mainWrap.classList.remove('zoomed');
    }
    thumbs.forEach((t, i) => t.addEventListener('click', () => showImage(i)));

    const prevBtn = document.getElementById('pdPrev');
    const nextBtn = document.getElementById('pdNext');
    if (prevBtn) prevBtn.addEventListener('click', e => { e.stopPropagation(); showImage(galleryIdx - 1); });
    if (nextBtn) nextBtn.addEventListener('click', e => { e.stopPropagation(); showImage(galleryIdx + 1); });
    if (thumbs.length > 1) {
        document.addEventListener('keydown', e => {
            if (e.target.matches('input, textarea')) return;
            if (e.key === 'ArrowLeft') showImage(galleryIdx - 1);
            else if (e.key === 'ArrowRight') showImage(galleryIdx + 1);
        });
    }

    // Image zoom on click
    if (mainWrap) {
        mainWrap.addEventListener('click', () => mainWrap.classList.toggle('zoomed'));
        mainWrap.addEventListener('mousemove', e => {
            if (!mainWrap.classList.contains('zoomed')) return;
            const rect = mainWrap.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            main.style.transformOrigin = x + '% ' + y + '%';
        });
        mainWrap.addEventListener('mouseleave', () => {
            mainWrap.classList.remove('zoomed');
            main.style.transformOrigin = 'center center';
        });
    }

    // Quantity stepper + Add to Cart
    const qtyInput = document.getElementById('pdQty');
    const minus = document.getElementById('qtyMinus');
    const plus = document.getElementById('qtyPlus');
    const addBtn = document.getElementById('addToCartBtn');
    if (qtyInput && minus && plus) {
        const maxQty = qtyInput.getAttribute('max') ? parseInt(qtyInput.getAttribute('max')) : Infinity;
        const clamp = v => Math.min(maxQty, Math.max(1, v));
        minus.addEventListener('click', () => { qtyInput.value = clamp((parseInt(qtyInput.value)||1) - 1); });
        plus.addEventListener('click', () => { qtyInput.value = clamp((parseInt(qtyInput.value)||1) + 1); });
        qtyInput.addEventListener('change', () => { qtyInput.value = clamp(parseInt(qtyInput.value)||1); });
    }
    if (addBtn && window.ICCart) {
        addBtn.addEventListener('click', () => {
            window.ICCart.add({
                id: addBtn.dataset.id,
                title: addBtn.dataset.title,
                price: addBtn.dataset.price,
                image: addBtn.dataset.image
            }, parseInt(qtyInput.value) || 1);
            if (window.showCartToast) window.showCartToast(addBtn.dataset.title);
            const orig = addBtn.textContent;
            addBtn.textContent = 'Added ✓';
            addBtn.classList.add('added');
            setTimeout(() => { addBtn.textContent = orig; addBtn.classList.remove('added'); }, 1400);
        });
    }

    // Sticky mobile add-to-cart bar
    const stickyBar = document.getElementById('pdStickyBar');
    const stickyBtn = document.getElementById('stickyAddBtn');
    if (stickyBar && addBtn) {
        const observer = new IntersectionObserver(entries => {
            stickyBar.style.display = entries[0].isIntersecting ? 'none' : 'flex';
        }, { threshold: 0 });
        observer.observe(addBtn.closest('.pd-buy'));
    }
    if (stickyBtn && window.ICCart) {
        stickyBtn.addEventListener('click', () => {
            window.ICCart.add({
                id: stickyBtn.dataset.id,
                title: stickyBtn.dataset.title,
                price: stickyBtn.dataset.price,
                image: stickyBtn.dataset.image
            }, 1);
            if (window.showCartToast) window.showCartToast(stickyBtn.dataset.title);
            const orig = stickyBtn.textContent;
            stickyBtn.textContent = 'Added ✓';
            stickyBtn.classList.add('added');
            setTimeout(() => { stickyBtn.textContent = orig; stickyBtn.classList.remove('added'); }, 1400);
        });
    }

    // Info tabs accordion
    document.querySelectorAll('.pd-tab-head').forEach(h => {
        h.addEventListener('click', () => {
            const item = h.closest('.pd-tab-item');
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.pd-tab-item.open').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });

    // Copy link button
    const copyBtn = document.getElementById('copyLinkBtn');
    if (copyBtn) {
        copyBtn.addEventListener('click', e => {
            e.preventDefault();
            navigator.clipboard.writeText(window.location.href).then(() => {
                copyBtn.textContent = '✓';
                setTimeout(() => { copyBtn.textContent = '🔗'; }, 1500);
            });
        });
    }

    // Wishlist button on product detail
    const wlBtn = document.getElementById('pdWishlistBtn');
    if (wlBtn && window.ICWishlist) {
        const isWished = window.ICWishlist.has(wlBtn.dataset.id);
        if (isWished) { wlBtn.innerHTML = '❤️ Saved to Wishlist'; wlBtn.style.borderColor = '#e53e3e'; wlBtn.style.color = '#e53e3e'; }
        wlBtn.addEventListener('click', () => {
            const added = window.ICWishlist.toggle({id:wlBtn.dataset.id, title:wlBtn.dataset.title, price:wlBtn.dataset.price, image:wlBtn.dataset.image});
            wlBtn.innerHTML = added ? '❤️ Saved to Wishlist' : '🤍 Save to Wishlist';
            wlBtn.style.borderColor = added ? '#e53e3e' : '';
            wlBtn.style.color = added ? '#e53e3e' : '';
            window.showCartToast(added ? 'Added to wishlist' : 'Removed from wishlist');
        });
    }

    // Render recently viewed
    try {
        const items = JSON.parse(localStorage.getItem('ic_recently_viewed')) || [];
        const currentId = '{{ $product->id }}';
        const others = items.filter(i => String(i.id) !== currentId).slice(0, 4);
        if (others.length > 1) {
            const wrap = document.getElementById('recentlyViewed');
            const grid = document.getElementById('recentlyViewedGrid');
            const esc = s => !s ? '' : String(s).replace(/[&<>"]/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));
            grid.innerHTML = others.map(i => `
                <a href="/product/${i.id}" class="rel-card">
                    <img class="rel-img" src="${i.image}" alt="${esc(i.title)}" onerror="this.src='https://placehold.co/400x400/eee/aaa?text=IC'">
                    <div class="rel-info"><div class="rel-title">${esc(i.title)}</div><div class="rel-price">${esc(i.price)}</div></div>
                </a>`).join('');
            wrap.style.display = 'block';
        }
    } catch(e){}

    // Star rating input for the review form
    const starWrap = document.getElementById('pdrStarInput');
    const ratingInput = document.getElementById('pdrRatingInput');
    if (starWrap && ratingInput) {
        const stars = Array.from(starWrap.querySelectorAll('button'));
        function paint(n){ stars.forEach(s => s.classList.toggle('active', Number(s.dataset.star) <= n)); }
        stars.forEach(s => {
            s.addEventListener('mouseenter', () => paint(Number(s.dataset.star)));
            s.addEventListener('click', () => { ratingInput.value = s.dataset.star; paint(Number(s.dataset.star)); });
        });
        starWrap.addEventListener('mouseleave', () => paint(Number(ratingInput.value) || 0));
        starWrap.closest('form').addEventListener('submit', e => {
            if (!Number(ratingInput.value)) {
                e.preventDefault();
                alert('Please select a star rating before submitting.');
            }
        });
    }
})();
</script>
@endpush
