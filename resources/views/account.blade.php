@extends('layouts.store')

@section('title', 'My Account — Imprint Customs')

@push('styles')
<style>
    .acc-wrap{max-width:1000px;margin:40px auto 100px;padding:0 40px;display:grid;grid-template-columns:280px 1fr;gap:36px;align-items:start}
    .acc-side{background:#fff;border:1px solid var(--line);border-radius:20px;padding:28px 24px}
    .acc-avatar{width:64px;height:64px;border-radius:50%;background:#0a0a0a;color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;margin-bottom:14px}
    .acc-side h2{font-size:1.1rem;font-weight:700;margin-bottom:2px}
    .acc-side p{font-size:.85rem;color:var(--muted);margin-bottom:20px;word-break:break-all}
    .acc-logout{width:100%;padding:11px;background:#fff;border:1.5px solid #e5e5e5;color:#b91c1c;border-radius:30px;font-size:.78rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase;cursor:pointer;transition:all .2s}
    .acc-logout:hover{background:#fef2f2;border-color:#fecaca}

    .acc-main{display:flex;flex-direction:column;gap:24px}
    .acc-card{background:#fff;border:1px solid var(--line);border-radius:20px;padding:28px 30px}
    .acc-card h3{font-size:1.05rem;font-weight:800;margin-bottom:18px}
    .acc-status{background:#ecfdf5;color:#166534;border:1px solid #a7f3d0;padding:10px 16px;border-radius:12px;font-size:.82rem;margin-bottom:16px}
    .acc-errors{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;padding:10px 16px;border-radius:12px;font-size:.82rem;margin-bottom:16px}
    .acc-errors ul{margin:0;padding-left:18px}
    .acc-form .field{margin-bottom:16px}
    .acc-form label{display:block;font-size:.75rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:6px}
    .acc-form input{width:100%;max-width:360px;padding:11px 14px;border:1.5px solid var(--line);border-radius:12px;font-size:14px;font-family:var(--font)}
    .acc-form input:focus{outline:none;border-color:var(--gold)}
    .acc-save{padding:11px 28px;background:#0a0a0a;color:#fff;border:none;border-radius:30px;font-size:.78rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase;cursor:pointer;transition:background .2s}
    .acc-save:hover{background:var(--gold)}

    .acc-orders table{width:100%;border-collapse:collapse;font-size:.88rem}
    .acc-orders th{text-align:left;color:#888;font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;padding-bottom:10px;border-bottom:1px solid var(--line)}
    .acc-orders td{padding:14px 0;border-bottom:1px solid #f2f2f2}
    .acc-orders a{color:var(--gold);font-weight:700;text-decoration:none}
    .acc-orders a:hover{text-decoration:underline}
    .order-status{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700;text-transform:capitalize;background:#f0f0f0;color:#555}
    .order-status.pending{background:#fef3c7;color:#92400e}
    .order-status.processing{background:#dbeafe;color:#1e40af}
    .order-status.shipped{background:#e0e7ff;color:#3730a3}
    .order-status.delivered{background:#dcfce7;color:#166534}
    .order-status.cancelled{background:#fee2e2;color:#991b1b}
    .acc-empty{text-align:center;padding:32px 0;color:#888;font-size:.9rem}

    @media(max-width:800px){.acc-wrap{grid-template-columns:1fr;padding:0 24px}}
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>My Account</h1>
    <p>Manage your profile and track your orders.</p>
</div>

<div class="acc-wrap">
    <aside class="acc-side">
        <div class="acc-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <h2>{{ $user->name }}</h2>
        <p>{{ $user->email }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="acc-logout">Log Out</button>
        </form>
    </aside>

    <div class="acc-main">
        <div class="acc-card acc-orders">
            <h3>Order History</h3>
            @if ($orders->isEmpty())
                <div class="acc-empty">You haven't placed any orders yet.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($order->created_at)->format('M d, Y') }}</td>
                            <td>₱{{ number_format($order->total, 2) }}</td>
                            <td><span class="order-status {{ $order->order_status }}">{{ $order->order_status }}</span></td>
                            <td><a href="{{ route('order.confirmation', $order->order_number) }}">View</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="acc-card">
            <h3>Profile Information</h3>

            @if (session('status') === 'profile-updated')
                <div class="acc-status">Profile updated successfully.</div>
            @endif

            @if ($errors->has('name') || $errors->has('email'))
                <div class="acc-errors">
                    <ul>
                        @foreach (array_merge($errors->get('name'), $errors->get('email')) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="acc-form" method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="name">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                </div>
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                </div>
                <button type="submit" class="acc-save">Save Changes</button>
            </form>
        </div>

        <div class="acc-card">
            <h3>Change Password</h3>

            @if (session('status') === 'password-updated')
                <div class="acc-status">Password updated successfully.</div>
            @endif

            @if ($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation'))
                <div class="acc-errors">
                    <ul>
                        @foreach (array_merge($errors->get('current_password'), $errors->get('password'), $errors->get('password_confirmation')) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="acc-form" method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')
                <div class="field">
                    <label for="current_password">Current password</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
                </div>
                <div class="field">
                    <label for="new_password">New password</label>
                    <input id="new_password" type="password" name="password" required autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="new_password_confirmation">Confirm new password</label>
                    <input id="new_password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
                <button type="submit" class="acc-save">Update Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
