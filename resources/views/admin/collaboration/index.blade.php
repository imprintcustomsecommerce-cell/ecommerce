@extends('admin.app')

@section('title', 'Collaborations')
@section('subtitle', 'Manage collaboration products and limited edition drops')

@section('content')

<div class="collab-page">

    <div class="page-actions">
        <div>
            <h2>Collaborations</h2>
            <p>{{ $collaborations->count() }} collaboration/s found</p>
        </div>

        <a href="{{ url('/admin/collaborations/create') }}" class="add-btn">
            + Add Collaboration
        </a>
    </div>

    @if($collaborations->count() > 0)

        <div class="collab-grid">
            @foreach($collaborations as $collab)
                <div class="collab-card">
                    <div class="image-wrap">
                        @if($collab->image_url)
                            <img src="{{ asset($collab->image_url) }}" alt="{{ $collab->title }}">
                        @else
                            <div class="no-image">No Image</div>
                        @endif

                        @if($collab->is_limited)
                            <span class="limited-badge">Limited</span>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="brand">{{ $collab->brand }}</div>
                        <h3>{{ $collab->title }}</h3>
                        <p>{{ Str::limit($collab->description, 80) }}</p>

                        <div class="meta-row">
                            <span>{{ $collab->product_code }}</span>
                            <strong>₱{{ number_format($collab->price, 2) }}</strong>
                        </div>

                        <div class="actions">
                            <a href="#" class="edit-btn">Edit</a>
                            <a href="#" class="view-btn">View</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    @else

        <div class="empty-state">
            <h3>No collaborations yet</h3>
            <p>Create your first collaboration drop.</p>
            <a href="{{ url('/admin/collaborations/create') }}" class="add-btn">
                Add Collaboration
            </a>
        </div>

    @endif

</div>

<style>
.collab-page {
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

.page-actions h2 {
    font-size: 1.5rem;
    margin-bottom: 4px;
}

.page-actions p {
    color: #6b7280;
    font-size: 0.9rem;
}

.add-btn {
    background: #a57c4c;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 12px;
    font-weight: 700;
    display: inline-block;
}

.collab-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 22px;
}

.collab-card {
    background: #fff;
    border: 1px solid #eceff3;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(15,17,23,0.06);
}

.image-wrap {
    position: relative;
    aspect-ratio: 1 / 1;
    background: #f3f4f6;
}

.image-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 0.9rem;
}

.limited-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: #111827;
    color: #fff;
    padding: 7px 11px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.card-body {
    padding: 18px;
}

.brand {
    color: #a57c4c;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    font-size: 0.72rem;
    font-weight: 800;
    margin-bottom: 7px;
}

.card-body h3 {
    font-size: 1.05rem;
    color: #111827;
    margin-bottom: 8px;
}

.card-body p {
    color: #6b7280;
    font-size: 0.88rem;
    line-height: 1.5;
    min-height: 42px;
}

.meta-row {
    display: flex;
    justify-content: space-between;
    gap: 14px;
    align-items: center;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #eceff3;
    font-size: 0.85rem;
}

.meta-row span {
    color: #6b7280;
}

.meta-row strong {
    color: #111827;
}

.actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.actions a {
    flex: 1;
    text-align: center;
    text-decoration: none;
    padding: 10px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 0.85rem;
}

.edit-btn {
    background: #a57c4c;
    color: #fff;
}

.view-btn {
    background: #f3f4f6;
    color: #111827;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    border: 1px dashed #d1d5db;
    border-radius: 18px;
}

.empty-state h3 {
    margin-bottom: 8px;
}

.empty-state p {
    color: #6b7280;
    margin-bottom: 20px;
}

@media(max-width: 700px) {
    .page-actions {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>

@endsection