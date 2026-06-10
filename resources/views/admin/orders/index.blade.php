@extends('admin.app')

@section('title', 'Orders')
@section('subtitle', 'View and manage customer orders')

@section('content')

<div class="orders-page">

    <div class="page-actions">
        <div>
            <h2>Orders</h2>
            <p>{{ $orders->count() }} order/s found</p>
        </div>
    </div>

    <div class="empty-state">
        <div class="empty-icon">📦</div>
        <h3>No orders yet</h3>
        <p>
            Your orders module is ready, but you do not have an orders table yet.
            Once checkout or inquiry orders are added, they will appear here.
        </p>

        <div class="coming-soon-box">
            <h4>Recommended next database tables:</h4>
            <ul>
                <li><strong>orders</strong> — customer order summary</li>
                <li><strong>order_items</strong> — products inside each order</li>
                <li><strong>customers</strong> — buyer information</li>
            </ul>
        </div>
    </div>

</div>

<style>
.orders-page {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.page-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.page-actions h2 {
    font-size: 1.5rem;
    margin-bottom: 4px;
}

.page-actions p {
    color: #6b7280;
    font-size: 0.9rem;
}

.empty-state {
    text-align: center;
    padding: 70px 24px;
    border: 1px dashed #d1d5db;
    border-radius: 22px;
    background: #fff;
}

.empty-icon {
    font-size: 46px;
    margin-bottom: 16px;
}

.empty-state h3 {
    font-size: 1.4rem;
    margin-bottom: 10px;
}

.empty-state p {
    color: #6b7280;
    max-width: 620px;
    margin: 0 auto 24px;
    line-height: 1.6;
}

.coming-soon-box {
    max-width: 520px;
    margin: 0 auto;
    text-align: left;
    background: #f9fafb;
    border: 1px solid #eceff3;
    border-radius: 16px;
    padding: 20px;
}

.coming-soon-box h4 {
    margin-bottom: 12px;
    color: #111827;
}

.coming-soon-box ul {
    padding-left: 20px;
    color: #4b5563;
    line-height: 1.8;
}

@media(max-width: 700px) {
    .empty-state {
        padding: 50px 18px;
    }
}
</style>

@endsection