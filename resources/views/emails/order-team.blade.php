<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:Helvetica,Arial,sans-serif;color:#111">
    <div style="max-width:600px;margin:0 auto;padding:24px">
        <div style="background:#0a0a0a;color:#fff;padding:24px;border-radius:16px 16px 0 0">
            <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#a57c4c;font-weight:700">New Order</div>
            <div style="font-size:22px;font-weight:800;margin-top:6px">{{ $orderNumber }} · {{ $name }}</div>
        </div>
        <div style="background:#fff;padding:24px;border-radius:0 0 16px 16px">
            <table style="width:100%;border-collapse:collapse;font-size:14px">
                <tr><td style="padding:7px 0;color:#777;width:120px">Customer</td><td style="padding:7px 0;font-weight:600">{{ $name }}</td></tr>
                <tr><td style="padding:7px 0;color:#777">Phone</td><td style="padding:7px 0;font-weight:600">{{ $phone }}</td></tr>
                <tr><td style="padding:7px 0;color:#777">Email</td><td style="padding:7px 0;font-weight:600">{{ $email }}</td></tr>
                <tr><td style="padding:7px 0;color:#777;vertical-align:top">Ship to</td><td style="padding:7px 0;font-weight:600">{{ $address }}</td></tr>
            </table>

            <div style="margin-top:16px;padding-top:16px;border-top:1px solid #eee">
                <div style="font-size:12px;color:#777;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px">Items</div>
                @foreach($items as $it)
                    <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:6px">
                        <span>{{ $it['product_name'] }} × {{ $it['quantity'] }}</span>
                        <span style="font-weight:600">₱{{ number_format($it['total'], 0) }}</span>
                    </div>
                @endforeach
                @if(!empty($couponCode) && $discount > 0)
                    <div style="display:flex;justify-content:space-between;font-size:14px;color:#166534;border-top:1px solid #eee;padding-top:10px;margin-top:8px">
                        <span>Coupon ({{ $couponCode }})</span><span>-₱{{ number_format($discount, 0) }}</span>
                    </div>
                @endif
                <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;border-top:1px solid #eee;padding-top:10px;margin-top:8px">
                    <span>Total</span><span>₱{{ number_format($total, 0) }}</span>
                </div>
            </div>

            @if(!empty($notes))
                <div style="margin-top:16px;padding:14px;background:#faf6f0;border-radius:10px;font-size:14px"><strong>Notes:</strong> {{ $notes }}</div>
            @endif

            <div style="margin-top:20px;text-align:center">
                <a href="{{ $adminUrl }}" style="display:inline-block;background:#a57c4c;color:#fff;text-decoration:none;padding:12px 28px;border-radius:10px;font-weight:700;font-size:14px">View Orders in Admin →</a>
            </div>
        </div>
        <p style="text-align:center;color:#999;font-size:12px;margin-top:16px">Imprint Customs · Online Store</p>
    </div>
</body>
</html>
