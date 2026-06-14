@extends('admin.app')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your store products, collaborations, orders, and sales')

@section('content')
<div class="dashboard-page">

    <div class="welcome-panel">
        <div>
            <p class="eyebrow">Admin Overview</p>
            <h2>Welcome back, Admin</h2>
            <p>Manage products, collaborations, orders, and website content from one clean dashboard.</p>
        </div>

        <a href="{{ url('/') }}" target="_blank" class="view-site-btn">
            View Website →
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👕</div>
            <div>
                <h3>Total Products</h3>
                <div class="stat-number">{{ $totalProducts ?? 0 }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🤝</div>
            <div>
                <h3>Collaborations</h3>
                <div class="stat-number">{{ $totalCollaborations ?? 0 }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div>
                <h3>Total Orders</h3>
                <div class="stat-number">{{ $totalOrders ?? 0 }}</div>
            </div>
        </div>

        <div class="stat-card warning">
            <div class="stat-icon">⏳</div>
            <div>
                <h3>Pending Orders</h3>
                <div class="stat-number">{{ $pendingOrders ?? 0 }}</div>
            </div>
        </div>

        <a href="{{ url('/admin/quotes') }}" class="stat-card" style="text-decoration:none;color:inherit">
            <div class="stat-icon">🎨</div>
            <div>
                <h3>Design Requests</h3>
                <div class="stat-number">{{ $designRequests ?? 0 }}</div>
                @if(($newDesignRequests ?? 0) > 0)
                    <span style="font-size:.72rem;font-weight:700;color:#1d4ed8">{{ $newDesignRequests }} new</span>
                @endif
            </div>
        </a>

        <div class="stat-card sales">
            <div class="stat-icon">₱</div>
            <div>
                <h3>Monthly Sales</h3>
                <div class="stat-number">₱{{ number_format($monthlySales ?? 0, 0) }}</div>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3>Quick Actions</h3>
                    <p>Common admin tasks</p>
                </div>
            </div>

            <div class="quick-actions">
                <a href="{{ url('/admin/products/create') }}" class="quick-action-btn">
                    <span class="icon">➕</span>
                    <span>Add Product</span>
                </a>

                <a href="{{ url('/admin/collaborations/create') }}" class="quick-action-btn">
                    <span class="icon">🤝</span>
                    <span>Add Collaboration</span>
                </a>

                <a href="{{ url('/admin/orders') }}" class="quick-action-btn">
                    <span class="icon">📦</span>
                    <span>View Orders</span>
                </a>

                <a href="{{ url('/admin/quotes') }}" class="quick-action-btn">
                    <span class="icon">🎨</span>
                    <span>Design Requests</span>
                </a>

                <a href="{{ url('/admin/reports') }}" class="quick-action-btn">
                    <span class="icon">📊</span>
                    <span>View Reports</span>
                </a>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h3>Store Status</h3>
                    <p>Current website health</p>
                </div>
            </div>

            <div class="status-list">
                <div class="status-item">
                    <span class="status-dot active"></span>
                    <span>Website is online</span>
                </div>
                <div class="status-item">
                    <span class="status-dot active"></span>
                    <span>Product API ready</span>
                </div>
                <div class="status-item">
                    <span class="status-dot muted"></span>
                    <span>Orders module pending setup</span>
                </div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>Recent Design Requests</h3>
                <p>Latest custom jacket designs from the Customize page</p>
            </div>
        </div>

        @if(!empty($recentDesignRequests) && count($recentDesignRequests))
            <div class="recent-list">
                @foreach($recentDesignRequests as $r)
                    <a href="{{ url('/admin/quotes') }}" class="recent-item">
                        <div class="recent-avatar">{{ strtoupper(substr($r->name, 0, 1)) }}</div>
                        <div class="recent-main">
                            <strong>{{ $r->name }}</strong>
                            <span class="recent-sub">{{ $r->phone }}{{ $r->print_method ? ' · '.$r->print_method : '' }}</span>
                        </div>
                        <span class="recent-status status-{{ $r->status }}">{{ ucfirst($r->status) }}</span>
                        <span class="recent-date">{{ \Carbon\Carbon::parse($r->created_at)->diffForHumans() }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <p style="color:#6b7280;font-size:.9rem">No design requests yet. They'll show up here once customers submit from the Customize page.</p>
        @endif
    </div>
</div>

<style>
.recent-list{display:flex;flex-direction:column;gap:10px}
.recent-item{display:flex;align-items:center;gap:14px;padding:12px 14px;border:1px solid #eceff3;border-radius:14px;text-decoration:none;color:#111827;transition:.18s ease}
.recent-item:hover{background:#f9fafb;border-color:#e2c9a6}
.recent-avatar{width:38px;height:38px;border-radius:50%;background:#a57c4c;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0}
.recent-main{display:flex;flex-direction:column;flex:1;min-width:0}
.recent-sub{font-size:.8rem;color:#6b7280}
.recent-status{font-size:.7rem;font-weight:700;padding:4px 10px;border-radius:20px;text-transform:uppercase;letter-spacing:.5px}
.recent-date{font-size:.78rem;color:#9ca3af;white-space:nowrap}
.status-new{background:#eff6ff;color:#1d4ed8}
.status-contacted{background:#fefce8;color:#a16207}
.status-quoted{background:#f5f3ff;color:#7c3aed}
.status-closed{background:#f3f4f6;color:#6b7280}
.dashboard-page {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.welcome-panel {
    background: linear-gradient(135deg, #111827, #1f2937);
    border-radius: 22px;
    padding: 28px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.eyebrow {
    color: #d2a15f;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.72rem;
    font-weight: 700;
    margin-bottom: 8px;
}

.welcome-panel h2 {
    font-size: 1.7rem;
    margin-bottom: 8px;
}

.welcome-panel p {
    color: #cbd5e1;
    line-height: 1.6;
}

.view-site-btn {
    background: #a57c4c;
    color: #fff;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 999px;
    font-weight: 700;
    white-space: nowrap;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(160px, 1fr));
    gap: 18px;
}

.stat-card {
    background: #fff;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 8px 24px rgba(15,17,23,0.06);
    border: 1px solid #eceff3;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 32px rgba(15,17,23,0.1);
}

.stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 15px;
    background: #f5efe7;
    color: #a57c4c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}

.stat-card.warning .stat-icon {
    background: #fff7ed;
}

.stat-card.sales .stat-icon {
    background: #ecfdf3;
}

.stat-card h3 {
    font-size: 0.72rem;
    color: #6b7280;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 850;
    color: #111827;
    line-height: 1;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
}

.panel {
    background: #fff;
    border-radius: 18px;
    padding: 24px;
    box-shadow: 0 8px 24px rgba(15,17,23,0.06);
    border: 1px solid #eceff3;
}

.panel-header {
    margin-bottom: 18px;
}

.panel-header h3 {
    font-size: 1.05rem;
    color: #111827;
    margin-bottom: 4px;
}

.panel-header p {
    font-size: 0.85rem;
    color: #6b7280;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(180px, 1fr));
    gap: 14px;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f9fafb;
    border: 1px solid #eceff3;
    padding: 16px;
    border-radius: 15px;
    text-decoration: none;
    color: #111827;
    font-weight: 700;
    transition: 0.2s ease;
}

.quick-action-btn:hover {
    background: #a57c4c;
    color: #fff;
    border-color: #a57c4c;
    transform: translateY(-2px);
}

.quick-action-btn .icon {
    font-size: 20px;
}

.status-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #374151;
    font-size: 0.92rem;
}

.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #9ca3af;
}

.status-dot.active {
    background: #22c55e;
    box-shadow: 0 0 0 5px rgba(34,197,94,0.12);
}

.status-dot.muted {
    background: #f59e0b;
    box-shadow: 0 0 0 5px rgba(245,158,11,0.12);
}

@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .welcome-panel {
        flex-direction: column;
        align-items: flex-start;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .stat-card {
        padding: 18px;
    }
}
</style>
@endsection