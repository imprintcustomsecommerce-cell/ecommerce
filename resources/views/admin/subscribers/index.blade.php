@extends('admin.app')

@section('title', 'Subscribers')
@section('subtitle', 'Newsletter sign-ups from the storefront')

@section('content')

<style>
    .sub-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px;flex-wrap:wrap}
    .sub-count{font-size:.95rem;color:#374151}
    .sub-count strong{font-size:1.4rem;font-weight:800;color:#0f1117}
    .sub-export{display:inline-flex;align-items:center;gap:8px;background:#0f1117;color:#fff;text-decoration:none;padding:10px 18px;border-radius:10px;font-size:.82rem;font-weight:700}
    .sub-export:hover{background:#a57c4c}
    .sub-card{background:#fff;border-radius:18px;box-shadow:0 8px 24px rgba(15,17,23,.06);overflow:hidden}
    table.sub-table{width:100%;border-collapse:collapse}
    .sub-table th{text-align:left;font-size:.7rem;letter-spacing:.5px;text-transform:uppercase;color:#6b7280;padding:14px 20px;border-bottom:1px solid #eef0f3;background:#fafbfc}
    .sub-table td{padding:14px 20px;border-bottom:1px solid #f2f4f6;font-size:.9rem;color:#374151}
    .sub-table tr:last-child td{border-bottom:none}
    .sub-table .email{font-weight:600;color:#0f1117}
    .sub-src{font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;background:#f3f4f6;padding:3px 9px;border-radius:20px}
    .sub-empty{padding:60px 24px;text-align:center;color:#6b7280}
    .sub-pagination{margin-top:18px}
</style>

<div class="sub-bar">
    <div class="sub-count"><strong>{{ number_format($total) }}</strong> active {{ Str::plural('subscriber', $total) }}</div>
    @if($total > 0)
        <a href="{{ url('/admin/subscribers/export') }}" class="sub-export">⬇ Export CSV</a>
    @endif
</div>

<div class="sub-card">
    @if($subscribers->isEmpty())
        <div class="sub-empty">
            <div style="font-size:38px;margin-bottom:10px">📭</div>
            <h3 style="color:#111827;margin-bottom:6px">No subscribers yet</h3>
            <p style="font-size:.9rem">Sign-ups from the homepage "Stay in the Loop" form will appear here.</p>
        </div>
    @else
        <table class="sub-table">
            <thead>
                <tr><th>Email</th><th>Source</th><th>Subscribed</th></tr>
            </thead>
            <tbody>
                @foreach($subscribers as $s)
                    <tr>
                        <td class="email">{{ $s->email }}</td>
                        <td><span class="sub-src">{{ $s->source ?? '—' }}</span></td>
                        <td>{{ \Illuminate\Support\Carbon::parse($s->created_at)->format('M d, Y · g:i A') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@if($subscribers->hasPages())
    <div class="sub-pagination">{{ $subscribers->links() }}</div>
@endif

@endsection
