@extends('layouts.store')

@section('title', 'Riders — Imprint Customs')

@push('meta')
<meta name="description" content="The Imprint Customs riders wall — real riders in real gear. Tag @imprintcustoms to get featured.">
@endpush

@push('styles')
<style>
    .rw-wrap{max-width:1400px;margin:0 auto 90px;padding:0 40px}

    .rw-strip{display:flex;gap:26px;justify-content:center;flex-wrap:wrap;margin:-18px auto 42px;font-size:.72rem;letter-spacing:2px;text-transform:uppercase;color:#999;font-weight:700}
    .rw-strip span{display:flex;align-items:center;gap:8px}
    .rw-strip b{color:var(--gold)}

    .rw-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
    .rw-item{position:relative;border-radius:18px;overflow:hidden;background:var(--bg-soft);aspect-ratio:1/1;cursor:pointer}
    .rw-item img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .5s ease}
    .rw-item:hover img{transform:scale(1.06)}
    .rw-meta{position:absolute;inset:auto 0 0 0;padding:34px 14px 14px;background:linear-gradient(to top,rgba(0,0,0,.82),transparent);color:#fff;opacity:0;transform:translateY(8px);transition:opacity .25s,transform .25s}
    .rw-item:hover .rw-meta{opacity:1;transform:translateY(0)}
    .rw-name{font-size:.86rem;font-weight:800;line-height:1.2}
    .rw-handle{font-size:.74rem;color:var(--gold);font-weight:700}
    .rw-jersey{font-size:.7rem;color:#ddd;margin-top:3px;text-transform:uppercase;letter-spacing:.6px}

    /* lightbox */
    .rw-box{position:fixed;inset:0;z-index:4000;background:rgba(0,0,0,.9);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;padding:24px;opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s}
    .rw-box.active{opacity:1;visibility:visible}
    .rw-box img{max-width:min(880px,92vw);max-height:82vh;border-radius:16px;display:block}
    .rw-box-cap{position:absolute;left:0;right:0;bottom:26px;text-align:center;color:#fff;font-size:.9rem}
    .rw-box-cap .rw-handle{font-size:.82rem}
    .rw-close{position:absolute;top:18px;right:22px;width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,.12);border:none;color:#fff;font-size:20px;cursor:pointer;transition:background .2s}
    .rw-close:hover{background:rgba(255,255,255,.25)}
    .rw-nav{position:absolute;top:50%;transform:translateY(-50%);width:46px;height:46px;border-radius:50%;background:rgba(255,255,255,.12);border:none;color:#fff;font-size:22px;cursor:pointer;transition:background .2s}
    .rw-nav:hover{background:rgba(255,255,255,.25)}
    .rw-nav.prev{left:20px}.rw-nav.next{right:20px}

    /* empty state */
    .rw-empty{text-align:center;padding:70px 24px;color:#777}
    .rw-empty .em{font-size:46px;margin-bottom:14px}
    .rw-empty h2{font-size:1.3rem;font-weight:800;color:#111;margin-bottom:10px}
    .rw-empty p{max-width:460px;margin:0 auto 22px;line-height:1.7}

    /* submit CTA */
    .rw-cta{margin-top:56px;background:var(--panel);color:#fff;border-radius:24px;padding:44px 32px;text-align:center}
    .rw-cta h2{font-size:1.5rem;font-weight:800;margin-bottom:10px}
    .rw-cta p{color:#bbb;max-width:520px;margin:0 auto 22px;line-height:1.7;font-size:.95rem}
    .rw-tag{color:var(--gold);font-weight:800}

    @media(max-width:1100px){.rw-grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:800px){.rw-wrap{padding:0 24px}.rw-grid{grid-template-columns:repeat(2,1fr);gap:12px}.rw-meta{opacity:1;transform:none;padding:26px 10px 10px}}
    @media(max-width:480px){.rw-nav{display:none}}
</style>
@endpush

@section('content')

<div class="page-hero">
    <h1>Riders</h1>
    <p>Real riders, real roads. The Imprint Customs community out in the wild.</p>
</div>

<div class="rw-wrap">
    <div class="rw-strip">
        <span>🏁 <b>Since 2013</b></span>
        <span>🛵 <b>Antipolo, PH</b></span>
        <span>⚡ Speed · Style · Good Vibes</span>
    </div>

    @if($riders->isEmpty())
        <div class="rw-empty">
            <div class="em">🏍️</div>
            <h2>The wall's just getting started</h2>
            <p>No rider photos up yet. Tag <span class="rw-tag">@imprintcustoms</span> in your shots and you could be the first one here.</p>
            <a href="{{ url('/apparel') }}" class="btn-primary">Shop the Jerseys</a>
        </div>
    @else
        <div class="rw-grid" id="rwGrid">
            @foreach($riders as $i => $r)
                <div class="rw-item" data-index="{{ $i }}"
                     data-full="{{ \Illuminate\Support\Str::startsWith($r->image_path, ['http','/']) ? $r->image_path : '/'.$r->image_path }}"
                     data-name="{{ $r->rider_name }}"
                     data-handle="{{ $r->social_handle }}"
                     data-jersey="{{ $r->jersey }}"
                     data-caption="{{ $r->caption }}">
                    <img src="{{ \Illuminate\Support\Str::startsWith($r->image_path, ['http','/']) ? $r->image_path : '/'.$r->image_path }}"
                         alt="{{ $r->rider_name ? $r->rider_name.' wearing Imprint Customs' : 'Imprint Customs rider' }}"
                         loading="lazy"
                         onerror="this.closest('.rw-item').style.display='none'">
                    @if($r->rider_name || $r->social_handle || $r->jersey)
                        <div class="rw-meta">
                            @if($r->rider_name)<div class="rw-name">{{ $r->rider_name }}</div>@endif
                            @if($r->social_handle)<div class="rw-handle">&#64;{{ $r->social_handle }}</div>@endif
                            @if($r->jersey)<div class="rw-jersey">{{ $r->jersey }}</div>@endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <div class="rw-cta">
        <h2>Get on the wall</h2>
        <p>Post your shot wearing Imprint gear and tag <span class="rw-tag">@imprintcustoms</span> — or send it straight to us. We feature riders here every drop.</p>
        <a href="https://www.instagram.com/imprintcustomsph" target="_blank" class="btn-gold">Tag us on Instagram</a>
        <a href="https://www.facebook.com/messages/t/207056932827392" target="_blank" class="btn-ghost" style="margin-left:8px">Send us a photo</a>
    </div>
</div>

<div class="rw-box" id="rwBox" role="dialog" aria-modal="true" aria-label="Rider photo">
    <button class="rw-close" id="rwClose" aria-label="Close">&#10005;</button>
    <button class="rw-nav prev" id="rwPrev" aria-label="Previous photo">&#8249;</button>
    <img id="rwBoxImg" src="" alt="">
    <button class="rw-nav next" id="rwNext" aria-label="Next photo">&#8250;</button>
    <div class="rw-box-cap" id="rwBoxCap"></div>
</div>

@endsection

@push('scripts')
<script>
(function(){
    const items = Array.from(document.querySelectorAll('.rw-item'));
    if (!items.length) return;

    const box = document.getElementById('rwBox');
    const boxImg = document.getElementById('rwBoxImg');
    const boxCap = document.getElementById('rwBoxCap');
    const esc = s => !s ? '' : String(s).replace(/[&<>"]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));
    let idx = 0;

    function show(i){
        idx = (i + items.length) % items.length;
        const el = items[idx];
        boxImg.src = el.dataset.full;
        boxImg.alt = el.dataset.name ? el.dataset.name + ' wearing Imprint Customs' : 'Imprint Customs rider';
        const bits = [];
        if (el.dataset.name) bits.push(`<strong>${esc(el.dataset.name)}</strong>`);
        if (el.dataset.handle) bits.push(`<span class="rw-handle">@${esc(el.dataset.handle)}</span>`);
        if (el.dataset.jersey) bits.push(esc(el.dataset.jersey));
        if (el.dataset.caption) bits.push(`<div style="color:#bbb;margin-top:4px">${esc(el.dataset.caption)}</div>`);
        boxCap.innerHTML = bits.join(' &middot; ');
    }
    function open(i){ show(i); box.classList.add('active'); document.body.style.overflow='hidden'; }
    function shut(){ box.classList.remove('active'); document.body.style.overflow=''; }

    items.forEach((el, i) => el.addEventListener('click', () => open(i)));
    document.getElementById('rwClose').addEventListener('click', shut);
    document.getElementById('rwPrev').addEventListener('click', e => { e.stopPropagation(); show(idx - 1); });
    document.getElementById('rwNext').addEventListener('click', e => { e.stopPropagation(); show(idx + 1); });
    box.addEventListener('click', e => { if (e.target === box) shut(); });
    document.addEventListener('keydown', e => {
        if (!box.classList.contains('active')) return;
        if (e.key === 'Escape') shut();
        else if (e.key === 'ArrowLeft') show(idx - 1);
        else if (e.key === 'ArrowRight') show(idx + 1);
    });
})();
</script>
@endpush
