<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Imprint Customs</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;background:#0f1117;color:#1f2937;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .login-card{width:100%;max-width:400px;background:#fff;border-radius:20px;padding:40px 34px;box-shadow:0 30px 70px rgba(0,0,0,.45)}
        .brand{text-align:center;margin-bottom:28px}
        .brand-mark{width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,#a57c4c,#d2a15f);display:flex;align-items:center;justify-content:center;font-weight:800;color:#111;font-size:1.3rem;margin:0 auto 14px}
        .brand h1{font-size:1.3rem;color:#111827}
        .brand p{font-size:.85rem;color:#6b7280;margin-top:4px}
        .field{margin-bottom:18px}
        .field label{display:block;font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:7px}
        .field input{width:100%;padding:13px 14px;border:1.5px solid #e5e7eb;border-radius:12px;font-size:14px;font-family:inherit;transition:border-color .15s,box-shadow .15s}
        .field input:focus{outline:none;border-color:#a57c4c;box-shadow:0 0 0 3px rgba(165,124,76,.15)}
        .btn{width:100%;padding:14px;background:#a57c4c;color:#fff;border:none;border-radius:12px;font-weight:700;font-size:15px;cursor:pointer;transition:background .2s;margin-top:4px}
        .btn:hover{background:#8a6538}
        .err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;border-radius:10px;padding:11px 14px;font-size:.85rem;font-weight:500;margin-bottom:20px}
        .back{display:block;text-align:center;margin-top:20px;font-size:.82rem;color:#6b7280;text-decoration:none}
        .back:hover{color:#a57c4c}
    </style>
</head>
<body>
    <form class="login-card" method="POST" action="{{ url('/admin/login') }}">
        @csrf
        <div class="brand">
            <div class="brand-mark">IC</div>
            <h1>Admin Login</h1>
            <p>Imprint Customs Management Panel</p>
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
