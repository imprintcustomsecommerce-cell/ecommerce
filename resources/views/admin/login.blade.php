<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Imprint Customs</title>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --black:#000;
            --panel:#0a0a0a;
            --gold:#a57c4c;
            --gold-light:rgba(165,124,76,.12);
            --font:'Inter','Helvetica Neue',Helvetica,Arial,sans-serif;
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{
            font-family:var(--font);
            background:
                radial-gradient(circle at 15% 15%, rgba(165,124,76,.16), transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(165,124,76,.10), transparent 45%),
                var(--black);
            color:#1f2937;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
        }
        .login-card{
            width:100%;
            max-width:410px;
            background:#fff;
            border-radius:28px;
            padding:44px 38px;
            box-shadow:0 40px 90px rgba(0,0,0,.55), 0 0 0 1px rgba(255,255,255,.04);
            animation:riseIn .5s cubic-bezier(.2,.9,.4,1.05) both;
        }
        @keyframes riseIn{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
        .brand{text-align:center;margin-bottom:30px}
        .brand-mark{width:64px;height:64px;border-radius:18px;overflow:hidden;margin:0 auto 16px;background:var(--panel);display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px rgba(165,124,76,.25)}
        .brand-mark img{width:100%;height:100%;object-fit:cover}
        .brand .eyebrow{font-size:.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--gold);font-weight:700;margin-bottom:6px}
        .brand h1{font-size:1.5rem;font-weight:800;color:#0a0a0a;letter-spacing:-.01em}
        .brand p{font-size:.85rem;color:#6b7280;margin-top:5px}
        .field{margin-bottom:18px}
        .field label{display:block;font-size:.75rem;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#6b7280;margin-bottom:7px}
        .field input{width:100%;padding:13px 15px;border:1.5px solid #e5e7eb;border-radius:12px;font-size:14px;font-family:var(--font);transition:border-color .15s,box-shadow .15s}
        .field input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px var(--gold-light)}
        .btn{width:100%;padding:15px;background:#0a0a0a;color:#fff;border:none;border-radius:40px;font-weight:700;font-size:14px;letter-spacing:.04em;text-transform:uppercase;cursor:pointer;transition:background .2s,transform .15s;margin-top:6px}
        .btn:hover{background:var(--gold);transform:translateY(-1px)}
        .err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:12px;padding:12px 14px;font-size:.85rem;font-weight:500;margin-bottom:20px}
        .back{display:block;text-align:center;margin-top:22px;font-size:.82rem;color:#9ca3af;text-decoration:none;transition:color .15s}
        .back:hover{color:var(--gold)}
    </style>
</head>
<body>
    <form class="login-card" method="POST" action="{{ url('/admin/login') }}">
        @csrf
        <div class="brand">
            <div class="brand-mark"><img src="{{ asset('logoic.png') }}" alt="Imprint Customs"></div>
            <div class="eyebrow">Imprint Customs</div>
            <h1>Admin Login</h1>
            <p>Sign in to manage your store</p>
        </div>

        @if($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@imprintcustoms.ph" autocomplete="username" required autofocus>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn">Log In</button>

        <a href="{{ url('/') }}" class="back">← Back to website</a>
    </form>
</body>
</html>
