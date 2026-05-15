<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Seller;

class SellerApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        // تحقق من وجود التوكن
        if (empty($token)) {
            return response()->json([
                'message' => 'API token is required.'
            ], 401);
        }

        // البحث عن البائع باستخدام التوكن
        $seller = Seller::where('api_token', $token)->first();

        if (!$seller) {
            return response()->json([
                'message' => 'Invalid API token.'
            ], 401);
        }

        // تمرير البائع داخل الطلب
        $request->merge(['seller' => $seller]);

        return $next($request);
    }
}

