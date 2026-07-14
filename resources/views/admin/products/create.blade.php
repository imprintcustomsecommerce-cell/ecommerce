@extends('admin.app')

@section('title', 'Create Product')

@section('content')

<form method="POST" action="{{ url('/admin/products/store') }}" enctype="multipart/form-data">
@csrf

<div class="page-header">
    <div>
        <h2>Add New Product</h2>
        <p>Create a product and connect it to categories.</p>
    </div>

    <button type="submit" class="save-btn">
        Save Product
    </button>
</div>

<div class="form-grid">

    <div class="card">
        <h3>Product Information</h3>

        {{-- CATEGORY FIRST --}}
        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->name }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Product Code</label>
            <input name="product_code" required placeholder="IC-001">
        </div>

        <div class="form-group">
            <label>Product Title</label>
            <input name="title" required placeholder="Premium Riding Jersey">
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" required>
        </div>

        <div class="form-group">
            <label>Sale Price <small>(optional — leave blank if not on sale; must be lower than Price)</small></label>
            <input type="number" step="0.01" min="0" name="sale_price" placeholder="e.g. 999">
        </div>

        <div class="form-group">
            <label>Stock Quantity <small>(leave blank for unlimited / not tracked)</small></label>
            <input type="number" min="0" step="1" name="stock_quantity" placeholder="e.g. 20">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="6"></textarea>
        </div>

        <label class="checkbox">
            <input type="checkbox" name="is_featured">
            Featured Product
        </label>
    </div>

    <div class="card">
        <h3>Product Images</h3>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image_default" accept="image/*" required onchange="previewImage(event, 'previewDefault')">
        </div>

        <div class="form-group">
            <label>Hover Image <small>(Optional)</small></label>
            <input type="file" name="image_hover" accept="image/*" onchange="previewImage(event, 'previewHover')">
        </div>

        <div class="preview-grid">
            <div class="preview-box">
                <img id="previewDefault">
                <span>Product Preview</span>
            </div>

            <div class="preview-box">
                <img id="previewHover">
                <span>Optional Hover Preview</span>
            </div>
        </div>
    </div>

</div>

</form>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
    align-items: center;
}

.save-btn {
    background: #a57c4c;
    color: white;
    border: none;
    padding: 14px 28px;
    border-radius: 14px;
    cursor: pointer;
    font-weight: 700;
}

.form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
}

.card {
    background: white;
    padding: 28px;
    border-radius: 18px;
    border: 1px solid #eee;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

input,
select,
textarea {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: 1px solid #ddd;
}

.checkbox {
    display: flex;
    gap: 10px;
    align-items: center;
}

.checkbox input {
    width: auto;
}

.preview-grid {
    display: grid;
    gap: 16px;
}

.preview-box {
    height: 180px;
    border: 2px dashed #ddd;
    border-radius: 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    color: #888;
    font-size: 0.85rem;
}

.preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: none;
}

@media(max-width: 900px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .page-header {
        flex-direction: column;
        gap: 20px;
        align-items: flex-start;
    }
}
</style>

<script>
function previewImage(event, previewId) {
    const file = event.target.files[0];

    if (!file) return;

    const reader = new FileReader();

    reader.onload = function () {
        const img = document.getElementById(previewId);
        img.src = reader.result;
        img.style.display = 'block';
    };

    reader.readAsDataURL(file);
}
</script>

@endsection