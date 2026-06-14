<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customize Your Jacket — Imprint Customs</title>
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

        /* PAGE INTRO */
        .intro{background:#0a0a0a;color:#fff;padding:46px 40px 40px;text-align:center}
        .intro .eyebrow{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#a57c4c;font-weight:700;margin-bottom:12px}
        .intro h1{font-size:2.5rem;font-weight:900;letter-spacing:-.02em}
        .intro h1 span{color:#a57c4c}
        .intro p{color:rgba(255,255,255,.6);margin-top:12px;font-size:1rem;max-width:620px;margin-left:auto;margin-right:auto}

        /* DESIGNER LAYOUT */
        .designer{max-width:1240px;margin:46px auto 80px;padding:0 32px;display:grid;grid-template-columns:1fr 380px;gap:40px;align-items:start}

        /* PREVIEW STAGE */
        .stage-wrap{position:sticky;top:96px}
        .stage{position:relative;background:#ece9e2;border-radius:24px;overflow:hidden;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;box-shadow:0 20px 50px rgba(0,0,0,.08)}
        .stage img.garment{width:100%;height:100%;object-fit:contain;display:block;user-select:none;-webkit-user-drag:none}
        /* text overlay layer */
        .print{position:absolute;text-align:center;line-height:1;white-space:nowrap;pointer-events:none;font-weight:800;letter-spacing:.02em;text-transform:uppercase;text-shadow:0 1px 2px rgba(0,0,0,.25);transition:all .15s ease}
        #nameText{font-size:clamp(14px,3.4vw,34px)}
        #numberText{font-weight:900;font-size:clamp(40px,12vw,140px);letter-spacing:0}
        .view-toggle{display:flex;gap:8px;justify-content:center;margin-top:16px}
        .view-toggle button{flex:1;max-width:160px;padding:11px 0;border:1px solid #ddd;background:#fff;border-radius:30px;font-weight:700;font-size:13px;letter-spacing:.5px;text-transform:uppercase;cursor:pointer;transition:all .18s}
        .view-toggle button.active{background:#0a0a0a;color:#fff;border-color:#0a0a0a}
        .stage-hint{text-align:center;color:#999;font-size:.78rem;margin-top:10px}

        /* CONTROLS PANEL */
        .panel{background:#fff;border:1px solid #ececec;border-radius:22px;padding:26px 24px;box-shadow:0 14px 34px rgba(0,0,0,.05)}
        .panel h2{font-size:1.25rem;font-weight:800;margin-bottom:4px}
        .panel .sub{color:#777;font-size:.85rem;margin-bottom:22px}
        .field{margin-bottom:20px}
        .field label{display:block;font-size:.72rem;letter-spacing:1.5px;text-transform:uppercase;font-weight:700;color:#555;margin-bottom:8px}
        .field input[type=text]{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:12px;font-size:15px;transition:border-color .18s}
        .field input[type=text]:focus{outline:none;border-color:#a57c4c}
        .row{display:flex;gap:12px}
        .row .field{flex:1}
        select{width:100%;padding:11px 12px;border:1px solid #ddd;border-radius:12px;font-size:14px;background:#fff;cursor:pointer}
        select:focus{outline:none;border-color:#a57c4c}
        .swatches{display:flex;gap:10px;flex-wrap:wrap}
        .swatch{width:30px;height:30px;border-radius:50%;cursor:pointer;border:2px solid #ddd;transition:transform .12s}
        .swatch:hover{transform:scale(1.12)}
        .swatch.active{border-color:#a57c4c;box-shadow:0 0 0 3px rgba(165,124,76,.25)}
        .seg{display:flex;border:1px solid #ddd;border-radius:12px;overflow:hidden}
        .seg button{flex:1;padding:10px 0;background:#fff;border:none;font-size:13px;font-weight:600;cursor:pointer;color:#555;transition:all .15s}
        .seg button.active{background:#0a0a0a;color:#fff}
        .divider{height:1px;background:#eee;margin:22px 0}
        .btn-gold{display:block;width:100%;text-align:center;background:#a57c4c;color:#fff;text-decoration:none;padding:15px;border:none;border-radius:14px;font-weight:700;font-size:15px;cursor:pointer;transition:all .2s}
        .btn-gold:hover{background:#8a6538}
        .btn-ghost{display:block;width:100%;text-align:center;background:#fff;color:#111;padding:13px;border:1px solid #ddd;border-radius:14px;font-weight:600;font-size:14px;cursor:pointer;margin-top:10px;transition:all .2s;text-decoration:none}
        .btn-ghost:hover{border-color:#999}
        .note{font-size:.78rem;color:#999;line-height:1.5;margin-top:14px;text-align:center}

        .footer{background:#0a0a0a;color:#fff;padding:48px 40px 28px;border-top:1px solid rgba(255,255,255,.06);text-align:center}
        .footer p{font-size:.82rem;color:#777}
        .footer a{color:#a57c4c;text-decoration:none}

        @media(max-width:980px){
            .designer{grid-template-columns:1fr;gap:28px}
            .stage-wrap{position:static}
            .nav{display:none}.burger{display:block}
        }
        @media(max-width:550px){
            .intro h1{font-size:1.9rem}
            .designer{padding:0 18px}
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
            <a href="{{ url('/customized') }}" class="nav-active">Customized Merch</a>
            <a href="{{ url('/collaboration') }}">Collaboration</a>
            <a href="{{ url('/about') }}">About</a>
        </nav>
        <div class="burger">☰</div>
        <div class="icons">
            <a href="{{ url('/customized') }}">← Back</a>
        </div>
    </div>
</header>

<div class="intro">
    <div class="eyebrow">Design Studio</div>
    <h1>Customize Your <span>Jacket</span></h1>
    <p>Add a name or number, pick your placement and style, and preview it live. When you're happy, send us your design for a free quote.</p>
</div>

<div class="designer">
    <!-- LIVE PREVIEW -->
    <div class="stage-wrap">
        <div class="stage" id="stage">
            <img class="garment" id="garmentImg"
                 src="{{ asset('jacket-front.png') }}"
                 data-front="{{ asset('jacket-front.png') }}"
                 data-back="{{ asset('jacket-back.png') }}"
                 alt="Jacket preview"
                 onerror="this.onerror=null;this.src='https://placehold.co/800x800/2b2b2b/2b2b2b?text=';">
            <div class="print" id="numberText"></div>
            <div class="print" id="nameText"></div>
        </div>
        <div class="view-toggle">
            <button data-view="front" class="active">Front</button>
            <button data-view="back">Back</button>
        </div>
        <div class="stage-hint">Preview is for visualization. Final placement is confirmed on your pre-production sample.</div>
    </div>

    <!-- CONTROLS -->
    <div class="panel">
        <h2>Your Design</h2>
        <div class="sub">Personalize the jacket below.</div>

        <div class="field">
            <label>Name / Text</label>
            <input type="text" id="nameInput" maxlength="18" placeholder="e.g. RIVERA" autocomplete="off">
        </div>

        <div class="field">
            <label>Number</label>
            <input type="text" id="numberInput" maxlength="3" placeholder="e.g. 23" inputmode="numeric" autocomplete="off">
        </div>

        <div class="field">
            <label>Placement</label>
            <select id="placementSelect">
                <option value="back-name-top">Back — name top, number center</option>
                <option value="back-number-only">Back — big number only</option>
                <option value="back-name-only">Back — name only</option>
                <option value="chest-left">Front — left chest</option>
            </select>
        </div>

        <div class="row">
            <div class="field">
                <label>Font</label>
                <select id="fontSelect">
                    <option value="'Arial Black',Arial,sans-serif">Bold Block</option>
                    <option value="'Georgia',serif">Classic Serif</option>
                    <option value="'Courier New',monospace">Stencil Mono</option>
                    <option value="'Impact','Arial Black',sans-serif">Varsity Impact</option>
                </select>
            </div>
        </div>

        <div class="field">
            <label>Print Color</label>
            <div class="swatches" id="swatches">
                <span class="swatch active" data-color="#ffffff" style="background:#ffffff"></span>
                <span class="swatch" data-color="#a57c4c" style="background:#a57c4c"></span>
                <span class="swatch" data-color="#e0b53b" style="background:#e0b53b"></span>
                <span class="swatch" data-color="#d94141" style="background:#d94141"></span>
                <span class="swatch" data-color="#4a8fe0" style="background:#4a8fe0"></span>
                <span class="swatch" data-color="#111111" style="background:#111111"></span>
            </div>
        </div>

        <div class="field">
            <label>Print Method</label>
            <div class="seg" id="methodSeg">
                <button class="active" data-method="Embroidery">Embroidery</button>
                <button data-method="Heat Transfer (DTF)">Heat Transfer</button>
                <button data-method="Screen Print">Screen Print</button>
            </div>
        </div>

        <div class="divider"></div>

        <button class="btn-gold" id="quoteBtn">Send Design for a Quote</button>
        <a class="btn-ghost" id="resetBtn">Reset Design</a>
        <p class="note">No payment yet — this sends your specs to our team. We'll reply with pricing and a digital mock-up.</p>
    </div>
</div>

<footer class="footer">
    <p>© {{ date('Y') }} Imprint Customs · Antipolo City · <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a> · <a href="tel:+639171336688">0917-133-6688</a></p>
</footer>

<script>
(function(){
    const img       = document.getElementById('garmentImg');
    const nameEl     = document.getElementById('nameText');
    const numEl      = document.getElementById('numberText');
    const nameInput  = document.getElementById('nameInput');
    const numInput   = document.getElementById('numberInput');
    const placement  = document.getElementById('placementSelect');
    const fontSel    = document.getElementById('fontSelect');

    let state = {
        view: 'front',
        color: '#ffffff',
        method: 'Embroidery'
    };

    // Position presets: {nameTop, numTop} as % of stage; visibility per element
    // Coordinates are tuned to sit on the garment area for front/back views.
    const layouts = {
        'back-name-top':    { view:'back',  name:{show:true,  top:30, size:'clamp(14px,3.4vw,32px)'}, num:{show:true,  top:52, size:'clamp(40px,12vw,140px)'} },
        'back-number-only': { view:'back',  name:{show:false}, num:{show:true,  top:45, size:'clamp(48px,15vw,170px)'} },
        'back-name-only':   { view:'back',  name:{show:true,  top:42, size:'clamp(18px,5vw,52px)'}, num:{show:false} },
        'chest-left':       { view:'front', name:{show:true,  top:40, left:36, size:'clamp(10px,1.8vw,18px)'}, num:{show:false} }
    };

    function applyView(view){
        state.view = view;
        img.src = view === 'back' ? img.dataset.back : img.dataset.front;
        document.querySelectorAll('.view-toggle button').forEach(b=>
            b.classList.toggle('active', b.dataset.view === view));
    }

    function render(){
        const L = layouts[placement.value];
        // switch garment view to match the chosen placement
        if (L.view !== state.view) applyView(L.view);

        const font = fontSel.value;

        // NAME
        if (L.name.show && nameInput.value.trim()){
            nameEl.textContent = nameInput.value.trim();
            nameEl.style.display = 'block';
            nameEl.style.top  = L.name.top + '%';
            nameEl.style.left = (L.name.left ?? 50) + '%';
            nameEl.style.transform = 'translate(-50%,-50%)';
            nameEl.style.fontSize = L.name.size;
            nameEl.style.color = state.color;
            nameEl.style.fontFamily = font;
        } else { nameEl.style.display = 'none'; }

        // NUMBER
        if (L.num.show && numInput.value.trim()){
            numEl.textContent = numInput.value.trim();
            numEl.style.display = 'block';
            numEl.style.top  = L.num.top + '%';
            numEl.style.left = '50%';
            numEl.style.transform = 'translate(-50%,-50%)';
            numEl.style.fontSize = L.num.size;
            numEl.style.color = state.color;
            numEl.style.fontFamily = font;
        } else { numEl.style.display = 'none'; }
    }

    // Inputs
    [nameInput, numInput].forEach(el => el.addEventListener('input', render));
    placement.addEventListener('change', render);
    fontSel.addEventListener('change', render);

    // Manual view toggle
    document.querySelectorAll('.view-toggle button').forEach(b=>
        b.addEventListener('click', ()=>{ applyView(b.dataset.view); }));

    // Color swatches
    document.getElementById('swatches').addEventListener('click', e=>{
        const sw = e.target.closest('.swatch'); if(!sw) return;
        document.querySelectorAll('.swatch').forEach(s=>s.classList.remove('active'));
        sw.classList.add('active');
        state.color = sw.dataset.color;
        render();
    });

    // Print method
    document.getElementById('methodSeg').addEventListener('click', e=>{
        const btn = e.target.closest('button'); if(!btn) return;
        document.querySelectorAll('#methodSeg button').forEach(b=>b.classList.remove('active'));
        btn.classList.add('active');
        state.method = btn.dataset.method;
    });

    // Reset
    document.getElementById('resetBtn').addEventListener('click', ()=>{
        nameInput.value=''; numInput.value=''; placement.value='back-name-top';
        fontSel.selectedIndex=0; state.color='#ffffff'; state.method='Embroidery';
        document.querySelectorAll('.swatch').forEach((s,i)=>s.classList.toggle('active', i===0));
        document.querySelectorAll('#methodSeg button').forEach((b,i)=>b.classList.toggle('active', i===0));
        render();
    });

    // Send for quote (mailto with full spec)
    document.getElementById('quoteBtn').addEventListener('click', ()=>{
        const fontLabel = fontSel.options[fontSel.selectedIndex].text;
        const placeLabel = placement.options[placement.selectedIndex].text;
        const lines = [
            'Hi Imprint Customs, I designed a custom jacket and would like a quote.',
            '',
            'Product: Custom Jacket',
            'Name / Text: ' + (nameInput.value.trim() || '—'),
            'Number: ' + (numInput.value.trim() || '—'),
            'Placement: ' + placeLabel,
            'Font: ' + fontLabel,
            'Print Color: ' + state.color,
            'Print Method: ' + state.method,
            '',
            'Please send pricing and a digital mock-up. Thank you!'
        ].join('\n');
        const subject = 'Custom Jacket Design — ' + (nameInput.value.trim() || numInput.value.trim() || 'Inquiry');
        window.location.href = 'mailto:sales@imprintcustoms.ph?subject=' +
            encodeURIComponent(subject) + '&body=' + encodeURIComponent(lines);
    });

    render();
})();
</script>
</body>
</html>
