<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    // إعادة التوجيه إلى Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // استلام البيانات من Google
    public function handleGoogleCallback()
    {
        $user = Socialite::driver('google')->user();

        // هنا تقوم بالتحقق وإنشاء/تسجيل الدخول للمستخدم حسب بياناته
        // dd($user); // لعرض البيانات للتجربة
    }
}
