@extends('admin.app')

@section('title', 'Create Coupon')

@section('content')

<form method="POST" action="{{ url('/admin/coupons/store') }}">
@csrf

<div class="page-header">
    <div>
        <h2>Add New Coupon</h2>
        <p>Create a discount code customers can apply at checkout.</p>
    </div>

    <button type="submit" class="save-btn">
        Save Coupon
    </button>
</div>

@if ($errors->any())
    <div class="error-message">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <h3>Coupon Details</h3>

    <div class="form-group">
        <label>Code</label>
        <input name="code" required placeholder="e.g. IMPRINT10" value="{{ old('code') }}" style="text-transform:uppercase">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Discount Type</label>
            <select name="type" required>
                <option value="percent" {{ old('type') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount (₱)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Value</label>
            <input type="number" step="0.01" min="0.01" name="value" required value="{{ old('value') }}" placeholder="e.g. 10">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Minimum Order Amount <small>(optional)</small></label>
            <input type="number" step="0.01" min="0" name="min_order_amount" value="{{ old('min_order_amount') }}" placeholder="0">
        </div>

        <div class="form-group">
            <label>Usage Limit <small>(optional)</small></label>
            <input type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Unlimited">
        </div>
    </div>

    <div class="form-group">
        <label>Expiry Date <small>(optional)</small></label>
        <input type="date" name="expires_at" value="{{ old('expires_at') }}">
    </div>

    <label class="checkbox">
        <input type="checkbox" name="active" value="1" checked>
        Active
    </label>
</div>

</form>

<style>
.page-header { display: flex; justify-content: space-between; margin-bottom: 30px; align-items: center; }
.save-btn { background: #a57c4c; color: white; border: none; padding: 14px 28px; border-radius: 14px; cursor: pointer; font-weight: 700; }
.error-message { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; }
.error-message ul { margin: 0; padding-left: 18px; }
.card { background: white; padding: 28px; border-radius: 18px; border: 1px solid #eee; max-width: 640px; }
.form-group { margin-bottom: 20px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
label { display: block; margin-bottom: 8px; font-weight: 600; }
input, select, textarea { width: 100%; padding: 14px; border-radius: 12px; border: 1px solid #ddd; }
.checkbox { display: flex; gap: 10px; align-items: center; }
.checkbox input { width: auto; }
@media(max-width: 700px) { .form-row { grid-template-columns: 1fr; } }
</style>

@endsection
