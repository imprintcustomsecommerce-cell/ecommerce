@extends('admin.app')

@section('title', 'Products')
@section('subtitle', 'Manage all product listings')

@section('content')

<div class="products-page">

    <div class="page-actions">
        <div>
            <h2>Products</h2>
            <p>{{ $products->count() }} product/s found</p>
        </div>

        <a href="{{ url('/admin/products/create') }}" class="add-btn">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($products->count() > 0)

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->image_url_default)
                                    <img src="{{ asset($product->image_url_default) }}" class="product-thumb">
                                @else
                                    <div class="no-image">No Image</div>
                                @endif
                            </td>

                            <td>
                                <strong>{{ $product->title }}</strong>
                                <p>{{ Str::limit($product->description, 60) }}</p>
                            </td>

                            <td>{{ $product->product_code }}</td>

                            <td>
                                <span class="category-badge">
                                    {{ $product->category }}
                                </span>
                            </td>

                            <td>₱{{ number_format($product->price, 2) }}</td>

                            <td>
                                @if(is_null($product->stock_quantity))
                                    <span class="no">Unlimited</span>
                                @elseif($product->stock_quantity <= 0)
                                    <span class="stock-out">Out of Stock</span>
                                @elseif($product->stock_quantity <= 5)
                                    <span class="stock-low">{{ $product->stock_quantity }} left</span>
                                @else
                                    <span class="yes">{{ $product->stock_quantity }}</span>
                                @endif
                            </td>

                            <td>
                                @if($product->is_featured)
                                    <span class="yes">Yes</span>
                                @else
                                    <span class="no">No</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a href="{{ url('/admin/products/edit/' . $product->id) }}" class="edit-btn">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ url('/admin/products/delete/' . $product->id) }}" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>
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
            <h3>No products yet</h3>
            <p>Create your first product to start managing your store.</p>
            <a href="{{ url('/admin/products/create') }}" class="add-btn">
                Add Product
            </a>
        </div>

    @endif

</div>

<style>
.products-page {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.page-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
}

.add-btn {
    background: #a57c4c;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 12px;
    font-weight: 700;
}

.success-message {
    background: #dcfce7;
    color: #15803d;
    padding: 14px 18px;
    border-radius: 12px;
    font-weight: 700;
}

.table-wrap {
    overflow-x: auto;
    border: 1px solid #eceff3;
    border-radius: 16px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

thead {
    background: #f9fafb;
}

th {
    text-align: left;
    padding: 14px 16px;
    font-size: 0.75rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 1px;
}

td {
    padding: 16px;
    border-top: 1px solid #eceff3;
    vertical-align: middle;
    font-size: 0.9rem;
}

td strong {
    display: block;
    margin-bottom: 4px;
    color: #111827;
}

td p {
    color: #6b7280;
    font-size: 0.82rem;
}

.product-thumb,
.no-image {
    width: 64px;
    height: 64px;
    border-radius: 12px;
}

.product-thumb {
    object-fit: cover;
    background: #f3f4f6;
}

.no-image {
    background: #f3f4f6;
    color: #9ca3af;
    font-size: 0.7rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.category-badge {
    background: #f5efe7;
    color: #8a6234;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
}

.yes {
    color: #15803d;
    background: #dcfce7;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.78rem;
}

.no {
    color: #6b7280;
    background: #f3f4f6;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.78rem;
}

.stock-out {
    color: #b91c1c;
    background: #fef2f2;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.78rem;
}

.stock-low {
    color: #c2410c;
    background: #ffedd5;
    padding: 6px 10px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 0.78rem;
}

.action-buttons {
    display: flex;
    gap: 8px;
    align-items: center;
}

.edit-btn {
    background: #2563eb;
    color: white;
    padding: 8px 12px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.78rem;
}

.delete-btn {
    background: #dc2626;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 700;
    font-size: 0.78rem;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    border: 1px dashed #d1d5db;
    border-radius: 18px;
}

@media(max-width: 700px) {
    .page-actions {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

@endsection