@extends('admin.app')

@section('title', 'Riders Wall')
@section('subtitle', 'Community photos shown on the public Riders page')

@section('content')

<style>
    .rd-layout{display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start}
    .rd-card{background:#fff;border-radius:18px;padding:22px;box-shadow:0 8px 24px rgba(15,17,23,.06)}
    .rd-card h3{font-size:1rem;font-weight:800;margin-bottom:16px}
    .rd-field{margin-bottom:14px}
    .rd-field label{display:block;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;margin-bottom:6px}
    .rd-field label small{text-transform:none;letter-spacing:0;color:#9ca3af;font-weight:500}
    .rd-field input{width:100%;padding:10px 12px;border:1.5px solid #e5e7eb;border-radius:10px;font-size:14px;font-family:inherit}
    .rd-field input:focus{outline:none;border-color:#a57c4c}
    .rd-submit{width:100%;background:#0f1117;color:#fff;border:none;border-radius:10px;padding:12px;font-weight:700;font-size:.85rem;cursor:pointer}
    .rd-submit:hover{background:#a57c4c}

    .rd-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:14px}
    .rd-item{background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(15,17,23,.06);position:relative}
    .rd-item.inactive{opacity:.45}
    .rd-item img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block;background:#f3f4f6}
    .rd-info{padding:10px 12px}
    .rd-info .n{font-size:.82rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .rd-info .h{font-size:.72rem;color:#a57c4c;font-weight:600}
    .rd-info .j{font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-top:2px}
    .rd-actions{display:flex;gap:6px;padding:0 12px 12px}
    .rd-actions button{flex:1;border:none;border-radius:8px;padding:7px;font-size:.7rem;font-weight:700;cursor:pointer}
    .rd-toggle{background:#e5e7eb;color:#374151}
    .rd-toggle:hover{background:#d1d5db}
    .rd-del{background:#fee2e2;color:#b91c1c}
    .rd-del:hover{background:#fecaca}
    .rd-badge{position:absolute;top:8px;left:8px;background:rgba(15,17,23,.85);color:#fff;font-size:.62rem;font-weight:700;padding:3px 8px;border-radius:12px;text-transform:uppercase;letter-spacing:.5px}
    .rd-empty{background:#fff;border-radius:18px;padding:60px 24px;text-align:center;color:#6b7280;box-shadow:0 8px 24px rgba(15,17,23,.06)}
    @media(max-width:900px){.rd-layout{grid-template-columns:1fr}}
</style>

<div class="rd-layout">
    <form class="rd-card" method="POST" action="{{ url('/admin/riders/store') }}" enctype="multipart/form-data">
        @csrf
        <h3>Add a rider photo</h3>

        <div class="rd-field">
            <label>Photo <small>(required)</small></label>
            <input type="file" name="photo" accept="image/*" required>
        </div>

        <div class="rd-field">
            <label>Rider name <small>(optional)</small></label>
            <input type="text" name="rider_name" placeholder="e.g. Juan Dela Cruz">
        </div>

        <div class="rd-field">
            <label>Social handle <small>(optional)</small></label>
            <input type="text" name="social_handle" placeholder="e.g. @rider_juan">
        </div>

        <div class="rd-field">
            <label>Jersey worn <small>(optional)</small></label>
            <input type="text" name="jersey" placeholder="e.g. NEONEL Riding Jersey">
        </div>

        <div class="rd-field">
            <label>Caption <small>(optional)</small></label>
            <input type="text" name="caption" placeholder="e.g. Sunday run to Tanay">
        </div>

        <div class="rd-field">
            <label>Display order <small>(lower shows first)</small></label>
            <input type="number" name="display_order" value="0" min="0">
        </div>

        <button type="submit" class="rd-submit">Add to Riders Wall</button>
        <p style="font-size:.72rem;color:#9ca3af;margin-top:10px;line-height:1.5">
            Photos are auto-resized and converted to WebP on upload. Only post photos you have permission to share.
        </p>
    </form>

    <div>
        @if($riders->isEmpty())
            <div class="rd-empty">
                <div style="font-size:40px;margin-bottom:10px">🏍️</div>
                <h3 style="color:#111827;margin-bottom:8px">No rider photos yet</h3>
                <p style="font-size:.9rem">Add your first one using the form. It'll appear on
                    <a href="{{ url('/riders') }}" target="_blank" style="color:#a57c4c;font-weight:600">the public Riders page</a>.</p>
            </div>
        @else
            <p style="font-size:.85rem;color:#6b7280;margin-bottom:14px">
                {{ $riders->count() }} {{ Str::plural('photo', $riders->count()) }} —
                <a href="{{ url('/riders') }}" target="_blank" style="color:#a57c4c;font-weight:600">view public page</a>
            </p>
            <div class="rd-grid">
                @foreach($riders as $r)
                    <div class="rd-item {{ $r->active ? '' : 'inactive' }}">
                        @unless($r->active)<span class="rd-badge">Hidden</span>@endunless
                        <img src="{{ Str::startsWith($r->image_path, ['http','/']) ? $r->image_path : '/'.$r->image_path }}" alt="">
                        <div class="rd-info">
                            <div class="n">{{ $r->rider_name ?: 'Unnamed rider' }}</div>
                            @if($r->social_handle)<div class="h">&#64;{{ $r->social_handle }}</div>@endif
                            @if($r->jersey)<div class="j">{{ $r->jersey }}</div>@endif
                        </div>
                        <div class="rd-actions">
                            <form method="POST" action="{{ url('/admin/riders/'.$r->id.'/toggle') }}" style="flex:1">
                                @csrf
                                <button type="submit" class="rd-toggle" style="width:100%">{{ $r->active ? 'Hide' : 'Show' }}</button>
                            </form>
                            <form method="POST" action="{{ url('/admin/riders/'.$r->id) }}" style="flex:1"
                                  onsubmit="return confirm('Delete this rider photo? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rd-del" style="width:100%">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection
