@extends('admin.app')

@section('title', 'Account')
@section('subtitle', 'Manage your admin login')

@section('content')

<div class="pw-page">
    <div class="pw-card">
        <h2>Change Password</h2>
        <p class="pw-sub">Logged in as <strong>{{ session('admin_name', 'Admin') }}</strong></p>

        @if($errors->any())
            <div class="pw-alert pw-error">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/admin/password') }}" autocomplete="off">
            @csrf

            <div class="pw-field">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
            </div>

            <div class="pw-field">
                <label for="new_password">New Password <span>(min 8 characters)</span></label>
                <input type="password" id="new_password" name="new_password" required minlength="8" autocomplete="new-password">
            </div>

            <div class="pw-field">
                <label for="new_password_confirmation">Confirm New Password</label>
                <input type="password" id="new_password_confirmation" name="new_password_confirmation" required minlength="8" autocomplete="new-password">
            </div>

            <button type="submit" class="pw-btn">Update Password</button>
        </form>
    </div>
</div>

<style>
.pw-page{max-width:480px}
.pw-card h2{font-size:1.25rem;margin-bottom:4px;color:#111827}
.pw-sub{color:#6b7280;font-size:.88rem;margin-bottom:22px}
.pw-field{margin-bottom:18px}
.pw-field label{display:block;font-size:.78rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:7px}
.pw-field label span{color:#9ca3af;font-weight:600;text-transform:none;letter-spacing:0}
.pw-field input{width:100%;padding:12px 14px;border:1.5px solid #e5e7eb;border-radius:12px;font-size:14px;font-family:inherit;transition:border-color .15s,box-shadow .15s}
.pw-field input:focus{outline:none;border-color:#a57c4c;box-shadow:0 0 0 3px rgba(165,124,76,.15)}
.pw-btn{background:#a57c4c;color:#fff;border:none;padding:13px 26px;border-radius:12px;font-weight:700;font-size:14px;cursor:pointer;transition:background .2s}
.pw-btn:hover{background:#8a6538}
.pw-alert{padding:12px 16px;border-radius:12px;margin-bottom:20px;font-size:.88rem}
.pw-error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
.pw-alert ul{margin:0;padding-left:18px}
</style>

@endsection
