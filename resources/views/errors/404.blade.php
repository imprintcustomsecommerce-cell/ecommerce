<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <title>Page Not Found — Imprint Customs</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#fefaf5;color:#111;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;padding:40px 24px;text-align:center}
        .logo{margin-bottom:32px}
        .logo img{height:48px}
        .code{font-size:8rem;font-weight:900;letter-spacing:-4px;color:#e8e4dd;line-height:1;animation:float 3s ease-in-out infinite}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
        h1{font-size:1.8rem;font-weight:800;margin:16px 0 12px}
        p{color:#666;font-size:1.05rem;margin-bottom:32px;max-width:400px}
        .btns{display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-bottom:40px}
        .btn{display:inline-block;background:#000;color:#fff;text-decoration:none;padding:14px 32px;border-radius:48px;font-weight:600;font-size:14px;transition:all .2s}
        .btn:hover{background:#a57c4c;transform:translateY(-2px)}
        .btn-ghost{display:inline-block;background:transparent;color:#111;text-decoration:none;padding:14px 32px;border-radius:48px;font-weight:600;font-size:14px;border:1.5px solid #ddd;transition:all .2s}
        .btn-ghost:hover{border-color:#a57c4c;color:#a57c4c}
        .links{max-width:500px}
        .links h3{font-size:.7rem;letter-spacing:2px;text-transform:uppercase;color:#a57c4c;font-weight:700;margin-bottom:14px}
        .links-grid{display:flex;gap:10px;flex-wrap:wrap;justify-content:center}
        .links-grid a{background:#fff;border:1px solid #eee;padding:8px 18px;border-radius:30px;font-size:13px;font-weight:600;color:#333;text-decoration:none;transition:all .2s}
        .links-grid a:hover{border-color:#a57c4c;color:#a57c4c;transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,.06)}
    </style>
</head>
<body>
    <a class="logo" href="{{ url('/') }}"><img src="{{ asset('IMPRINT CUSTOMS LOGO\'S 2.png') }}" alt="Imprint Customs" onerror="this.style.display='none'"></a>
    <div class="code">404</div>
    <h1>Page Not Found</h1>
    <p>The page you're looking for doesn't exist or has been moved. Let's get you back on track.</p>
    <div class="btns">
        <a href="{{ url('/') }}" class="btn">Back to Homepage</a>
        <a href="{{ url('/apparel') }}" class="btn-ghost">Shop Apparel</a>
    </div>
    <div class="links">
        <h3>Popular Pages</h3>
        <div class="links-grid">
            <a href="{{ url('/accessories') }}">Accessories</a>
            <a href="{{ url('/collaboration') }}">Collaborations</a>
            <a href="{{ url('/customized') }}">Custom Merch</a>
            <a href="{{ url('/sale') }}">Sale</a>
            <a href="{{ url('/sizechart') }}">Size Chart</a>
            <a href="{{ url('/locations') }}">Store Locations</a>
        </div>
    </div>
</body>
</html>
