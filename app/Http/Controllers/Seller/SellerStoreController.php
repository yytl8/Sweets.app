<?php


namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use App\Models\Seller;
use App\Models\Wallet;

class SellerStoreController extends Controller
{

    public function create()
    {
        $store = Store::where('seller_id', Auth::id())->first();
        return view('seller.store.create', compact('store'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'location', 'phone', 'city', 'description');
        $data['seller_id'] = Auth::id();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        }
        $sellerId = auth('seller')->id();
        $seller = Seller::find($sellerId);
        $balance = $seller->wallet ? $seller->wallet->balance : 0;

        echo "رصيد المحفظة: " . number_format($balance, 2) . " ريال";
        Store::updateOrCreate(
            ['seller_id' => Auth::id()],
            $data
        );

        return redirect()->route('seller.dashboard')->with('success', 'تم حفظ بيانات المتجر بنجاح');
    }
    public function edit()
    {
        $store = Store::where('seller_id', Auth::id())->firstOrFail();
        return view('seller.store.edit', compact('store'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $store = Store::where('seller_id', Auth::id())->firstOrFail();

        $store->update($request->only(['name', 'location', 'phone', 'city', 'description']));

        if ($request->hasFile('logo')) {
            $store->logo = $request->file('logo')->store('logo', 'public');
            $store->save();
        }

        return redirect()->route('seller.profile.show')->with('success', 'تم تحديث بيانات المتجر بنجاح.');
    }
}
