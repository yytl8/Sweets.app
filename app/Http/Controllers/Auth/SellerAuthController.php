<?php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Seller;
use Illuminate\Support\Str;
use App\Models\Wallet;

class SellerAuthController extends Controller
{
    public function authenticated(Request $request, $user)
    {
        // إذا كان المستخدم بائعًا
        if ($user->is_seller) {
            return redirect()->route('seller.dashboard');
        }

        // إذا كان المستخدم عاديًا
        return redirect()->route('home');
    }
    public function showLoginForm()
    {
        return view('auth.seller-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        // محاولة تسجيل الدخول بالبريد الإلكتروني أو userstore أو الهاتف
        $seller = \App\Models\Seller::where('email', $request->identifier)
            ->orWhere('userstore', $request->identifier)
            ->orWhere('phone', $request->identifier)
            ->first();

        if ($seller && Hash::check($request->password, $seller->password)) {
            if (! $seller->is_active) {
                return back()->withErrors(['identifier' => 'تم تعطيل حسابك.'])->withInput();
            }

            Auth::guard('seller')->login($seller);
            return redirect()->route('seller.dashboard');
        }

        return back()->withErrors(['identifier' => 'بيانات الدخول غير صحيحة.'])->withInput();
    }
    public function logout(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('seller.login');
    }

    public function showRegisterForm()
    {
        return view('auth.seller-register');
    }


    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'userstore' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'birth_date' => 'required|date',
            'country_code' => 'required|string|max:5',
            'phone_number' => 'required|string|max:20',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);

        // التحقق من وجود userstore مسبقًا
        if (Seller::where('userstore', $request->userstore)->exists()) {
            return back()->withErrors(['userstore' => 'اسم المتجر مستخدم بالفعل.'])->withInput();
        }

        // التحقق من وجود البريد الإلكتروني مسبقًا
        if (Seller::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'البريد الإلكتروني مستخدم بالفعل.'])->withInput();
        }

        $seller = Seller::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'userstore' => $request->userstore,
            'birth_date' => $request->birth_date,
            'phone' => $request->country_code . $request->phone_number,
            'state' => $request->state,
            'city' => $request->city,
            'role' => 'seller',
            'is_active' => true,
            'remember_token' => Str::random(10),
        ]);
        Wallet::create([
            'seller_id' => $seller->id,
            'balance' => 0,
        ]);

        Auth::guard('seller')->login($seller);

        return redirect()->route('seller.dashboard')->with('success', 'تم التسجيل والدخول بنجاح!');
    }

}
