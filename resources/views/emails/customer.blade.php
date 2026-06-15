<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#f4f4f5;font-family:Helvetica,Arial,sans-serif;color:#111">
    <div style="max-width:600px;margin:0 auto;padding:24px">
        <div style="background:#0a0a0a;color:#fff;padding:32px 24px;border-radius:16px 16px 0 0;text-align:center">
            <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#a57c4c;font-weight:700">Imprint Customs</div>
            <div style="font-size:24px;font-weight:800;margin-top:8px">We got your design! 🎉</div>
        </div>
        <div style="background:#fff;padding:28px 24px;border-radius:0 0 16px 16px">
            <p style="font-size:15px;line-height:1.6;margin:0 0 16px">Hi {{ $req['name'] }},</p>
            <p style="font-size:15px;line-height:1.6;margin:0 0 16px">Thanks for sending your custom design (request <strong>#{{ $id }}</strong>). Our team will review it and get back to you with pricing and a digital mock-up — usually within 1 business day.</p>

            <div style="background:#faf7f2;border:1px solid #ecdcc6;border-radius:12px;padding:16px;margin:18px 0">
                <div style="font-size:12px;color:#a57c4c;text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:10px">Your request</div>
                <table style="width:100%;border-collapse:collapse;font-size:14px">
                    <tr><td style="padding:5px 0;color:#777;width:120px">Garment</td><td style="padding:5px 0;font-weight:600">{{ $req['product'] }}</td></tr>
                    <tr><td style="padding:5px 0;color:#777">Quantity</td><td style="padding:5px 0;font-weight:600">{{ $req['quantity'] }} pcs</td></tr>
                    @if(!empty($req['print_method']))<tr><td style="padding:5px 0;color:#777">Method</td><td style="padding:5px 0;font-weight:600">{{ $req['print_method'] }}</td></tr>@endif
                </table>
            </div>

            <p style="font-size:14px;line-height:1.6;color:#555;margin:0 0 6px">Need to reach us sooner?</p>
            <p style="font-size:14px;line-height:1.6;margin:0">
                📞 <a href="tel:+639171336688" style="color:#a57c4c;text-decoration:none">0917-133-6688</a> (Call / Viber)<br>
                ✉️ <a href="mailto:sales@imprintcustoms.ph" style="color:#a57c4c;text-decoration:none">sales@imprintcustoms.ph</a>
            </p>
        </div>
        <p style="text-align:center;color:#999;font-size:12px;margin-top:16px">© {{ date('Y') }} Imprint Customs · Antipolo City</p>
    </div>
</body>
</html>
