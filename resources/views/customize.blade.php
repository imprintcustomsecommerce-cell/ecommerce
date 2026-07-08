<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customize Your Merch — Imprint Customs</title>
    <meta name="description" content="Design your own custom jerseys, shirts, polos, and jackets online. Add text, upload artwork, pick your print method, and send it to Imprint Customs for a free quote.">
    <meta name="robots" content="index,follow">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Imprint Customs">
    <meta property="og:title" content="Customize Your Merch — Imprint Customs">
    <meta property="og:description" content="Design your own custom jerseys, shirts, polos, and jackets online, then send it to us for a free quote.">
    <meta property="og:url" content="{{ url('/customize') }}">
    <meta property="og:image" content="{{ asset('RTC01447.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Customize Your Merch — Imprint Customs">
    <meta name="twitter:description" content="Design your own custom merch online, then send it to us for a free quote.">
    <meta name="twitter:image" content="{{ asset('RTC01447.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter','Helvetica Neue',Helvetica,Arial,sans-serif;background:#fff;color:#111;overflow-x:hidden}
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

        .intro{background:#0a0a0a;color:#fff;padding:42px 40px 36px;text-align:center}
        .intro .eyebrow{font-size:.7rem;letter-spacing:3px;text-transform:uppercase;color:#a57c4c;font-weight:700;margin-bottom:12px}
        .intro h1{font-size:2.4rem;font-weight:900;letter-spacing:-.02em}
        .intro h1 span{color:#a57c4c}
        .intro p{color:rgba(255,255,255,.6);margin-top:12px;font-size:1rem;max-width:640px;margin:12px auto 0}

        .designer{max-width:1240px;margin:42px auto 80px;padding:0 32px;display:grid;grid-template-columns:1fr 380px;gap:40px;align-items:start}

        .stage-wrap{position:sticky;top:96px}
        .stage{position:relative;background:#ece9e2;border-radius:24px;overflow:hidden;box-shadow:0 20px 50px rgba(0,0,0,.08);touch-action:none}
        .stage img.garment{width:100%;display:block;user-select:none;-webkit-user-drag:none}
        .print{position:absolute;line-height:1.15;white-space:pre-line;text-align:center;font-weight:800;letter-spacing:.02em;text-transform:uppercase;text-shadow:0 1px 3px rgba(0,0,0,.35);cursor:grab;padding:4px;border:1px dashed transparent;border-radius:6px;transform:translate(-50%,-50%);transition:border-color .15s}
        .print:hover,.print.dragging{border-color:rgba(165,124,76,.9)}
        .print.dragging{cursor:grabbing}
        .print.outlined{-webkit-text-stroke:1.5px rgba(0,0,0,.85);paint-order:stroke fill}
        .view-toggle{display:flex;gap:8px;justify-content:center;margin-top:16px}
        .view-toggle button{flex:1;max-width:160px;padding:11px 0;border:1px solid #ddd;background:#fff;border-radius:30px;font-weight:700;font-size:13px;letter-spacing:.5px;text-transform:uppercase;cursor:pointer;transition:all .18s}
        .view-toggle button.active{background:#0a0a0a;color:#fff;border-color:#0a0a0a}
        .stage-hint{text-align:center;color:#999;font-size:.78rem;margin-top:10px}

        .panel{background:#fff;border:1px solid #ececec;border-radius:22px;padding:26px 24px;box-shadow:0 14px 34px rgba(0,0,0,.05)}
        .panel h2{font-size:1.25rem;font-weight:800;margin-bottom:4px}
        .panel .sub{color:#777;font-size:.85rem;margin-bottom:18px}

        /* USER NOTE */
        .usernote{background:#faf6f0;border:1px solid #ecdcc6;border-radius:14px;padding:14px 16px;margin-bottom:22px}
        .usernote b{display:block;font-size:.72rem;letter-spacing:1.5px;text-transform:uppercase;color:#a57c4c;margin-bottom:8px}
        .usernote ol{margin:0;padding-left:18px;font-size:.84rem;color:#5a5145;line-height:1.7}
        .field textarea{width:100%;padding:11px 14px;border:1px solid #ddd;border-radius:12px;font-size:14px;font-family:inherit;line-height:1.4;resize:vertical;min-height:64px}
        .field textarea:focus{outline:none;border-color:#a57c4c}
        .details-note{font-size:.74rem;color:#aaa;margin-top:-8px;margin-bottom:6px}

        .field{margin-bottom:18px}
        .field label{display:flex;justify-content:space-between;font-size:.72rem;letter-spacing:1.5px;text-transform:uppercase;font-weight:700;color:#555;margin-bottom:8px}
        select{width:100%;padding:11px 12px;border:1px solid #ddd;border-radius:12px;font-size:14px;background:#fff;cursor:pointer}
        select:focus{outline:none;border-color:#a57c4c}
        .field input{width:100%;padding:11px 12px;border:1px solid #ddd;border-radius:12px;font-size:14px;background:#fff;font-family:inherit}
        .field input:focus{outline:none;border-color:#a57c4c}

        /* YOUR DETAILS CARD */
        .details-card{background:linear-gradient(#fcfaf7,#faf7f2);border:1px solid #ecdcc6;border-radius:18px;padding:20px 18px;margin-top:8px}
        .dc-head{display:flex;align-items:center;gap:12px;margin-bottom:18px}
        .dc-ic{width:42px;height:42px;border-radius:12px;background:#a57c4c;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;box-shadow:0 6px 14px rgba(165,124,76,.3)}
        .dc-head h4{font-size:1.02rem;font-weight:800;color:#2a2017}
        .dc-head p{font-size:.8rem;color:#998a76;margin-top:2px;line-height:1.4}
        .dc-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        .dc-field{margin-bottom:14px}
        .dc-field:last-child{margin-bottom:0}
        .dc-field label{display:block;font-size:.72rem;letter-spacing:.5px;text-transform:uppercase;font-weight:700;color:#6a5d4b;margin-bottom:7px}
        .dc-field label .req{color:#d94141}
        .dc-field label .opt{color:#bbb;font-weight:600;text-transform:none;letter-spacing:0}
        .input-ic{position:relative}
        .input-ic .ic{position:absolute;left:13px;top:50%;transform:translateY(-50%);font-size:14px;opacity:.65;pointer-events:none}
        .input-ic input,.dc-field textarea{width:100%;border:1.5px solid #e6ddd0;border-radius:12px;font-size:14px;font-family:inherit;background:#fff;transition:border-color .15s,box-shadow .15s}
        .input-ic input{padding:12px 14px 12px 38px}
        .dc-field textarea{padding:12px 14px;min-height:82px;resize:vertical;line-height:1.5}
        .input-ic input:focus,.dc-field textarea:focus{outline:none;border-color:#a57c4c;box-shadow:0 0 0 3px rgba(165,124,76,.16)}
        .input-ic input::placeholder,.dc-field textarea::placeholder{color:#c4bcae}
        @media(max-width:480px){ .dc-row{grid-template-columns:1fr} }
        .swatches{display:flex;gap:10px;flex-wrap:wrap}
        .swatch{width:30px;height:30px;border-radius:50%;cursor:pointer;border:2px solid #ddd;transition:transform .12s}
        .swatch:hover{transform:scale(1.12)}
        .swatch.active{border-color:#a57c4c;box-shadow:0 0 0 3px rgba(165,124,76,.25)}
        .seg{display:flex;border:1px solid #ddd;border-radius:12px;overflow:hidden}
        .seg button{flex:1;padding:10px 0;background:#fff;border:none;font-size:12.5px;font-weight:600;cursor:pointer;color:#555;transition:all .15s}
        .seg button.active{background:#0a0a0a;color:#fff}
        .group-title{font-size:.7rem;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#999;margin:22px 0 14px;padding-top:18px;border-top:1px solid #eee}

        .ctext-card{border:1px solid #eee;border-radius:14px;padding:12px;margin-bottom:12px;background:#fafafa}
        .ctext-card textarea{width:100%;min-height:54px;resize:vertical;padding:9px 11px;border:1px solid #ddd;border-radius:10px;font-size:14px;font-family:inherit;line-height:1.3}
        .ctext-card textarea:focus{outline:none;border-color:#a57c4c}
        .ctext-ctrls{display:flex;align-items:center;gap:12px;margin-top:10px}
        .ctext-ctrls .mini{flex:1;font-size:.66rem;letter-spacing:1px;text-transform:uppercase;font-weight:700;color:#888}
        .ctext-ctrls .mini input[type=range]{width:100%;margin-top:4px;accent-color:#a57c4c}
        .ctext-del{flex-shrink:0;width:30px;height:30px;align-self:flex-end;border:1px solid #ddd;background:#fff;border-radius:8px;color:#c00;cursor:pointer;font-size:13px;line-height:1}
        .ctext-del:hover{background:#fff0f0;border-color:#f0b0b0}
        .btn-add{width:100%;padding:11px;background:#fff;border:1px dashed #c9a36a;color:#a57c4c;border-radius:12px;font-weight:700;font-size:13px;cursor:pointer;transition:all .15s}
        .btn-add:hover{background:#faf6f0}
        .ctext-dup{flex-shrink:0;width:30px;height:30px;align-self:flex-end;border:1px solid #ddd;background:#fff;border-radius:8px;color:#555;cursor:pointer;font-size:14px;line-height:1}
        .ctext-dup:hover{background:#faf6f0;border-color:#c9a36a;color:#a57c4c}
        .ctext-extra{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:10px;flex-wrap:wrap}
        .ctext-colors{display:flex;gap:6px;align-items:center}
        .ctext-colors .tc{width:22px;height:22px;border-radius:50%;cursor:pointer;border:2px solid #ddd;transition:transform .12s}
        .ctext-colors .tc:hover{transform:scale(1.15)}
        .ctext-colors .tc.active{border-color:#a57c4c;box-shadow:0 0 0 2px rgba(165,124,76,.3)}
        .ctext-colors .tc.tc-auto{display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#888;background:#fff;text-transform:uppercase}
        .ctext-outline{display:flex;align-items:center;gap:6px;font-size:.72rem;font-weight:700;color:#777;text-transform:uppercase;letter-spacing:.5px;cursor:pointer}
        .ctext-outline input{width:auto;cursor:pointer}
        .size-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
        .size-cell{display:flex;flex-direction:column;gap:3px}
        .size-cell label{font-size:.64rem;font-weight:700;color:#8a7a64;text-transform:uppercase;letter-spacing:.5px}
        .size-cell input{width:100%;padding:7px 8px;border:1px solid #e6ddd0;border-radius:8px;font-size:13px;font-family:inherit;text-align:center;background:#fff}
        .size-cell input:focus{outline:none;border-color:#a57c4c}
        .breakdown-toggle{display:flex;align-items:center;gap:8px;font-size:.8rem;font-weight:600;color:#5a5145;cursor:pointer;margin-bottom:12px}
        .breakdown-toggle input{width:auto;cursor:pointer}

        /* LOGO ON GARMENT */
        .logo-el{position:absolute;transform:translate(-50%,-50%);cursor:grab;border:1px dashed transparent;border-radius:6px;padding:2px;transition:border-color .15s;user-select:none;-webkit-user-drag:none}
        .logo-el:hover,.logo-el.dragging{border-color:rgba(165,124,76,.9)}
        .logo-el.dragging{cursor:grabbing}
        .logo-el img{display:block;width:100%;height:auto;pointer-events:none;-webkit-user-drag:none}
        .clogo-card{border:1px solid #eee;border-radius:14px;padding:12px;margin-bottom:12px;background:#fafafa}
        .clogo-top{display:flex;align-items:center;gap:10px;margin-bottom:10px}
        .clogo-top img{width:46px;height:46px;object-fit:contain;border-radius:8px;border:1px solid #ddd;background:#fff;flex-shrink:0}
        .clogo-top .cl-name{flex:1;min-width:0;font-size:.82rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .clogo-ctrls{display:flex;align-items:center;gap:12px}
        .clogo-ctrls .mini{flex:1;font-size:.66rem;letter-spacing:1px;text-transform:uppercase;font-weight:700;color:#888}
        .clogo-ctrls .mini input[type=range]{width:100%;margin-top:4px;accent-color:#a57c4c}
        .clogo-del{flex-shrink:0;width:30px;height:30px;align-self:flex-end;border:1px solid #ddd;background:#fff;border-radius:8px;color:#c00;cursor:pointer;font-size:13px;line-height:1}
        .clogo-del:hover{background:#fff0f0;border-color:#f0b0b0}

        /* GARMENT SELECTOR */
        .garment-pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
        .garment-pills button{flex:1 1 calc(50% - 4px);padding:12px 8px;border:1.5px solid #e2e2e2;background:#fff;border-radius:12px;font-weight:700;font-size:12.5px;cursor:pointer;color:#555;transition:all .15s}
        .garment-pills button:hover{border-color:#c9a36a}
        .garment-pills button.active{background:#a57c4c;color:#fff;border-color:#a57c4c}

        /* MODE TOGGLE */
        .mode-toggle{display:flex;gap:10px;margin-bottom:22px}
        .mode-toggle button{flex:1;padding:14px 8px;border:1.5px solid #e2e2e2;background:#fff;border-radius:14px;font-weight:700;font-size:13px;cursor:pointer;color:#555;transition:all .15s}
        .mode-toggle button:hover{border-color:#c9a36a}
        .mode-toggle button.active{background:#0a0a0a;color:#fff;border-color:#0a0a0a}

        /* UPLOAD */
        .upload-box{border:2px dashed #d3c3aa;border-radius:16px;background:#faf7f2;cursor:pointer;transition:all .15s;margin-bottom:16px}
        .upload-box:hover{border-color:#a57c4c;background:#f7f1e8}
        .upload-inner{padding:30px 18px;text-align:center;color:#7a6a52}
        .upload-ic{font-size:32px;margin-bottom:8px}
        .upload-inner p{font-size:.95rem;margin-bottom:4px}
        .upload-inner span{font-size:.78rem;color:#aaa}
        .upload-preview{display:flex;align-items:center;gap:12px;padding:12px;border:1px solid #eee;border-radius:14px;margin-bottom:14px;background:#fafafa}
        .upload-preview img{width:54px;height:54px;object-fit:cover;border-radius:10px;border:1px solid #ddd}
        .upload-preview .pinfo{flex:1;min-width:0;font-size:.85rem}
        .upload-preview .pinfo b{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .upload-preview .premove{border:1px solid #ddd;background:#fff;color:#c00;border-radius:8px;width:30px;height:30px;cursor:pointer}
        /* clean upload preview (no jacket) */
        .stage.upload-active{background:#f4f4f3;aspect-ratio:1/1}
        .upload-art{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);max-width:84%;max-height:84%;border-radius:10px;box-shadow:0 16px 40px rgba(0,0,0,.16);background:#fff}
        .upload-empty{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#ada79c;padding:24px;gap:6px}
        .upload-empty .ue-ic{font-size:42px;opacity:.45}
        .upload-empty p{font-size:1rem;font-weight:700;color:#9a948a}
        .upload-empty span{font-size:.82rem}

        .btn-gold{display:block;width:100%;text-align:center;background:#a57c4c;color:#fff;text-decoration:none;padding:15px;border:none;border-radius:14px;font-weight:700;font-size:15px;cursor:pointer;transition:all .2s;margin-top:6px}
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
            .burger{display:block}
            .nav{display:none;position:absolute;top:100%;left:0;right:0;flex-direction:column;align-items:stretch;gap:0;background:#000;padding:8px 0;border-top:1px solid #1a1a1a;box-shadow:0 20px 40px rgba(0,0,0,.45)}
            .nav.open{display:flex}
            .nav a{padding:14px 24px}
        }
        @media(max-width:550px){ .intro h1{font-size:1.8rem} .designer{padding:0 18px} }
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
        <div class="icons"><a href="{{ url('/customized') }}">← Back</a></div>
    </div>
</header>

<div class="intro">
    <div class="eyebrow">Design Studio</div>
    <h1>Customize Your <span id="garmentName">Merch</span></h1>
<p>Choose your merch type, add your text or upload your design, then send it to us for a free quote.</p>
</div>

<div class="designer">
    <!-- LIVE CANVAS -->
    <div class="stage-wrap">
        <div class="stage" id="stage">
            <img class="garment" id="garmentImg"
                 src="{{ asset('front.png') }}"
                 data-front="{{ asset('front.png') }}"
                 data-back="{{ asset('back.png') }}"
                 alt="Jacket"
                 onerror="this.onerror=null;this.src='https://placehold.co/1000x800/ece9e2/9a948a?text=Add+front.png+%26+back.png+to+public/';">
            <img id="uploadArt" class="upload-art" alt="Your design" style="display:none">
            <div id="uploadEmpty" class="upload-empty" style="display:none">
                <div class="ue-ic">🖼️</div>
                <p>Your uploaded design</p>
                <span>Upload a file on the right to preview it here</span>
            </div>
            <!-- text elements injected here -->
        </div>
        <div class="view-toggle">
            <button data-view="front" class="active">Front</button>
            <button data-view="back">Back</button>
        </div>
        <div class="stage-hint">Drag any text to position it. Preview is for visualization — final placement is confirmed on your sample.</div>
    </div>

    <!-- CONTROLS -->
    <div class="panel">
        <h2>Your Design</h2>
        <div class="sub">Choose a garment, then personalize it below.</div>

        <div class="group-title" style="margin-top:0;padding-top:0;border-top:none">Garment</div>
        <div class="garment-pills" id="garmentPills">
    <button type="button" data-garment="Riding Jersey" class="active">Riding Jersey</button>
    <button type="button" data-garment="Shirt">Shirt</button>
    <button type="button" data-garment="Polo Shirt">Polo Shirt</button>
    <button type="button" data-garment="Jacket">Jacket</button>
</div>

<div class="group-title">Type of Fabric</div>

<div class="field">
    <label>Fabric</label>

    <select id="fabricSelect">
        <option value="Protek">Protek</option>
        <option value="Aircool">Aircool</option>
        <option value="US Gabardine">US Gabardine</option>
        <option value="Quiana">Quiana</option>
        <option value="Ribbed Cotton">Ribbed Cotton</option>
        <option value="Taslan">Taslan</option>
    </select>
</div>

<div class="field">
    <label>Size</label>

    <select id="sizeSelect">
        <option value="">Select Size</option>

        <option>Kids 2</option>
        <option>Kids 4</option>
        <option>Kids 6</option>
        <option>Kids 8</option>
        <option>Kids 10</option>
        <option>Kids 12</option>

        <option>XS</option>
        <option>S</option>
        <option>M</option>
        <option>L</option>
        <option>XL</option>
        <option>2XL</option>
        <option>3XL</option>
        <option>4XL</option>
        <option>5XL</option>
    </select>
</div>

<div class="field" style="margin-bottom:12px">
    <label>Quantity <span style="color:#aaa;font-weight:600;text-transform:none;letter-spacing:0">(pcs)</span></label>
    <input type="number" id="qtyInput" min="1" step="1" value="1" inputmode="numeric">
    <p class="details-note" style="margin-top:8px;margin-bottom:0">Design fee is refundable for orders of 24 pcs and above.</p>
</div>

<label class="breakdown-toggle">
    <input type="checkbox" id="breakdownToggle"> Order for a team? Set quantity per size
</label>
<div id="breakdownBox" style="display:none;border:1px solid #ecdcc6;background:#fcfaf7;border-radius:14px;padding:14px;margin-bottom:18px">
    <div class="size-grid" id="sizeGrid"></div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;padding-top:10px;border-top:1px solid #ecdcc6;font-size:.84rem;font-weight:800;color:#6a5d4b">
        <span>Total</span><span id="breakdownTotal">0 pcs</span>
    </div>
</div>

        <div class="mode-toggle" id="modeToggle">
            <button type="button" data-mode="create" class="active">✏️ Create Design</button>
            <button type="button" data-mode="upload">⬆️ Upload My Design</button>
        </div>

        <!-- CREATE MODE -->
        <div id="createMode">
            <div class="usernote">
                <b>Create your design</b>
                <ol>
                    <li>Click <strong>+ Add Text</strong> and type your name, number, or words.</li>
                    <li>Press <strong>Enter</strong> for a new line, then <strong>drag</strong> it onto the jacket.</li>
                    <li>Use <strong>Rotate</strong> for sleeves; switch <strong>Front / Back</strong> per side.</li>
                </ol>
            </div>
            <div class="group-title">Text</div>
            <div id="customList"></div>
            <div style="display:flex;gap:10px">
                <button class="btn-add" id="addTextBtn">+ Add Text</button>
                <button class="btn-add" id="undoBtn" style="flex:0 0 auto;width:auto;padding-left:18px;padding-right:18px;display:none">↶ Undo</button>
            </div>

            <div class="group-title">Your Logo / Artwork</div>
            <div id="logoList"></div>
            <input type="file" id="logoFile" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" hidden>
            <button class="btn-add" id="addLogoBtn">+ Add Logo</button>
            <p class="details-note" style="margin-top:10px;margin-bottom:0">Upload your own logo (PNG with transparent background works best), then drag &amp; resize it on the garment. It's placed on the side you're currently viewing.</p>

            <div class="group-title">Style — applies to all text</div>
            <div class="field">
                <label>Font</label>
                <select id="fontSelect">
                    <option value="'Arial Black',Arial,sans-serif">Bold Block</option>
                    <option value="'Georgia',serif">Classic Serif</option>
                    <option value="'Courier New',monospace">Stencil Mono</option>
                    <option value="'Impact','Arial Black',sans-serif">Varsity Impact</option>
                </select>
            </div>
            <div class="field">
                <label>Print Color</label>
                <div class="swatches" id="printSwatches">
                    <span class="swatch active" data-color="#ffffff" style="background:#ffffff"></span>
                    <span class="swatch" data-color="#a57c4c" style="background:#a57c4c"></span>
                    <span class="swatch" data-color="#e0b53b" style="background:#e0b53b"></span>
                    <span class="swatch" data-color="#d94141" style="background:#d94141"></span>
                    <span class="swatch" data-color="#4a8fe0" style="background:#4a8fe0"></span>
                    <span class="swatch" data-color="#111111" style="background:#111111"></span>
                </div>
            </div>
        </div>

        <!-- UPLOAD MODE -->
        <div id="uploadMode" style="display:none">
            <div class="usernote">
                <b>Upload your design</b>
                <ol>
                    <li>Click the box below to upload your artwork (PNG, JPG, WEBP).</li>
                    <li><strong>Drag</strong> it on the jacket and <strong>resize</strong> it to fit.</li>
                    <li>Switch <strong>Front / Back</strong> to place it on either side.</li>
                </ol>
            </div>
            <div class="group-title">Upload Your Design</div>
            <input type="file" id="designFile" accept="image/png,image/jpeg,image/jpg,image/webp" hidden>
            <div class="upload-box" id="uploadBox">
                <div class="upload-inner">
                    <div class="upload-ic">⬆️</div>
                    <p><strong>Click to upload</strong> your design</p>
                    <span>PNG, JPG or WEBP · up to 25MB</span>
                </div>
            </div>
            <div class="upload-preview" id="uploadPreview" style="display:none">
                <img id="uploadThumb" alt="preview">
                <div class="pinfo"><b id="uploadFileName">file.png</b><span id="uploadFileSize" style="color:#999"></span></div>
                <button type="button" class="premove" id="uploadRemove" title="Remove">✕</button>
            </div>
        </div>

        <div class="group-title">Print Method</div>
        <div class="field">
            <div class="seg" id="methodSeg">
                <button class="active" data-method="Embroidery">Embroidery</button>
                <button data-method="Heat Transfer (DTF)">Heat Transfer</button>
                <button data-method="Screen Print">Screen Print</button>
            </div>
        </div>

        <div class="details-card">
            <div class="dc-head">
                <div class="dc-ic">📋</div>
                <div>
                    <h4>Your Details</h4>
                    <p>So we can send your quote and reach you about this design.</p>
                </div>
            </div>

            <div class="dc-row">
                <div class="dc-field">
                    <label>Name <span class="req">*</span></label>
                    <div class="input-ic">
                        <span class="ic">👤</span>
                        <input type="text" id="custName" placeholder="Your name" autocomplete="name">
                    </div>
                </div>
                <div class="dc-field">
                    <label>Contact No. <span class="req">*</span></label>
                    <div class="input-ic">
                        <span class="ic">📞</span>
                        <input type="text" id="custPhone" placeholder="0917 123 4567" inputmode="tel" autocomplete="tel">
                    </div>
                </div>
            </div>

            <div class="dc-field">
                <label>Email <span class="opt">(optional)</span></label>
                <div class="input-ic">
                    <span class="ic">✉️</span>
                    <input type="text" id="custEmail" placeholder="you@email.com" inputmode="email" autocomplete="email">
                </div>
            </div>

            <div class="dc-field">
                <label>Notes &amp; Other Details</label>
                <textarea id="custNotes" placeholder="Quantity, sizes, target date, preferred contact (Viber/email), and any design notes."></textarea>
            </div>
        </div>

        <input type="text" id="hpCompany" name="company" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;pointer-events:none">

        <div id="quoteMsg" style="display:none;padding:13px 16px;border-radius:12px;margin-bottom:12px;font-size:.9rem;font-weight:600"></div>
        <button class="btn-gold" id="quoteBtn">Send Design for a Quote</button>
        <a class="btn-ghost" id="downloadBtn">⬇ Download My Design</a>
        <a class="btn-ghost" id="resetBtn">Reset Design</a>
        <p class="note">No payment yet — this sends your specs to our team. We'll reply with pricing and a digital mock-up.</p>
    </div>
</div>

<footer class="footer">
    <p>© {{ date('Y') }} Imprint Customs · Antipolo City · <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a> · <a href="tel:+639171336688">0917-133-6688</a></p>
</footer>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

<script>
(function(){
    const stage = document.getElementById('stage');
    const img = document.getElementById('garmentImg');
    const fontSel = document.getElementById('fontSelect');
    const customList = document.getElementById('customList');
    const uploadArt = document.getElementById('uploadArt');
    const fabricSelect = document.getElementById('fabricSelect');
    const TEXT_COLORS = ['#ffffff','#a57c4c','#e0b53b','#d94141','#4a8fe0','#111111'];
    const SIZES = ['Kids 2','Kids 4','Kids 6','Kids 8','Kids 10','Kids 12','XS','S','M','L','XL','2XL','3XL','4XL','5XL'];

    const sizeSelect =
document.getElementById('sizeSelect');

    const qtyInput = document.getElementById('qtyInput');

sizeSelect.addEventListener('change', function(){
    state.size = this.value;
});

    qtyInput.addEventListener('input', function(){
        if (state.breakdownOn) return;
        state.qty = Math.max(1, parseInt(this.value) || 1);
    });

    let state = {
        garment: 'Riding Jersey',
        fabric: 'Protek',
        size:'',
        qty: 1,
        breakdownOn: false,
        breakdown: {},
        mode: 'create',
        printColor: '#ffffff',
        method: 'Embroidery',
        view: 'front'
    };

    const texts = [];
    const logos = [];

    fabricSelect.addEventListener('change', function () {
        state.fabric = this.value;
    });

    function applyGlobalStyle(){
        texts.forEach(it => {
            if (!it.color) it.el.style.color = state.printColor;
            it.el.style.fontFamily = fontSel.value;
        });
    }

    function applyTransform(el){
        el.style.transform = 'translate(-50%,-50%) rotate(' + (el.dataset.rot || 0) + 'deg)';
    }

    function updateVisibility(){
        texts.forEach(it => {
            it.el.style.display = (state.mode === 'create' && it.view === state.view) ? 'block' : 'none';
        });
        logos.forEach(it => {
            it.el.style.display = (state.mode === 'create' && it.view === state.view) ? 'block' : 'none';
        });
    }

    function setView(view){
        state.view = view;
        img.src = view === 'back' ? img.dataset.back : img.dataset.front;

        updateVisibility();

        document.querySelectorAll('.view-toggle button').forEach(b => {
            b.classList.toggle('active', b.dataset.view === view);
        });
    }

    document.querySelectorAll('.view-toggle button').forEach(b => {
        b.addEventListener('click', () => setView(b.dataset.view));
    });

    const garmentName = document.getElementById('garmentName');

    const garments = {

    'Riding Jersey': {
        front: "{{ asset('rjfront.png') }}",
        back: "{{ asset('rjback.png') }}"
    },

    'Shirt': {
        front: "{{ asset('shirtfront.png') }}",
        back: "{{ asset('shirtback.png') }}"
    },

    'Polo Shirt': {
        front: "{{ asset('psfront.png') }}",
        back: "{{ asset('psback.png') }}"
    },

    'Jacket': {
        front: "{{ asset('front.png') }}",
        back: "{{ asset('back.png') }}"
    }

};

    function setGarment(name){
        state.garment = name;

        const g = garments[name] || garments['Riding Jersey'];

        img.dataset.front = g.front;
        img.dataset.back = g.back;
        img.src = state.view === 'back' ? g.back : g.front;

        garmentName.textContent = name;

        document.querySelectorAll('#garmentPills button').forEach(b => {
            b.classList.toggle('active', b.dataset.garment === name);
        });
    }

    document.querySelectorAll('#garmentPills button').forEach(b => {
        b.addEventListener('click', () => setGarment(b.dataset.garment));
    });

    let drag = null;

    function startDrag(el, e){
        drag = el;
        el.classList.add('dragging');
        e.preventDefault();
    }

    function moveDrag(e){
        if (!drag) return;

        const pt = e.touches ? e.touches[0] : e;
        const r = stage.getBoundingClientRect();

        let x = Math.max(2, Math.min(98, (pt.clientX - r.left) / r.width * 100));
        let y = Math.max(2, Math.min(98, (pt.clientY - r.top) / r.height * 100));

        drag.style.left = x + '%';
        drag.style.top = y + '%';
    }

    function endDrag(){
        if (drag) {
            drag.classList.remove('dragging');
            drag = null;
            scheduleSave();
        }
    }

    /* ---- Per-size quantity breakdown ---- */
    const breakdownToggle = document.getElementById('breakdownToggle');
    const breakdownBox = document.getElementById('breakdownBox');
    const sizeGrid = document.getElementById('sizeGrid');
    const breakdownTotalEl = document.getElementById('breakdownTotal');

    function buildSizeGrid(){
        sizeGrid.innerHTML = SIZES.map(sz =>
            '<div class="size-cell"><label>' + sz + '</label>' +
            '<input type="number" min="0" step="1" data-size="' + sz + '" placeholder="0"></div>'
        ).join('');
    }

    function recalcBreakdown(){
        let total = 0;
        const bd = {};
        sizeGrid.querySelectorAll('input').forEach(inp => {
            const v = parseInt(inp.value) || 0;
            if (v > 0) { bd[inp.dataset.size] = v; total += v; }
        });
        state.breakdown = bd;
        breakdownTotalEl.textContent = total + ' pcs';
        if (state.breakdownOn) {
            state.qty = Math.max(1, total);
            qtyInput.value = total;
        }
    }

    function setBreakdownMode(on){
        state.breakdownOn = on;
        breakdownToggle.checked = on;
        breakdownBox.style.display = on ? 'block' : 'none';
        qtyInput.readOnly = on;
        qtyInput.style.background = on ? '#f3f3f3' : '#fff';
        if (on) recalcBreakdown();
    }

    sizeGrid.addEventListener('input', recalcBreakdown);
    breakdownToggle.addEventListener('change', () => setBreakdownMode(breakdownToggle.checked));

    /* ---- Undo (deleted text) ---- */
    const undoStack = [];
    const undoBtn = document.getElementById('undoBtn');

    function pushUndo(snapshot){
        undoStack.push(snapshot);
        undoBtn.style.display = 'inline-block';
    }

    function doUndo(){
        const snap = undoStack.pop();
        if (!snap) return;
        setView(snap.view);
        addText(false, snap);
        if (!undoStack.length) undoBtn.style.display = 'none';
        scheduleSave();
    }

    undoBtn.addEventListener('click', doUndo);

    document.addEventListener('keydown', e => {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'z' || e.key === 'Z')) {
            const tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'textarea' || tag === 'input') return;
            e.preventDefault();
            doUndo();
        }
    });

    /* ---- Auto-save (localStorage) ---- */
    const STORAGE_KEY = 'ic_design_v1';
    let saveTimer = null;
    let restoring = false;

    function scheduleSave(){
        if (restoring) return;
        clearTimeout(saveTimer);
        saveTimer = setTimeout(saveState, 500);
    }

    function saveState(){
        try {
            const data = {
                garment: state.garment, fabric: state.fabric, size: state.size,
                qty: state.qty, mode: state.mode, printColor: state.printColor,
                method: state.method, view: state.view, font: fontSel.value,
                breakdownOn: state.breakdownOn, breakdown: state.breakdown,
                name: document.getElementById('custName').value,
                phone: document.getElementById('custPhone').value,
                email: document.getElementById('custEmail').value,
                notes: document.getElementById('custNotes').value,
                texts: texts.map(it => ({
                    view: it.view,
                    text: it.textInput.value,
                    size: parseInt(it.el.style.fontSize) || 28,
                    rot: Number(it.el.dataset.rot || 0),
                    left: it.el.style.left || '50%',
                    top: it.el.style.top || '42%',
                    color: it.color,
                    outline: it.outline
                }))
            };
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        } catch (e) {}
    }

    function restoreState(){
        let data;
        try { data = JSON.parse(localStorage.getItem(STORAGE_KEY)); } catch (e) { data = null; }
        if (!data) return false;

        restoring = true;
        try {
            if (data.font) fontSel.value = data.font;
            if (data.fabric) { fabricSelect.value = data.fabric; state.fabric = data.fabric; }
            if (data.size) { sizeSelect.value = data.size; state.size = data.size; }
            if (data.qty) { qtyInput.value = data.qty; state.qty = data.qty; }

            if (data.printColor) {
                state.printColor = data.printColor;
                document.querySelectorAll('#printSwatches .swatch').forEach(s => {
                    s.classList.toggle('active', s.dataset.color === data.printColor);
                });
            }
            if (data.method) {
                state.method = data.method;
                document.querySelectorAll('#methodSeg button').forEach(b => {
                    b.classList.toggle('active', b.dataset.method === data.method);
                });
            }

            if (data.breakdown && Object.keys(data.breakdown).length) {
                Object.entries(data.breakdown).forEach(([sz, qn]) => {
                    const inp = sizeGrid.querySelector('input[data-size="' + (window.CSS && CSS.escape ? CSS.escape(sz) : sz) + '"]');
                    if (inp) inp.value = qn;
                });
            }

            document.getElementById('custName').value = data.name || '';
            document.getElementById('custPhone').value = data.phone || '';
            document.getElementById('custEmail').value = data.email || '';
            document.getElementById('custNotes').value = data.notes || '';

            setGarment(data.garment || 'Riding Jersey');
            setMode(data.mode || 'create');

            if (data.breakdownOn) setBreakdownMode(true);

            const savedTexts = Array.isArray(data.texts) ? data.texts : [];
            savedTexts.forEach(t => addText(false, t));
            if (!savedTexts.length) addText(false);

            setView(data.view || 'front');
            applyGlobalStyle();
        } catch (e) {
            restoring = false;
            return false;
        }
        restoring = false;
        return true;
    }

    document.addEventListener('input', scheduleSave);
    document.addEventListener('change', scheduleSave);
    document.addEventListener('click', scheduleSave);

    document.addEventListener('mousemove', moveDrag);
    document.addEventListener('touchmove', moveDrag, { passive:false });
    document.addEventListener('mouseup', endDrag);
    document.addEventListener('touchend', endDrag);

    function addText(focus, data){
        data = data || {};
        const initSize = parseInt(data.size) || 28;
        const initRot = Number(data.rot) || 0;

        const el = document.createElement('div');

        const initColor = data.color || null;
        const initOutline = !!data.outline;

        el.className = 'print' + (initOutline ? ' outlined' : '');
        el.style.cssText = 'top:' + (data.top || '42%') + ';left:' + (data.left || '50%') + ';font-size:' + initSize + 'px;color:' + (initColor || state.printColor);
        el.style.fontFamily = fontSel.value;
        el.dataset.rot = initRot;
        el.textContent = (data.text && data.text.replace(/\s+$/, '')) || 'YOUR TEXT';

        stage.appendChild(el);

        el.addEventListener('mousedown', e => startDrag(el, e));
        el.addEventListener('touchstart', e => startDrag(el, e), { passive:false });

        applyTransform(el);

        const card = document.createElement('div');
        card.className = 'ctext-card';

        const colorDots =
            '<span class="tc tc-auto' + (initColor ? '' : ' active') + '" data-color="" title="Use main color">A</span>' +
            TEXT_COLORS.map(c =>
                '<span class="tc' + (initColor === c ? ' active' : '') + '" data-color="' + c + '" style="background:' + c + '" title="' + c + '"></span>'
            ).join('');

        card.innerHTML =
            '<textarea maxlength="60" placeholder="Type your text — press Enter for a new line"></textarea>' +
            '<div class="ctext-ctrls">' +
                '<label class="mini">Size<input type="range" class="c-size" min="10" max="120" value="' + initSize + '"></label>' +
                '<label class="mini">Rotate<input type="range" class="c-rot" min="-90" max="90" value="' + initRot + '"></label>' +
                '<button class="ctext-dup" title="Duplicate">⧉</button>' +
                '<button class="ctext-del" title="Remove">✕</button>' +
            '</div>' +
            '<div class="ctext-extra">' +
                '<div class="ctext-colors">' + colorDots + '</div>' +
                '<label class="ctext-outline"><input type="checkbox" class="c-outline"' + (initOutline ? ' checked' : '') + '> Outline</label>' +
            '</div>';

        const textInput = card.querySelector('textarea');

        if (data.text) textInput.value = data.text;

        customList.appendChild(card);

        const item = {
            view: data.view || state.view,
            el: el,
            textInput: textInput,
            color: initColor,
            outline: initOutline
        };

        texts.push(item);

        textInput.addEventListener('input', () => {
            el.textContent = textInput.value.replace(/\s+$/, '') || 'YOUR TEXT';
        });

        card.querySelector('.c-size').addEventListener('input', e => {
            el.style.fontSize = e.target.value + 'px';
        });

        card.querySelector('.c-rot').addEventListener('input', e => {
            el.dataset.rot = e.target.value;
            applyTransform(el);
        });

        card.querySelector('.ctext-colors').addEventListener('click', e => {
            const dot = e.target.closest('.tc');
            if (!dot) return;
            card.querySelectorAll('.tc').forEach(d => d.classList.remove('active'));
            dot.classList.add('active');
            item.color = dot.dataset.color || null;
            el.style.color = item.color || state.printColor;
        });

        card.querySelector('.c-outline').addEventListener('change', e => {
            item.outline = e.target.checked;
            el.classList.toggle('outlined', item.outline);
        });

        function snapshot(){
            return {
                view: item.view,
                text: textInput.value,
                size: parseInt(el.style.fontSize) || 28,
                rot: Number(el.dataset.rot || 0),
                left: el.style.left || '50%',
                top: el.style.top || '42%',
                color: item.color,
                outline: item.outline
            };
        }

        card.querySelector('.ctext-dup').addEventListener('click', () => {
            const s = snapshot();
            s.left = (parseFloat(el.style.left) || 50) + 4 + '%';
            s.top = (parseFloat(el.style.top) || 42) + 4 + '%';
            addText(false, s);
        });

        card.querySelector('.ctext-del').addEventListener('click', () => {
            const s = snapshot();
            el.remove();
            card.remove();

            const i = texts.indexOf(item);

            if (i > -1) {
                texts.splice(i, 1);
            }

            pushUndo(s);
        });

        updateVisibility();

        if (focus) {
            textInput.focus();
        }
    }

    document.getElementById('addTextBtn').addEventListener('click', () => addText(true));

    const logoFile = document.getElementById('logoFile');
    const logoList = document.getElementById('logoList');

    function addLogo(file){
        const url = URL.createObjectURL(file);

        const el = document.createElement('div');
        el.className = 'logo-el';
        el.style.cssText = 'top:42%;left:50%;width:120px';
        el.dataset.rot = 0;

        const logoImg = document.createElement('img');
        logoImg.src = url;
        logoImg.alt = 'Your logo';
        el.appendChild(logoImg);

        stage.appendChild(el);

        el.addEventListener('mousedown', e => startDrag(el, e));
        el.addEventListener('touchstart', e => startDrag(el, e), { passive:false });

        applyTransform(el);

        const card = document.createElement('div');
        card.className = 'clogo-card';
        card.innerHTML =
            '<div class="clogo-top">' +
                '<img alt="logo preview">' +
                '<div class="cl-name"></div>' +
            '</div>' +
            '<div class="clogo-ctrls">' +
                '<label class="mini">Size<input type="range" class="cl-size" min="40" max="320" value="120"></label>' +
                '<label class="mini">Rotate<input type="range" class="cl-rot" min="-90" max="90" value="0"></label>' +
                '<button class="clogo-del" title="Remove">✕</button>' +
            '</div>';

        card.querySelector('.clogo-top img').src = url;
        card.querySelector('.cl-name').textContent = file.name;

        logoList.appendChild(card);

        const item = { view: state.view, el: el, url: url };
        logos.push(item);

        card.querySelector('.cl-size').addEventListener('input', e => {
            el.style.width = e.target.value + 'px';
        });

        card.querySelector('.cl-rot').addEventListener('input', e => {
            el.dataset.rot = e.target.value;
            applyTransform(el);
        });

        card.querySelector('.clogo-del').addEventListener('click', () => {
            el.remove();
            card.remove();
            URL.revokeObjectURL(url);

            const i = logos.indexOf(item);
            if (i > -1) logos.splice(i, 1);
        });

        updateVisibility();
    }

    document.getElementById('addLogoBtn').addEventListener('click', () => logoFile.click());

    logoFile.addEventListener('change', () => {
        const f = logoFile.files[0];

        if (!f) return;

        if (f.size > 25 * 1024 * 1024) {
            showMsg('That logo is too large (max 25MB).', false);
            logoFile.value = '';
            return;
        }

        addLogo(f);
        logoFile.value = '';
    });

    document.getElementById('printSwatches').addEventListener('click', e => {
        const sw = e.target.closest('.swatch');

        if (!sw) return;

        document.querySelectorAll('#printSwatches .swatch').forEach(s => {
            s.classList.remove('active');
        });

        sw.classList.add('active');

        state.printColor = sw.dataset.color;

        applyGlobalStyle();
    });

    fontSel.addEventListener('change', applyGlobalStyle);

    document.getElementById('methodSeg').addEventListener('click', e => {
        const b = e.target.closest('button');

        if (!b) return;

        document.querySelectorAll('#methodSeg button').forEach(x => {
            x.classList.remove('active');
        });

        b.classList.add('active');

        state.method = b.dataset.method;
    });

    const designFile = document.getElementById('designFile');
    const uploadBox = document.getElementById('uploadBox');
    const uploadPrev = document.getElementById('uploadPreview');
    const uploadEmpty = document.getElementById('uploadEmpty');
    const viewToggleEl = document.querySelector('.view-toggle');
    const stageHintEl = document.querySelector('.stage-hint');

    let uploadFileObj = null;

    function refreshUploadPreview(){
        if (state.mode !== 'upload') {
            uploadArt.style.display = 'none';
            uploadEmpty.style.display = 'none';
            return;
        }

        const has = !!uploadArt.getAttribute('src');

        uploadArt.style.display = has ? 'block' : 'none';
        uploadEmpty.style.display = has ? 'none' : 'flex';
    }

    function setMode(mode){
        state.mode = mode;

        const isUpload = mode === 'upload';

        document.getElementById('createMode').style.display = isUpload ? 'none' : 'block';
        document.getElementById('uploadMode').style.display = isUpload ? 'block' : 'none';

        img.style.display = isUpload ? 'none' : 'block';
        viewToggleEl.style.display = isUpload ? 'none' : 'flex';

        stage.classList.toggle('upload-active', isUpload);

        stageHintEl.textContent = isUpload
            ? 'Preview of your uploaded design. Final placement is confirmed on your sample.'
            : 'Drag any text to position it. Preview is for visualization — final placement is confirmed on your sample.';

        document.querySelectorAll('#modeToggle button').forEach(b => {
            b.classList.toggle('active', b.dataset.mode === mode);
        });

        updateVisibility();
        refreshUploadPreview();
    }

    document.querySelectorAll('#modeToggle button').forEach(b => {
        b.addEventListener('click', () => setMode(b.dataset.mode));
    });

    uploadBox.addEventListener('click', () => designFile.click());

    designFile.addEventListener('change', () => {
        const f = designFile.files[0];

        if (!f) return;

        if (f.size > 25 * 1024 * 1024) {
            showMsg('That file is too large (max 25MB).', false);
            designFile.value = '';
            return;
        }

        uploadFileObj = f;

        const url = URL.createObjectURL(f);

        uploadArt.src = url;

        document.getElementById('uploadThumb').src = url;
        document.getElementById('uploadFileName').textContent = f.name;
        document.getElementById('uploadFileSize').textContent = ' · ' + Math.round(f.size / 1024) + ' KB';

        uploadPrev.style.display = 'flex';
        uploadBox.style.display = 'none';

        refreshUploadPreview();
    });

    function clearUpload(){
        uploadFileObj = null;
        designFile.value = '';
        uploadArt.removeAttribute('src');

        uploadPrev.style.display = 'none';
        uploadBox.style.display = 'block';

        refreshUploadPreview();
    }

    document.getElementById('uploadRemove').addEventListener('click', clearUpload);

    const quoteBtn = document.getElementById('quoteBtn');
    const quoteMsg = document.getElementById('quoteMsg');

    function showMsg(text, ok){
        quoteMsg.textContent = text;
        quoteMsg.style.display = 'block';
        quoteMsg.style.background = ok ? '#ecfdf3' : '#fef2f2';
        quoteMsg.style.color = ok ? '#166534' : '#991b1b';
        quoteMsg.style.border = '1px solid ' + (ok ? '#bbf7d0' : '#fecaca');
    }

    // Wait until the current garment image is fully loaded (so the mock-up
    // capture is never blank), with a safety fallback so it can't hang.
    function waitForGarment(){
        return new Promise(resolve => {
            let settled = false;
            const finish = () => {
                if (settled) return;
                settled = true;
                img.removeEventListener('load', onLoad);
                img.removeEventListener('error', onLoad);
                requestAnimationFrame(() => requestAnimationFrame(resolve));
            };
            const onLoad = () => finish();
            if (img.complete && img.naturalWidth > 0) { finish(); return; }
            img.addEventListener('load', onLoad);
            img.addEventListener('error', onLoad);
            setTimeout(finish, 4000);
        });
    }

    function sendQuote(fd) {
        fetch('{{ route('customize.quote') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: fd
        })
        .then(r => r.json().then(d => ({ ok: r.ok, status: r.status, d })).catch(() => ({ ok: r.ok, status: r.status, d: {} })))
        .then(({ ok, status, d }) => {
            if (ok && d.ok) {
                showMsg(d.message || 'Your design request has been received!', true);
                quoteBtn.textContent = 'Design Sent ✓';
                quoteMsg.scrollIntoView({ behavior:'smooth', block:'center' });
            } else {
                if (status === 429) {
                    showMsg('You\'ve sent a few requests in a row. Please wait a minute and try again.', false);
                } else {
                    showMsg('Sorry, something went wrong. Please check your details and try again.', false);
                }
                quoteBtn.disabled = false;
                quoteBtn.textContent = 'Send Design for a Quote';
            }
        })
        .catch(() => {
            showMsg('Network error. Please try again or contact us directly.', false);
            quoteBtn.disabled = false;
            quoteBtn.textContent = 'Send Design for a Quote';
        });
    }

    quoteBtn.addEventListener('click', async () => {
        const name = document.getElementById('custName').value.trim();
        const phone = document.getElementById('custPhone').value.trim();
        const email = document.getElementById('custEmail').value.trim();
        const notes = document.getElementById('custNotes').value.trim();

        const hasBreakdown = state.breakdownOn && Object.keys(state.breakdown).length > 0;

        if (!name || !phone || (!state.size && !hasBreakdown)) {

showMsg(
'Please fill Name, Contact Number and Size (or a per-size breakdown).',
false
);

return;
}

        if (state.mode === 'upload' && !uploadFileObj) {
            showMsg('Please upload your design file, or switch to Create Design.', false);
            return;
        }

        quoteBtn.disabled = true;
        quoteBtn.textContent = 'Sending…';

        const designTexts = texts
            .filter(it => it.textInput.value.trim())
            .map(it => ({
                side: it.view,
                text: it.textInput.value.trim(),
                rotate: Number(it.el.dataset.rot || 0),
                size: parseInt(it.el.style.fontSize) || 28,
                x: Math.round(parseFloat(it.el.style.left) || 50),
                y: Math.round(parseFloat(it.el.style.top) || 50)
            }));

        const fd = new FormData();

        fd.append('company', document.getElementById('hpCompany').value);
        fd.append('product', state.garment);
        fd.append('fabric', state.fabric);
        fd.append('size', state.size);
        fd.append('quantity', state.qty);
        fd.append('size_breakdown', JSON.stringify(state.breakdownOn ? state.breakdown : {}));
        fd.append('mode', state.mode);
        fd.append('name', name);
        fd.append('phone', phone);
        fd.append('email', email);
        fd.append('notes', notes);
        fd.append('font', fontSel.options[fontSel.selectedIndex].text);
        fd.append('print_color', state.printColor);
        fd.append('print_method', state.method);
        fd.append('texts', JSON.stringify(state.mode === 'create' ? designTexts : []));

        if (state.mode === 'upload' && uploadFileObj) {
            fd.append('design_file', uploadFileObj);
            sendQuote(fd);
            return;
        }

        if (state.mode === 'create') {
            const currentView = state.view;

            setView('front');

            await waitForGarment();

            const frontCanvas = await html2canvas(stage, {
                useCORS: true,
                backgroundColor: null,
                scale: 2
            });

            const frontBlob = await new Promise(resolve => {
                frontCanvas.toBlob(resolve, 'image/png');
            });

            fd.append('created_front_image', frontBlob, 'front-design.png');

            setView('back');

            await waitForGarment();

            const backCanvas = await html2canvas(stage, {
                useCORS: true,
                backgroundColor: null,
                scale: 2
            });

            const backBlob = await new Promise(resolve => {
                backCanvas.toBlob(resolve, 'image/png');
            });

            fd.append('created_back_image', backBlob, 'back-design.png');

            setView(currentView);

            sendQuote(fd);
            return;
        }
    });

    document.getElementById('resetBtn').addEventListener('click', () => {
        if (!confirm('Reset your whole design and clear your details? This cannot be undone.')) {
            return;
        }

        texts.splice(0).forEach(it => it.el.remove());

        customList.innerHTML = '';

        logos.splice(0).forEach(it => {
            it.el.remove();
            URL.revokeObjectURL(it.url);
        });

        logoList.innerHTML = '';
        logoFile.value = '';

        ['custName','custPhone','custEmail','custNotes'].forEach(id => {
            document.getElementById(id).value = '';
        });

        fontSel.selectedIndex = 0;
        fabricSelect.selectedIndex = 0;
        sizeSelect.value = '';
        qtyInput.value = 1;

        state.printColor = '#ffffff';
        state.method = 'Embroidery';
        state.fabric = 'Protek';
        state.size = '';
        state.qty = 1;
        state.breakdown = {};

        document.querySelectorAll('#printSwatches .swatch').forEach((s, i) => {
            s.classList.toggle('active', i === 0);
        });

        document.querySelectorAll('#methodSeg button').forEach((b, i) => {
            b.classList.toggle('active', i === 0);
        });

        buildSizeGrid();
        setBreakdownMode(false);

        undoStack.splice(0);
        undoBtn.style.display = 'none';

        clearUpload();
        setGarment('Riding Jersey');
        setMode('create');
        setView('front');
        addText(false);

        try { localStorage.removeItem(STORAGE_KEY); } catch (e) {}

        quoteMsg.style.display = 'none';
        quoteBtn.disabled = false;
        quoteBtn.textContent = 'Send Design for a Quote';
    });

    /* ---- Download mockup ---- */
    document.getElementById('downloadBtn').addEventListener('click', async () => {
        const btn = document.getElementById('downloadBtn');
        const orig = btn.textContent;
        btn.textContent = 'Preparing…';
        try {
            const canvas = await html2canvas(stage, { useCORS: true, backgroundColor: null, scale: 2 });
            const link = document.createElement('a');
            link.download = 'imprint-' + state.garment.toLowerCase().replace(/\s+/g, '-') + '-' + state.view + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        } catch (e) {
            showMsg('Could not generate the image. Please try again.', false);
        }
        btn.textContent = orig;
    });

    /* ---- Mobile menu ---- */
    const burgerBtn = document.querySelector('.burger');
    const navMenu = document.querySelector('.nav');
    if (burgerBtn && navMenu) {
        burgerBtn.addEventListener('click', (e) => { e.stopPropagation(); navMenu.classList.toggle('open'); });
        navMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navMenu.classList.remove('open')));
        document.addEventListener('click', (e) => {
            if (!navMenu.contains(e.target) && !burgerBtn.contains(e.target)) navMenu.classList.remove('open');
        });
    }

    /* ---- Init: restore saved design or start fresh ---- */
    buildSizeGrid();

    if (!restoreState()) {
        setGarment('Riding Jersey');
        setMode('create');
        setView('front');
        addText(false);
    }
})();
</script>
</body>
</html>
