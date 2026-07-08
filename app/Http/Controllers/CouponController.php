<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function validateCode(Request $request)
    {
        $request->validate([
            'code'     => 'required|string|max:50',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper($request->code)])->first();
        if (!$coupon) {
            return response()->json(['ok' => false, 'message' => 'Invalid coupon code.'], 404);
        }

        $error = $coupon->validationError((float) $request->subtotal);
        if ($error) {
            return response()->json(['ok' => false, 'message' => $error], 422);
        }

        $discount = $coupon->discountFor((float) $request->subtotal);

        return response()->json([
            'ok'       => true,
            'code'     => $coupon->code,
            'type'     => $coupon->type,
            'value'    => (float) $coupon->value,
            'discount' => $discount,
        ]);
    }
}
