@extends('admin.app')

@section('title', 'Settings')
@section('subtitle', 'Store contact info, notifications, and social links')

@section('content')

<form method="POST" action="{{ url('/admin/settings') }}">
@csrf

<div class="page-header">
    <div>
        <h2>Store Settings</h2>
        <p>These control contact details and notification email shown across the site.</p>
    </div>

    <button type="submit" class="save-btn">
        Save Settings
    </button>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="error-message">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-grid">

    <div class="card">
        <h3>Contact Information</h3>

        <div class="form-group">
            <label>Store Email</label>
            <input type="email" name="store_email" value="{{ old('store_email', $settings['store_email'] ?? '') }}" placeholder="sales@imprintcustoms.ph">
        </div>

        <div class="form-group">
            <label>Primary Phone</label>
            <input name="store_phone_primary" value="{{ old('store_phone_primary', $settings['store_phone_primary'] ?? '') }}" placeholder="0917-133-6688">
        </div>

        <div class="form-group">
            <label>Secondary Phone <small>(optional)</small></label>
            <input name="store_phone_secondary" value="{{ old('store_phone_secondary', $settings['store_phone_secondary'] ?? '') }}" placeholder="0917-882-1288">
        </div>

        <div class="form-group">
            <label>Store Address</label>
            <textarea name="store_address" rows="3" placeholder="322-B Marcos Highway, Brgy. Mayamot, Antipolo City">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="card">
        <h3>Notifications</h3>

        <div class="form-group">
            <label>Order Notification Email <small>(where new orders are sent)</small></label>
            <input type="email" name="order_notification_email" value="{{ old('order_notification_email', $settings['order_notification_email'] ?? '') }}" placeholder="sales@imprintcustoms.ph">
        </div>

        <div class="form-group">
            <label>Announcement Bar Text <small>(optional)</small></label>
            <input name="announcement_text" value="{{ old('announcement_text', $settings['announcement_text'] ?? '') }}" placeholder="Free shipping on orders over ₱2,500">
        </div>
    </div>

    <div class="card">
        <h3>Social Links</h3>

        <div class="form-group">
            <label>Facebook URL</label>
            <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://facebook.com/imprintcustomsph">
        </div>

        <div class="form-group">
            <label>Instagram URL</label>
            <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}" placeholder="https://instagram.com/imprintcustomsph">
        </div>

        <div class="form-group">
            <label>YouTube URL</label>
            <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}">
        </div>

        <div class="form-group">
            <label>TikTok URL</label>
            <input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}">
        </div>
    </div>

</div>

</form>

<style>
.page-header { display: flex; justify-content: space-between; margin-bottom: 30px; align-items: center; }
.save-btn { background: #a57c4c; color: white; border: none; padding: 14px 28px; border-radius: 14px; cursor: pointer; font-weight: 700; }
.success-message { background: #dcfce7; color: #15803d; padding: 14px 18px; border-radius: 12px; font-weight: 700; margin-bottom: 20px; }
.error-message { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; }
.error-message ul { margin: 0; padding-left: 18px; }
.form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
.card { background: white; padding: 28px; border-radius: 18px; border: 1px solid #eee; }
.form-group { margin-bottom: 20px; }
label { display: block; margin-bottom: 8px; font-weight: 600; }
input, textarea { width: 100%; padding: 14px; border-radius: 12px; border: 1px solid #ddd; }
@media(max-width: 900px) {
    .form-grid { grid-template-columns: 1fr; }
    .page-header { flex-direction: column; gap: 20px; align-items: flex-start; }
}
</style>

@endsection
