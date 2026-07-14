@extends('admin.app')

@section('title', 'Edit Product')

@section('content')

<form method="POST" action="{{ url('/admin/products/update/' . $product->id) }}" enctype="multipart/form-data">
@csrf

<div class="page-header">
    <div>
        <h2>Edit Product</h2>
        <p>Update product details and images.</p>
    </div>

    <button type="submit" class="save-btn">
        Update Product
    </button>
</div>

@if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

<div class="form-grid">

    <div class="card">
        <h3>Product Information</h3>

        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->name }}" {{ $product->category == $category->name ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Product Code</label>
            <input name="product_code" value="{{ $product->product_code }}" required>
        </div>

        <div class="form-group">
            <label>Product Title</label>
            <input name="title" value="{{ $product->title }}" required>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
        </div>

        <div class="form-group">
            <label>Sale Price <small>(optional — leave blank if not on sale; must be lower than Price)</small></label>
            <input type="number" step="0.01" min="0" name="sale_price" value="{{ $product->sale_price }}" placeholder="e.g. 999">
        </div>

        <div class="form-group">
            <label>Stock Quantity <small>(leave blank for unlimited / not tracked)</small></label>
            <input type="number" min="0" step="1" name="stock_quantity" value="{{ $product->stock_quantity }}" placeholder="e.g. 20">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="6">{{ $product->description }}</textarea>
        </div>

        <label class="checkbox">
            <input type="checkbox" name="is_featured" {{ $product->is_featured ? 'checked' : '' }}>
            Featured Product
        </label>
    </div>

    <div class="card">
        <h3>Product Images</h3>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image_default" accept="image/*" onchange="previewImage(event, 'previewDefault')">
        </div>

        <div class="form-group">
            <label>Hover Image <small>(Optional)</small></label>
            <input type="file" name="image_hover" accept="image/*" onchange="previewImage(event, 'previewHover')">
        </div>

        <div class="preview-grid">
            <div class="preview-box">
                <img id="previewDefault" src="{{ asset($product->image_url_default) }}" style="display:block;">
                <span>Product Preview</span>
            </div>

            <div class="preview-box">
                <img id="previewHover" src="{{ asset($product->image_url_hover) }}" style="display:block;">
                <span>Hover Preview</span>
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

.success-message {
    background: #dcfce7;
    color: #15803d;
    padding: 14px 18px;
    border-radius: 12px;
    font-weight: 700;
    margin-bottom: 20px;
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