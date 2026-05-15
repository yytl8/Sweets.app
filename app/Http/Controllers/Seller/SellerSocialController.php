<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;

use Laravel\Socialite\Facades\Socialite;

use App\Models\Seller;

use Illuminate\Support\Facades\Auth;


class SellerSocialController extends Controller
{
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback($provider)
    {
        $socialUser = Socialite::driver($provider)->user();

        $seller = Seller::where('provider_id', $socialUser->getId())
                        ->orWhere('email', $socialUser->getEmail())
                        ->first();

        if (!$seller) {
            // إنشاء حساب بائع جديد
            $seller = Seller::create([
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'password' => bcrypt('password'), // اجعلها عشوائية أو غير مستخدمة
            ]);
        }

        Auth::guard('seller')->login($seller);

        return redirect()->route('seller.dashboard');
    }
}
