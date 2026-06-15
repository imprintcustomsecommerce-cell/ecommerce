@extends('admin.app')

@section('title', 'Design Requests')
@section('subtitle', 'Custom jacket designs submitted from the Customize page')

@section('content')

<div class="quotes-page">

    <div class="page-actions">
        <div>
            <h2>Design Requests</h2>
            <p>{{ $requests->total() }} request/s found</p>
        </div>

        <form method="GET" action="{{ url('/admin/quotes') }}" class="quotes-filter">
            <input type="text" name="q" value="{{ $q }}" placeholder="Search name, phone, or email…">
            <select name="status" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach(['new'=>'New','contacted'=>'Contacted','quoted'=>'Quoted','closed'=>'Closed'] as $val=>$label)
                    <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="filter-btn">Search</button>
            @if($q !== '' || $status)
                <a href="{{ url('/admin/quotes') }}" class="filter-clear">Clear</a>
            @endif
        </form>
    </div>

    @if($requests->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🎨</div>
            @if($q !== '' || $status)
                <h3>No matching requests</h3>
                <p>No design requests match your filters. <a href="{{ url('/admin/quotes') }}">Clear filters</a> to see all.</p>
            @else
                <h3>No design requests yet</h3>
                <p>When a customer designs a jacket on the <strong>Customize</strong> page and clicks
                   “Send Design for a Quote”, it will appear here.</p>
            @endif
        </div>
    @else
        <div class="table-wrap">
            <table class="quotes-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Design</th>
                        <th>Notes</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $r)
                        <tr>
                            <td class="muted">#{{ $r->id }}</td>
                            <td class="nowrap">{{ \Carbon\Carbon::parse($r->created_at)->format('M d, Y') }}<br>
                                <span class="muted">{{ \Carbon\Carbon::parse($r->created_at)->format('g:i A') }}</span></td>
                            <td>
                                <strong>{{ $r->name }}</strong><br>
                                <a href="tel:{{ $r->phone }}">{{ $r->phone }}</a><br>
                                @if($r->email)<a href="mailto:{{ $r->email }}" class="muted">{{ $r->email }}</a>@endif
                            </td>
                            <td>
                               <div class="design-meta">

    <span class="chip mode">
        {{ ($r->mode ?? 'create') === 'upload'
            ? '⬆️ Uploaded'
            : '✏️ Created' }}
    </span>

    <span class="chip">
        👕 {{ $r->product ?? 'Custom Merch' }}
    </span>

    @if($r->fabric)
        <span class="chip">
            🧵 {{ $r->fabric }}
        </span>
    @endif

    @if($r->size)
        <span class="chip size-chip">
            📏 {{ $r->size }}
        </span>
    @endif

    @if(($r->quantity ?? null) && $r->quantity > 1)
        <span class="chip qty-chip">
            🔢 {{ $r->quantity }} pcs
        </span>
    @endif


    <span class="chip">
        {{ $r->print_method ?? '—' }}
    </span>

    @if(($r->mode ?? 'create') !== 'upload')

        <span class="chip">
            {{ $r->font ?? '—' }}
        </span>

        <span class="chip color">
            <span class="dot"
                  style="background:{{ $r->print_color ?? '#000' }}">
            </span>

            {{ $r->print_color ?? '—' }}
        </span>

    @endif

</div>

@php
    $breakdown = ($r->size_breakdown ?? null);
    $breakdown = is_string($breakdown) ? json_decode($breakdown, true) : (array) $breakdown;
@endphp
@if(!empty($breakdown))
    <div class="breakdown-row">
        @foreach($breakdown as $sz => $qn)
            <span class="bd-pill"><b>{{ $sz }}</b> ×{{ $qn }}</span>
        @endforeach
    </div>
@endif

                                @if($r->design_file)
    <a href="{{ asset('uploads/designs/'.$r->design_file) }}" target="_blank" class="art-link">
        <img src="{{ asset('uploads/designs/'.$r->design_file) }}" class="art-thumb" alt="design">
        <span>View uploaded design ↗</span>
    </a>
@endif

@if($r->design_front_image || $r->design_back_image)
    <div class="mockup-images">
        @if($r->design_front_image)
            <a href="{{ asset('uploads/designs/'.$r->design_front_image) }}" target="_blank" class="mockup-card">
                <img src="{{ asset('uploads/designs/'.$r->design_front_image) }}" alt="Front Design">
                <span>Front View ↗</span>
            </a>
        @endif

        @if($r->design_back_image)
            <a href="{{ asset('uploads/designs/'.$r->design_back_image) }}" target="_blank" class="mockup-card">
                <img src="{{ asset('uploads/designs/'.$r->design_back_image) }}" alt="Back Design">
                <span>Back View ↗</span>
            </a>
        @endif
    </div>
