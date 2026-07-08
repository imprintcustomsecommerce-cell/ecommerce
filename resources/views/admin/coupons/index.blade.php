@extends('admin.app')

@section('title', 'Coupons')
@section('subtitle', 'Manage discount codes for checkout')

@section('content')

<div class="products-page">

    <div class="page-actions">
        <div>
            <h2>Coupons</h2>
            <p>{{ $coupons->count() }} coupon/s found</p>
        </div>

        <a href="{{ url('/admin/coupons/create') }}" class="add-btn">
            + Add Coupon
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($coupons->count() > 0)

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Discount</th>
                        <th>Min Order</th>
                        <th>Usage</th>
                        <th>Expires</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($coupons as $coupon)
                        <tr>
                            <td><strong>{{ $coupon->code }}</strong></td>
                            <td>{{ $coupon->type === 'percent' ? rtrim(rtrim(number_format($coupon->value, 2), '0'), '.').'%' : '₱'.number_format($coupon->value, 0) }}</td>
                            <td>{{ $coupon->min_order_amount > 0 ? '₱'.number_format($coupon->min_order_amount, 0) : '—' }}</td>
                            <td>{{ $coupon->used_count }}{{ $coupon->usage_limit ? ' / '.$coupon->usage_limit : '' }}</td>
                            <td>{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}</td>
                            <td>
                                @if($coupon->active)
                                    <span class="yes">Active</span>
                                @else
                                    <span class="no">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <form method="POST" action="{{ url('/admin/coupons/'.$coupon->id.'/toggle') }}">
                                        @csrf
                                        <button type="submit" class="edit-btn">{{ $coupon->active ? 'Deactivate' : 'Activate' }}</button>
                                    </form>
                                    <form method="POST" action="{{ url('/admin/coupons/'.$coupon->id) }}" onsubmit="return confirm('Delete this coupon?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else

        <div class="empty-state">
            <h3>No coupons yet</h3>
            <p>Create a discount code to offer at checkout.</p>
            <a href="{{ url('/admin/coupons/create') }}" class="add-btn">
                Add Coupon
            </a>
        </div>

    @endif

</div>

<style>
.products-page { display: flex; flex-direction: column; gap: 24px; }
.page-actions { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
.add-btn { background: #a57c4c; color: white; text-decoration: none; padding: 12px 18px; border-radius: 12px; font-weight: 700; }
.success-message { background: #dcfce7; color: #15803d; padding: 14px 18px; border-radius: 12px; font-weight: 700; }
.table-wrap { overflow-x: auto; border: 1px solid #eceff3; border-radius: 16px; }
table { width: 100%; border-collapse: collapse; min-width: 800px; }
thead { background: #f9fafb; }
th { text-align: left; padding: 14px 16px; font-size: 0.75rem; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }
td { padding: 16px; border-top: 1px solid #eceff3; vertical-align: middle; font-size: 0.9rem; }
.yes { color: #15803d; background: #dcfce7; padding: 6px 10px; border-radius: 999px; font-weight: 700; font-size: 0.78rem; }
.no { color: #6b7280; background: #f3f4f6; padding: 6px 10px; border-radius: 999px; font-weight: 700; font-size: 0.78rem; }
.action-buttons { display: flex; gap: 8px; align-items: center; }
.edit-btn { background: #2563eb; color: white; padding: 8px 12px; border-radius: 10px; border: none; cursor: pointer; font-weight: 700; font-size: 0.78rem; }
.delete-btn { background: #dc2626; color: white; border: none; padding: 8px 12px; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: 0.78rem; }
.empty-state { text-align: center; padding: 60px 20px; border: 1px dashed #d1d5db; border-radius: 18px; }
@media(max-width: 700px) { .page-actions { flex-direction: column; align-items: flex-start; } }
</style>

@endsection
