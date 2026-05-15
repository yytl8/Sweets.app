<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class SocialLoginController extends Controller
{

    protected $redirectTo = '/seller/dashboard';
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }
    public function handleProviderCallback($provider)
    {
        $user = Socialite::driver($provider)->user();

        // هنا يمكنك استخدام معلومات المستخدم كما تريد
        // على سبيل المثال، يمكنك تسجيل الدخول أو إنشاء حساب جديد

        // مثال على تسجيل الدخول
        $authUser = \App\Models\Seller::where('email', $user->getEmail())->first();

        if ($authUser) {
            auth()->login($authUser, true);
            return redirect($this->redirectTo);
        }

        // إذا لم يكن المستخدم موجودًا، يمكنك إنشاء حساب جديد
        $newUser = \App\Models\Seller::create([
            'name' => $user->getName(),
            'email' => $user->getEmail(),
            'password' => Hash::make(Str::random(16)), // كلمة مرور عشوائية
        ]);

        auth()->login($newUser, true);

        return redirect($this->redirectTo);
    }
    public function logout(Request $request)
    {
        auth()->logout();
        return redirect('/'); // إعادة توجيه المستخدم بعد تسجيل الخروج
    }
}
