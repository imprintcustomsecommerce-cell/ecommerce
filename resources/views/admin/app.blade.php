<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - @yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('logoic.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f4f5f7;
            color: #1f2937;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 270px;
            background: #0f1117;
            color: #fff;
            position: fixed;
            inset: 0 auto 0 0;
            overflow-y: auto;
            border-right: 1px solid rgba(255,255,255,0.08);
            display: flex;
            flex-direction: column;
        }

        .sidebar-footer {
            margin-top: auto; /* pin to the bottom of the sidebar */
            padding: 16px 18px;
            border-top: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-footer .admin-avatar {
            flex-shrink: 0;
            background: #a57c4c;
        }
        .sidebar-footer .sf-name {
            flex: 1;
            min-width: 0;
            font-weight: 600;
            font-size: 0.85rem;
            color: #e5e7eb;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-header {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(135deg, #a57c4c, #d2a15f);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #111;
            margin-bottom: 12px;
            box-shadow: 0 8px 20px rgba(165,124,76,.3);
        }

        .brand-mark img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-header h2 {
            font-size: 1.05rem;
            color: #fff;
        }

        .sidebar-header p {
            font-size: 0.78rem;
            color: #8b949e;
            margin-top: 4px;
        }

        .nav-menu {
            padding: 18px 12px;
        }

        .nav-label {
            padding: 14px 14px 8px;
            font-size: 0.68rem;
            color: #6b7280;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .nav-item {
            padding: 13px 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #c9d1d9;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 6px;
            transition: 0.2s ease;
            font-size: 0.92rem;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
            transform: translateX(2px);
        }

        .nav-item.active {
            background: #a57c4c;
            color: #fff;
            box-shadow: 0 10px 22px rgba(165,124,76,0.25);
        }

        .nav-item .icon {
            font-size: 19px;
            width: 24px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            margin-left: 270px;
            padding: 24px;
        }

        .top-bar {
            background: #fff;
            border-radius: 18px;
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(15,17,23,0.06);
            border: 1px solid #eceff3;
        }

        .page-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #111827;
        }

        .page-subtitle {
            font-size: 0.85rem;
            color: #6b7280;
            margin-top: 4px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #111827;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .admin-name {
            font-weight: 600;
            color: #111827;
            font-size: 0.9rem;
        }

        .logout-btn {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            padding: 9px 15px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: #fecaca;
        }

        .content {
            background: #fff;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 8px 24px rgba(15,17,23,0.06);
            border: 1px solid #eceff3;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .alert-success {
            background: #ecfdf3;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 78px;
            }

            .sidebar-header {
                padding: 22px 14px;
                display: flex;
                justify-content: center;
            }

            .brand-mark {
                margin-bottom: 0;
            }

            .sidebar-header h2,
            .sidebar-header p,
            .nav-label,
            .nav-item span:last-child {
                display: none;
            }

            .nav-menu {
                padding: 16px 10px;
            }

            .nav-item {
                justify-content: center;
                padding: 14px 8px;
            }

            .sidebar-footer {
                flex-wrap: wrap;
                justify-content: center;
                padding: 14px 8px;
            }

            .sidebar-footer .sf-name {
                display: none;
            }

            .main-content {
                margin-left: 78px;
                padding: 16px;
            }

            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .user-info {
                width: 100%;
                justify-content: space-between;
            }

            .content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="brand-mark"><img src="{{ asset('logoic.png') }}" alt="Imprint Customs"></div>
                <h2>Imprint Customs</h2>
                <p>Admin Management Panel</p>
            </div>

            <nav class="nav-menu">
                <div class="nav-label">Main</div>

                <a href="{{ url('/dashboard') }}" class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/admin/products') }}" class="nav-item {{ request()->is('admin/products*') ? 'active' : '' }}">
                    <span class="icon">👕</span>
                    <span>Products</span>
                </a>

                <a href="{{ url('/admin/collaborations') }}" class="nav-item {{ request()->is('admin/collaborations*') ? 'active' : '' }}">
                    <span class="icon">🤝</span>
                    <span>Collaborations</span>
                </a>

                <a href="{{ url('/admin/quotes') }}" class="nav-item {{ request()->is('admin/quotes*') ? 'active' : '' }}">
    <span class="icon">🎨</span>
    <span>Design Requests</span>
</a>

                <a href="{{ url('/admin/orders') }}" class="nav-item {{ request()->is('admin/orders*') ? 'active' : '' }}">
    <span class="icon">📦</span>
    <span>Orders</span>
</a>

<a href="{{ url('/admin/coupons') }}" class="nav-item {{ request()->is('admin/coupons*') ? 'active' : '' }}">
    <span class="icon">🏷️</span>
    <span>Coupons</span>
</a>

<a href="{{ url('/admin/reports') }}" class="nav-item {{ request()->is('admin/reports*') ? 'active' : '' }}">
    <span class="icon">📉</span>
    <span>Reports</span>
</a>

<a href="{{ url('/admin/pancake') }}" class="nav-item {{ request()->is('admin/pancake*') ? 'active' : '' }}">
    <span class="icon">🥞</span>
    <span>Pancake</span>
</a>

<div class="nav-label">System</div>

                <a href="{{ url('/admin/password') }}" class="nav-item {{ request()->is('admin/password*') ? 'active' : '' }}">
                    <span class="icon">🔑</span>
                    <span>Account</span>
                </a>

                <a href="{{ url('/admin/settings') }}" class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
                    <span class="icon">⚙️</span>
                    <span>Settings</span>
                </a>
            </nav>

            @php
                $adminName = session('admin_name', 'Admin');
                $initials = collect(explode(' ', trim($adminName)))->filter()->take(2)->map(fn($w) => strtoupper($w[0]))->implode('');
            @endphp
            <div class="sidebar-footer">
                <div class="admin-avatar">{{ $initials ?: 'AD' }}</div>
                <span class="sf-name">{{ $adminName }}</span>
                <form method="POST" action="{{ url('/admin/logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            <div class="top-bar">
                <div>
                    <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                    <p class="page-subtitle">@yield('subtitle', 'Manage your website content and store data')</p>
                </div>
            </div>

            <section class="content">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>