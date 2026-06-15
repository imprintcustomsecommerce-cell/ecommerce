<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:Helvetica,Arial,sans-serif;color:#111">
    <div style="max-width:600px;margin:0 auto;padding:24px">
        <div style="background:#0a0a0a;color:#fff;padding:24px;border-radius:16px 16px 0 0">
            <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#a57c4c;font-weight:700">New Design Request</div>
            <div style="font-size:22px;font-weight:800;margin-top:6px">#{{ $id }} · {{ $req['name'] }}</div>
        </div>
        <div style="background:#fff;padding:24px;border-radius:0 0 16px 16px">
            <table style="width:100%;border-collapse:collapse;font-size:14px">
                <tr><td style="padding:8px 0;color:#777;width:130px">Customer</td><td style="padding:8px 0;font-weight:600">{{ $req['name'] }}</td></tr>
                <tr><td style="padding:8px 0;color:#777">Phone</td><td style="padding:8px 0;font-weight:600">{{ $req['phone'] }}</td></tr>
                @if(!empty($req['email']))<tr><td style="padding:8px 0;color:#777">Email</td><td style="padding:8px 0;font-weight:600">{{ $req['email'] }}</td></tr>@endif
                <tr><td style="padding:8px 0;color:#777">Garment</td><td style="padding:8px 0;font-weight:600">{{ $req['product'] }}</td></tr>
                @if(!empty($req['fabric']))<tr><td style="padding:8px 0;color:#777">Fabric</td><td style="padding:8px 0;font-weight:600">{{ $req['fabric'] }}</td></tr>@endif
                <tr><td style="padding:8px 0;color:#777">Size</td><td style="padding:8px 0;font-weight:600">{{ $req['size'] ?: '—' }}</td></tr>
                <tr><td style="padding:8px 0;color:#777">Quantity</td><td style="padding:8px 0;font-weight:600">{{ $req['quantity'] }} pcs</td></tr>
                @if(!empty($breakdown))<tr><td style="padding:8px 0;color:#777">Per-size</td><td style="padding:8px 0;font-weight:600">@foreach($breakdown as $sz => $qn){{ $sz }}×{{ $qn }}@if(!$loop->last), @endif @endforeach</td></tr>@endif
                <tr><td style="padding:8px 0;color:#777">Method</td><td style="padding:8px 0;font-weight:600">{{ $req['print_method'] ?: '—' }}</td></tr>
                <tr><td style="padding:8px 0;color:#777">Mode</td><td style="padding:8px 0;font-weight:600">{{ ($req['mode'] ?? 'create') === 'upload' ? 'Uploaded artwork' : 'Created design' }}</td></tr>
            </table>

            @if(!empty($texts))
                <div style="margin-top:16px;padding-top:16px;border-top:1px solid #eee">
                    <div style="font-size:12px;color:#777;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px">Text on design</div>
                    @foreach($texts as $t)
                        <div style="font-size:14px;margin-bottom:4px"><span style="color:#a57c4c;font-weight:700;text-transform:uppercase;font-size:11px">{{ ucfirst($t['side'] ?? '') }}</span> “{{ $t['text'] ?? '' }}”</div>
                    @endforeach
                </div>
            @endif

            @if(!empty($req['notes']))
                <div style="margin-top:16px;padding:14px;background:#faf6f0;border-radius:10px;font-size:14px"><strong>Notes:</strong> {{ $req['notes'] }}</div>
            @endif

            <div style="margin-top:20px;text-align:center">
                <a href="{{ $adminUrl }}" style="display:inline-block;background:#a57c4c;color:#fff;text-decoration:none;padding:12px 28px;border-radius:10px;font-weight:700;font-size:14px">View in Admin →</a>
            </div>
        </div>
        <p style="text-align:center;color:#999;font-size:12px;margin-top:16px">Imprint Customs · Design Studio</p>
    </div>
</body>
</html>
