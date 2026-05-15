<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Store;

class AdminSellerController extends Controller


{
    public function index()
    {
        $sellers = Seller::latest()->get();
        return view('admin.sellers.index', compact('sellers'));
    }


    public function toggleStore($id)
    {
        $seller = Seller::findOrFail($id);
        $store = $seller->store;

        if ($store) {
            $store->is_active = !$store->is_active;
            $store->save();

            return back()->with('success', 'تم تحديث حالة المتجر بنجاح.');
        }

        return back()->with('error', 'المتجر غير موجود لهذا البائع.');
    }


    // public function destroy($id)
    // {
    //     $seller = Seller::findOrFail($id);
    //     $seller->delete();

    //     return back()->with('success', 'تم حذف البائع بنجاح.');
    // }

}
