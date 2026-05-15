<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Http\Controllers\CartController;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */

    public function store(LoginRequest $request): RedirectResponse
    {
        // التحقق من بيانات الاعتماد
        $request->authenticate();
        $request->session()->regenerate();

        $this->migrateSessionCartToDatabase();

        // إشعار ترحيبي مع حالة السلة
        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
        $message = $cartCount > 0
            ? "مرحباً بك، تم ترحيل $cartCount منتج(ات) من سلتك بنجاح!"
            : "مرحباً بك من جديد!";

        // التوجيه حسب الدور
        if (auth()->user()->role === 'seller') {
            return redirect()->route('seller.dashboard')->with('success', $message);
        } else {
            return redirect()->route('home')->with('success', $message);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    protected function migrateSessionCartToDatabase()
    {
        if (!auth()->check()) return;

        $sessionCart = session()->get('cart', []);
        foreach ($sessionCart as $productId => $item) {
            $existing = \App\Models\Cart::where('user_id', auth()->id())
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->quantity += $item['quantity'];
                $existing->save();
            } else {
                \App\Models\Cart::create([
                    'user_id' => auth()->id(),
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'seller_id' => \App\Models\Product::find($productId)?->seller_id,
                ]);
            }
        }

        // إفراغ السلة من الجلسة
        session()->forget('cart');
    }
}
