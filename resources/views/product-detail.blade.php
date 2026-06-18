@extends('layouts.store')

@section('title', ($product->title ?? 'Product') . ' — Imprint Customs')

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

    $priceLabel = ($product->price && (float) $product->price > 0)
        ? '₱' . number_format((float) $product->price, 0)
        : 'Price upon request';

    $cat = $product->category ?? '';
    $catUrl = \Illuminate\Support\Str::contains(strtolower($cat), 'access') ? url('/accessories') : url('/apparel');
    $subject = rawurlencode('Inquiry: ' . ($product->title ?? 'Product') . ($product->product_code ? ' (' . $product->product_code . ')' : ''));
    $hasPrice = $product->price && (float) $product->price > 0;

    $inquireOnly = $inquireOnly ?? false;   // collab/limited items: inquiry instead of cart
    $detailBase = $detailBase ?? 'product';  // base path for related-item links
    if ($detailBase === 'collaboration') {
        $catUrl = url('/collaboration');
    }
@endphp

@push('meta')
<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ($product->title.' — custom merch by Imprint Customs')), 150) }}">
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $product->title }} — Imprint Customs">
<meta property="og:image" content="{{ \Illuminate\Support\Str::startsWith($gallery[0] ?? '', ['http','/']) ? ($gallery[0] ?? '') : asset($gallery[0] ?? 'logoic.png') }}">
<meta property="og:url" content="{{ url('/product/'.$product->id) }}">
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
            <div class="pd-price">{{ $priceLabel }}</div>

            @if(!empty($product->description))
                <div class="pd-desc">{{ $product->description }}</div>
            @endif

            <div class="pd-meta">
                @if($product->product_code)<div>Item code: <b>{{ $product->product_code }}</b></div>@endif
                <div style="margin-top:6px">Made to order · Quality-checked · Ships nationwide &amp; international</div>
            </div>

            @if($hasPrice && !$inquireOnly)
                <div class="pd-buy">
                    <div class="qty-stepper">
                        <button type="button" id="qtyMinus" aria-label="Decrease">−</button>
                        <input type="number" id="pdQty" value="1" min="1" inputmode="numeric">
                        <button type="button" id="qtyPlus" aria-label="Increase">+</button>
                    </div>
                    <button class="btn-primary" id="addToCartBtn"
                            data-id="{{ $product->id }}"
                            data-title="{{ $product->title }}"
                            data-price="{{ $product->price }}"
                            data-image="{{ $imgUrl($gallery[0]) }}">Add to Cart</button>
                </div>
            @endif

            @if($inquireOnly)
                <p style="font-size:.88rem;color:#777;margin-bottom:16px">This is a limited collaboration piece — message us to check availability and place your order.</p>
            @endif

            <div class="pd-actions">
                <a class="{{ $inquireOnly ? 'btn-primary' : 'btn-outline' }}" href="mailto:sales@imprintcustoms.ph?subject={{ $subject }}">{{ $inquireOnly ? 'Inquire to Order' : 'Inquire About This Item' }}</a>
                <a class="btn-gold" href="{{ url('/customize') }}">Customize Your Own</a>
            </div>

            <p class="pd-note">
                Questions? Call or Viber <a href="tel:+639171336688">0917-133-6688</a>
                or message us on <a href="https://www.facebook.com/imprintcustomsph" target="_blank">Facebook</a>.
            </p>
        </div>
    </div>
</div>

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

@endsection

@push('scripts')
<script>
(function(){
    const main = document.getElementById('pdMainImg');
    document.querySelectorAll('.pd-thumb').forEach(t => {
        t.addEventListener('click', () => {
            document.querySelectorAll('.pd-thumb').forEach(x => x.classList.remove('active'));
            t.classList.add('active');
            main.src = t.getAttribute('data-full');
        });
    });

    // Quantity stepper + Add to Cart
    const qtyInput = document.getElementById('pdQty');
    const minus = document.getElementById('qtyMinus');
    const plus = document.getElementById('qtyPlus');
    const addBtn = document.getElementById('addToCartBtn');
    if (qtyInput && minus && plus) {
        minus.addEventListener('click', () => { qtyInput.value = Math.max(1, (parseInt(qtyInput.value)||1) - 1); });
        plus.addEventListener('click', () => { qtyInput.value = (parseInt(qtyInput.value)||1) + 1; });
        qtyInput.addEventListener('change', () => { qtyInput.value = Math.max(1, parseInt(qtyInput.value)||1); });
    }
    if (addBtn && window.ICCart) {
        addBtn.addEventListener('click', () => {
            window.ICCart.add({
                id: addBtn.dataset.id,
                title: addBtn.dataset.title,
                price: addBtn.dataset.price,
                image: addBtn.dataset.image
            }, parseInt(qtyInput.value) || 1);
            const orig = addBtn.textContent;
            addBtn.textContent = 'Added ✓';
            addBtn.classList.add('added');
            setTimeout(() => { addBtn.textContent = orig; addBtn.classList.remove('added'); }, 1400);
        });
    }
})();
</script>
@endpush
