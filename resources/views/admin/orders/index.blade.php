@extends('admin.app')

@section('title', 'Orders')
@section('subtitle', 'View and manage customer orders')

@section('content')

<div class="orders-page">

    <div class="page-actions">
        <div>
            <h2>Orders</h2>
            <p>{{ $orders->total() }} order/s found</p>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No orders yet</h3>
            <p>When a customer checks out from the store, their order will appear here.</p>
        </div>
    @else
        <div class="table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Ship To</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $o)
                        <tr>
                            <td class="nowrap"><strong>{{ $o->order_number }}</strong></td>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($o->created_at)->format('M d, Y') }}<br>
                                <span class="muted">{{ \Carbon\Carbon::parse($o->created_at)->format('g:i A') }}</span></td>
                            <td>
                                <strong>{{ $o->customer_name }}</strong><br>
                                <a href="tel:{{ $o->customer_phone }}">{{ $o->customer_phone }}</a><br>
                                <a href="mailto:{{ $o->customer_email }}" class="muted">{{ $o->customer_email }}</a>
                            </td>
                            <td class="addr">{{ $o->shipping_address }}@if($o->notes)<br><span class="muted">📝 {{ $o->notes }}</span>@endif</td>
                            <td class="nowrap">{{ $o->item_count }} pc/s</td>
                            <td class="nowrap"><strong>₱{{ number_format($o->total, 0) }}</strong></td>
                            <td class="nowrap">
                                @if($o->payment_status === 'paid')
                                    <span class="pay-badge pay-paid">Paid</span>
                                @else
                                    <span class="pay-badge pay-pending">Pending</span>
                                @endif
                                <br><span class="muted" style="font-size:.78rem">{{ $o->payment_method }}</span>
                            </td>
                            <td>
                                <form method="POST" action="{{ url('/admin/orders/'.$o->id.'/status') }}">
                                    @csrf
                                    <select name="order_status" onchange="this.form.submit()" class="status-select status-{{ $o->order_status }}">
                                        @foreach(['pending'=>'Pending','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $val=>$label)
                                            <option value="{{ $val }}" @selected($o->order_status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="pager">
                @if($orders->onFirstPage())
                    <span class="pager-btn disabled">← Prev</span>
                @else
                    <a class="pager-btn" href="{{ $orders->previousPageUrl() }}">← Prev</a>
                @endif
                <span class="pager-info">Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>
                @if($orders->hasMorePages())
                    <a class="pager-btn" href="{{ $orders->nextPageUrl() }}">Next →</a>
                @else
                    <span class="pager-btn disabled">Next →</span>
                @endif
            </div>
        @endif
    @endif

</div>

<style>
.orders-page{display:flex;flex-direction:column;gap:24px}
.page-actions{display:flex;justify-content:space-between;align-items:center}
.page-actions h2{font-size:1.5rem;margin-bottom:4px}
.page-actions p{color:#6b7280;font-size:.9rem}
.empty-state{text-align:center;padding:70px 24px;border:1px dashed #d1d5db;border-radius:22px;background:#fff}
.empty-icon{font-size:46px;margin-bottom:16px}
.empty-state h3{font-size:1.4rem;margin-bottom:10px}
.empty-state p{color:#6b7280;max-width:620px;margin:0 auto;line-height:1.6}
.table-wrap{overflow-x:auto;border:1px solid #eceff3;border-radius:16px}
.orders-table{width:100%;border-collapse:collapse;font-size:.88rem;background:#fff}
.orders-table th{text-align:left;padding:14px 16px;background:#f9fafb;color:#6b7280;font-size:.72rem;letter-spacing:1px;text-transform:uppercase;border-bottom:1px solid #eceff3}
.orders-table td{padding:14px 16px;border-bottom:1px solid #f1f3f5;vertical-align:top}
.orders-table tr:last-child td{border-bottom:none}
.orders-table a{color:#a57c4c;text-decoration:none}
.muted{color:#9ca3af}
.nowrap{white-space:nowrap}
.addr{max-width:240px;color:#4b5563;line-height:1.5;font-size:.84rem}
.status-select{padding:7px 10px;border-radius:10px;border:1px solid #ddd;font-weight:600;font-size:.8rem;cursor:pointer}
.status-pending{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
.status-processing{background:#fefce8;color:#a16207;border-color:#fde68a}
.status-shipped{background:#f5f3ff;color:#7c3aed;border-color:#ddd6fe}
.status-delivered{background:#ecfdf5;color:#047857;border-color:#a7f3d0}
.status-cancelled{background:#fef2f2;color:#b91c1c;border-color:#fecaca}
.pay-badge{display:inline-block;padding:5px 10px;border-radius:999px;font-weight:700;font-size:.75rem}
.pay-paid{background:#ecfdf5;color:#047857}
.pay-pending{background:#f3f4f6;color:#6b7280}
.pager{display:flex;align-items:center;justify-content:center;gap:16px;padding:8px 0}
.pager-btn{padding:9px 18px;border:1px solid #d1d5db;border-radius:10px;font-weight:600;font-size:.85rem;color:#111;text-decoration:none;background:#fff}
.pager-btn:hover{border-color:#a57c4c;color:#a57c4c}
.pager-btn.disabled{color:#c7ccd1;background:#f9fafb;pointer-events:none}
.pager-info{color:#6b7280;font-size:.85rem;font-weight:600}
</style>

@endsection
