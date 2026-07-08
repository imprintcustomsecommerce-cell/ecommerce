<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:Helvetica,Arial,sans-serif;color:#111">
    <div style="max-width:600px;margin:0 auto;padding:24px">
        <div style="background:#0a0a0a;color:#fff;padding:32px 24px;border-radius:16px 16px 0 0;text-align:center">
            <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#a57c4c;font-weight:700">Imprint Customs</div>
            <div style="font-size:24px;font-weight:800;margin-top:8px">Order Confirmed! 🎉</div>
            <div style="font-size:13px;color:rgba(255,255,255,.6);margin-top:8px">Order {{ $orderNumber }}</div>
        </div>
        <div style="background:#fff;padding:28px 24px;border-radius:0 0 16px 16px">
            <p style="font-size:15px;line-height:1.6;margin:0 0 16px">Hi {{ $name }},</p>
            <p style="font-size:15px;line-height:1.6;margin:0 0 18px">Thanks for your order! We've received it and our team will reach out shortly to confirm the details, shipping fee, and payment options. No online payment is needed right now.</p>

            <div style="background:#faf7f2;border:1px solid #ecdcc6;border-radius:12px;padding:16px;margin:18px 0">
                <div style="font-size:12px;color:#a57c4c;text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:12px">Your order</div>
                @foreach($items as $it)
                    <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:6px">
                        <span>{{ $it['product_name'] }} × {{ $it['quantity'] }}</span>
                        <span style="font-weight:600">₱{{ number_format($it['total'], 0) }}</span>
                    </div>
                @endforeach
                @if(!empty($couponCode) && $discount > 0)
                    <div style="display:flex;justify-content:space-between;font-size:14px;color:#166534;border-top:1px solid #ecdcc6;padding-top:10px;margin-top:8px">
                        <span>Coupon ({{ $couponCode }})</span><span>-₱{{ number_format($discount, 0) }}</span>
                    </div>
                @endif
                <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800;border-top:1px solid #ecdcc6;padding-top:10px;margin-top:8px">
                    <span>Total</span><span>₱{{ number_format($total, 0) }}</span>
                </div>
            </div>

            <p style="font-size:14px;line-height:1.6;color:#555;margin:0 0 6px">Questions about your order?</p>
            <p style="font-size:14px;line-height:1.6;margin:0">
                📞 <a href="tel:+639171336688" style="color:#a57c4c;text-decoration:none">0917-133-6688</a> (Call / Viber)<br>
                ✉️ <a href="mailto:sales@imprintcustoms.ph" style="color:#a57c4c;text-decoration:none">sales@imprintcustoms.ph</a>
            </p>
        </div>
        <p style="text-align:center;color:#999;font-size:12px;margin-top:16px">© {{ date('Y') }} Imprint Customs · Antipolo City</p>
    </div>
</body>
</html>
