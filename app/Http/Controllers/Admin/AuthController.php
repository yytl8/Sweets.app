<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.logins');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.adashboard')->with('success', 'تم تسجيل الدخول بنجاح.');
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function adminIndex()
    {
        $payments = \App\Models\PaymentShop::with('store.seller')->latest()->get();
        return view('admin.payments.subscriptions', compact('payments'));
    }
    public function confirm($id)
    {
        $payment = \App\Models\PaymentShop::findOrFail($id);
        $payment->update(['status' => 'completed']);

        // تفعيل المتجر
        $payment->store->update(['is_active' => true]);

        return back()->with('success', 'تم تأكيد الدفع وتفعيل المتجر.');
    }

}
