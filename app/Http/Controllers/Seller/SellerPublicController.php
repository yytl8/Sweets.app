<?php

namespace App\Http\Controllers\Seller;

use App\Models\Seller;
use App\Http\Controllers\Controller;

class SellerPublicController extends Controller
{
    public function show(Seller $seller)
    {
        $seller->load(['store', 'products' => function($query) {
            $query->latest()->take(10); // عرض أحدث 10 منتجات
        }]);

        return view('seller.profile.public-profile', compact('seller'));
    }
}
