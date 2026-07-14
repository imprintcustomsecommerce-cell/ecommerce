@extends('layouts.store')

@section('title', 'Create Account — Imprint Customs')

@push('styles')
<style>
    .auth-wrap{max-width:440px;margin:60px auto 100px;padding:0 24px}
    .auth-card{background:#fff;border:1px solid var(--line);border-radius:24px;padding:40px 36px;box-shadow:0 8px 30px rgba(0,0,0,.04)}
    .auth-head{text-align:center}
    .auth-badge{width:56px;height:56px;border-radius:16px;overflow:hidden;margin:0 auto 16px;background:#0a0a0a;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px rgba(165,124,76,.25)}
    .auth-badge img{width:100%;height:100%;object-fit:cover}
    .auth-card h1{font-size:1.6rem;font-weight:800;margin-bottom:6px}
    .auth-card .sub{color:var(--muted);font-size:.9rem;margin-bottom:28px}
    .auth-errors{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;padding:12px 16px;border-radius:12px;font-size:.85rem;margin-bottom:20px}
    .auth-errors ul{margin:0;padding-left:18px}
    .auth-form .field{margin-bottom:18px}
    .auth-form label{display:block;font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:7px}
    .auth-form input{width:100%;padding:12px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:14px;font-family:var(--font);transition:border-color .15s,box-shadow .15s}
    .auth-form input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px var(--gold-light,rgba(165,124,76,.12))}
    .auth-submit{width:100%;padding:14px;background:#0a0a0a;color:#fff;border:none;border-radius:40px;font-size:14px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;cursor:pointer;transition:background .2s;margin-top:6px}
    .auth-submit:hover{background:var(--gold)}
    .auth-switch{text-align:center;font-size:.88rem;color:#666;margin-top:24px}
    .auth-switch a{color:var(--gold);font-weight:700;text-decoration:none}
    .auth-switch a:hover{text-decoration:underline}
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>Create Your Account</h1>
    <p>Join Imprint Customs to track orders and save your favorites.</p>
</div>

<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-head">
            <div class="auth-badge"><img src="{{ asset('logoic.png') }}" alt="Imprint Customs"></div>
            <h1>Sign Up</h1>
            <p class="sub">Enter your details below to create your account.</p>
        </div>

        @if ($errors->any())
            <div class="auth-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="auth-form" method="POST" action="{{ route('register') }}">
            @csrf
            <div class="field">
                <label for="name">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Full name">
            </div>
            <div class="field">
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Password">
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password">
            </div>
            <button type="submit" class="auth-submit">Create Account</button>
        </form>

        <div class="auth-switch">
            Already have an account? <a href="{{ route('login') }}">Log in</a>
        </div>
    </div>
</div>
@endsection
