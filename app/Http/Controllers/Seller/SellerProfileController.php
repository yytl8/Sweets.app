<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;

class SellerProfileController extends Controller
{

    public function index()
    {
        $seller = auth('seller')->user();
        $store = Store::where('seller_id', $seller->id)->first();

        return view('seller.profile.show', compact('seller', 'store'));
    }
    public function edit()
    {
        $store = auth()->user()->store;
        return view('seller.profile.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $store = auth()->user()->store;

        $data = $request->only(['name', 'city', 'phone', 'location', 'description']);

        // رفع الشعار الجديد إن وجد
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logo', 'public');
            $data['logo'] = $logoPath;
        }

        $store->update($data);

        return redirect()->route('seller.profile.index')->with('success', 'تم تحديث بيانات المتجر بنجاح.');
    }


    public function show()
    {
        $seller = Auth::guard('seller')->user();
        return view('seller.profile.show', compact('seller'));
    }
}