@endif

                                @php $items = is_string($r->design) ? json_decode($r->design) : $r->design; @endphp
                                @if(!empty($items))
                                    <ul class="text-list">
                                        @foreach($items as $t)
                                            <li>
                                                <span class="side">{{ ucfirst($t->side ?? '') }}</span>
                                                “{{ $t->text ?? '' }}”
                                                @if(($t->rotate ?? 0) != 0)<span class="muted">· {{ $t->rotate }}°</span>@endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @elseif(!$r->design_file)
                                    <span class="muted">No text added</span>
                                @endif
                            </td>
                            <td class="notes">{{ $r->notes ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ url('/admin/quotes/'.$r->id.'/status') }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="status-select status-{{ $r->status }}">
                                        @foreach(['new'=>'New','contacted'=>'Contacted','quoted'=>'Quoted','closed'=>'Closed'] as $val=>$label)
                                            <option value="{{ $val }}" @selected($r->status === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="pager">
                @if($requests->onFirstPage())
                    <span class="pager-btn disabled">← Prev</span>
                @else
                    <a class="pager-btn" href="{{ $requests->previousPageUrl() }}">← Prev</a>
                @endif

                <span class="pager-info">Page {{ $requests->currentPage() }} of {{ $requests->lastPage() }}</span>

                @if($requests->hasMorePages())
                    <a class="pager-btn" href="{{ $requests->nextPageUrl() }}">Next →</a>
                @else
                    <span class="pager-btn disabled">Next →</span>
                @endif
            </div>
        @endif
    @endif

</div>

<style>
.quotes-page{display:flex;flex-direction:column;gap:24px}
.page-actions{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
.page-actions h2{font-size:1.5rem;margin-bottom:4px}
.page-actions p{color:#6b7280;font-size:.9rem}
.quotes-filter{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.quotes-filter input[type=text]{padding:9px 12px;border:1px solid #d1d5db;border-radius:10px;font-size:.88rem;min-width:230px}
.quotes-filter select{padding:9px 12px;border:1px solid #d1d5db;border-radius:10px;font-size:.88rem;background:#fff;cursor:pointer}
.quotes-filter input:focus,.quotes-filter select:focus{outline:none;border-color:#a57c4c}
.filter-btn{padding:9px 18px;background:#a57c4c;color:#fff;border:none;border-radius:10px;font-weight:700;font-size:.85rem;cursor:pointer}
.filter-btn:hover{background:#8a6538}
.filter-clear{color:#6b7280;text-decoration:none;font-size:.85rem;padding:9px 6px}
.filter-clear:hover{color:#111}
.pager{display:flex;align-items:center;justify-content:center;gap:16px;padding:8px 0}
.pager-btn{padding:9px 18px;border:1px solid #d1d5db;border-radius:10px;font-weight:600;font-size:.85rem;color:#111;text-decoration:none;background:#fff}
.pager-btn:hover{border-color:#a57c4c;color:#a57c4c}
.pager-btn.disabled{color:#c7ccd1;background:#f9fafb;pointer-events:none}
.pager-info{color:#6b7280;font-size:.85rem;font-weight:600}
.empty-state{text-align:center;padding:70px 24px;border:1px dashed #d1d5db;border-radius:22px;background:#fff}
.empty-icon{font-size:46px;margin-bottom:16px}
.empty-state h3{font-size:1.4rem;margin-bottom:10px}
.empty-state p{color:#6b7280;max-width:620px;margin:0 auto;line-height:1.6}
.table-wrap{overflow-x:auto;border:1px solid #eceff3;border-radius:16px}
.quotes-table{width:100%;border-collapse:collapse;font-size:.88rem;background:#fff}
.quotes-table th{text-align:left;padding:14px 16px;background:#f9fafb;color:#6b7280;font-size:.72rem;letter-spacing:1px;text-transform:uppercase;border-bottom:1px solid #eceff3}
.quotes-table td{padding:14px 16px;border-bottom:1px solid #f1f3f5;vertical-align:top}
.quotes-table tr:last-child td{border-bottom:none}
.quotes-table a{color:#a57c4c;text-decoration:none}
.muted{color:#9ca3af}
.nowrap{white-space:nowrap}
.design-meta{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px}
.chip{background:#f5efe7;color:#7a5a31;font-size:.72rem;font-weight:600;padding:3px 9px;border-radius:20px;display:inline-flex;align-items:center;gap:5px}
.chip.color .dot{width:11px;height:11px;border-radius:50%;border:1px solid rgba(0,0,0,.15)}
.chip.mode{background:#eef2ff;color:#4338ca}
.size-chip{
    background:#ecfdf5;
    color:#047857;
}
.qty-chip{
    background:#fff7ed;
    color:#c2410c;
}
.breakdown-row{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:8px}
.bd-pill{background:#f1f5f9;color:#334155;font-size:.72rem;font-weight:600;padding:3px 8px;border-radius:8px}
.bd-pill b{color:#0f172a}
.art-link{display:inline-flex;align-items:center;gap:8px;margin-bottom:8px;text-decoration:none;color:#a57c4c;font-size:.82rem;font-weight:600}
.art-thumb{width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #e5d8c4}
.text-list{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:4px}
.text-list li{font-size:.84rem;color:#374151}
.side{display:inline-block;min-width:42px;font-size:.64rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#a57c4c}
.notes{max-width:220px;color:#4b5563;line-height:1.5}
.status-select{padding:7px 10px;border-radius:10px;border:1px solid #ddd;font-weight:600;font-size:.8rem;cursor:pointer}
.status-new{background:#eff6ff;color:#1d4ed8;border-color:#bfdbfe}
.status-contacted{background:#fefce8;color:#a16207;border-color:#fde68a}
.status-quoted{background:#f5f3ff;color:#7c3aed;border-color:#ddd6fe}
.status-closed{background:#f3f4f6;color:#6b7280;border-color:#e5e7eb}

.mockup-images {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 8px 0 10px;
}

.mockup-card {
    display: flex;
    flex-direction: column;
    gap: 5px;
    text-decoration: none;
    color: #a57c4c;
    font-size: .75rem;
    font-weight: 700;
}

.mockup-card img {
    width: 90px;
    height: 90px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e5d8c4;
    background: #f9fafb;
}
</style>

@endsection
