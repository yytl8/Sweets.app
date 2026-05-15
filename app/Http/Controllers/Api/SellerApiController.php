<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;
class SellerApiController extends Controller
{
    public function profile(Request $request)
    {
        return response()->json($request->get('seller'));
    }

    public function products(Request $request)
    {
        $seller = $request->get('seller');
        return response()->json($seller->products); // يفترض أن العلاقة products معرفة في موديل Seller
    }

    public function orders(Request $request)
    {
        $seller = $request->get('seller');
        return response()->json($seller->orders); // يفترض أن العلاقة orders معرفة في موديل Seller
    }
}
