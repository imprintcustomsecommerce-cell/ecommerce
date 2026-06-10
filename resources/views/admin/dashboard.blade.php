@extends('admin.app')

@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Products</h3>
        <div class="stat-number">0</div>
    </div>
    <div class="stat-card">
        <h3>Collaborations</h3>
        <div class="stat-number">0</div>
    </div>
    <div class="stat-card">
        <h3>Total Orders</h3>
        <div class="stat-number">0</div>
    </div>
    <div class="stat-card">
        <h3>Pending Orders</h3>
        <div class="stat-number">0</div>
    </div>
    <div class="stat-card">
        <h3>Monthly Sales</h3>
        <div class="stat-number">₱0</div>
    </div>
</div>

<div style="margin-top: 30px;">
    <h3 style="margin-bottom: 20px;">Quick Actions</h3>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="#" class="quick-action-btn">
            <span class="icon">➕</span>
            Add Product
        </a>
        <a href="#" class="quick-action-btn">
            <span class="icon">🤝</span>
            Add Collaboration
        </a>
        <a href="#" class="quick-action-btn">
            <span class="icon">📦</span>
            View Orders
        </a>
        <a href="#" class="quick-action-btn">
            <span class="icon">📊</span>
            View Reports
        </a>
    </div>
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border: 1px solid #eee;
    text-align: center;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.stat-card h3 {
    font-size: 0.85rem;
    color: #666;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: #a57c4c;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid #eee;
    padding: 12px 24px;
    border-radius: 12px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    transition: all 0.2s;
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
</style>
@endsection