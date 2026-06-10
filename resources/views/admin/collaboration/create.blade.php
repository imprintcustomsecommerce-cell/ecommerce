@extends('admin.app')

@section('title', 'Create Collaboration')
@section('subtitle', 'Add a new collaboration product')

@section('content')

<form method="POST" action="{{ url('/admin/collaborations/store') }}" enctype="multipart/form-data">
@csrf

<div class="page-header">
    <div>
        <h2>Create Collaboration</h2>
        <p>Add limited edition collaboration items.</p>
    </div>

    <button type="submit" class="save-btn">
        Save Collaboration
    </button>
</div>

<div class="form-grid">

    <div class="card">
        <h3>Collaboration Information</h3>

        <div class="form-group">
            <label>Product Code</label>
            <input name="product_code" required placeholder="COLLAB-001">
        </div>

        <div class="form-group">
            <label>Title</label>
            <input name="title" required placeholder="Makina x Imprint Customs Tee">
        </div>

        <div class="form-group">
            <label>Brand / Partner</label>
            <input name="brand" required placeholder="Makina">
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" required placeholder="1300">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="6" placeholder="Describe the collaboration item..."></textarea>
        </div>
    </div>

    <div class="card">
        <h3>Image & Settings</h3>

        <div class="form-group">
            <label>Collaboration Image</label>
            <input type="file" name="image_url" accept="image/*" required onchange="previewImage(event, 'previewCollab')">
        </div>

        <div class="form-group">
            <label>Display Order</label>
            <input type="number" name="display_order" value="0">
        </div>

        <label class="checkbox">
            <input type="checkbox" name="is_limited" checked>
            Limited Edition
        </label>

        <div class="preview-box">
            <img id="previewCollab">
            <span>Image Preview</span>
        </div>
    </div>

</div>

</form>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    align-items: center;
    margin-bottom: 24px;
}

.page-header p {
    color: #6b7280;
    margin-top: 6px;
}

.save-btn {
    background: #a57c4c;
    color: #fff;
    border: none;
    padding: 13px 22px;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
}

.form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
}

.card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 18px;
    padding: 24px;
}

.card h3 {
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 700;
    color: #374151;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    outline: none;
    font-size: 0.95rem;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #a57c4c;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 700;
    margin-bottom: 20px;
}

.checkbox input {
    width: auto;
}

.preview-box {
    height: 230px;
    border: 2px dashed #d1d5db;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 0.9rem;
    text-align: center;
    overflow: hidden;
    position: relative;
}

.preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
}

.preview-box span {
    position: absolute;
}

@media(max-width: 900px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

<script>
function previewImage(event, previewId) {
    const file = event.target.files[0];

    if (!file) {
        return;
    }

    const reader = new FileReader();

    reader.onload = function () {
        const img = document.getElementById(previewId);
        img.src = reader.result;
        img.style.display = 'block';

        const span = img.parentElement.querySelector('span');
        if (span) {
            span.style.display = 'none';
        }
    };

    reader.readAsDataURL(file);
}
</script>

@endsection