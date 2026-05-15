<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seller;
use Illuminate\Support\Facades\Hash;
use App\Models\Wallet;

class SellerController extends Controller
{
    public function showForm()
    {
        return view('auth.seller-register'); // تأكد من تعديل المسار إذا لزم الأمر
    }
    public function store(Request $request)
    {
        // التحقق من المدخلات
        $request->validate([
            'name' => 'required|string|max:255',
            'userstore' => 'required|string|max:255',
            'email' => 'required|email|unique:sellers,email',
            'password' => 'required|string|min:8|confirmed',
            'birth_date' => 'required|date',
            'country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);

        // إنشاء سجل جديد في قاعدة البيانات
        $seller = new Seller();
        $seller->name = $request->name;
        $seller->userstore = $request->userstore;
        $seller->email = $request->email;
        $seller->password = Hash::make($request->password);
        $seller->birth_date = $request->birth_date;
        $seller->country_code = $request->country_code;
        $seller->phone = $request->phone;
        $seller->state = $request->state;
        $seller->city = $request->city;
        $seller->role = 'seller';
        $seller->save();

        // إنشاء المحفظة
        Wallet::create([
            'seller_id' => $seller->id,
            'balance' => 0,
        ]);

        // إعادة التوجيه بعد التسجيل
        return redirect()->route('seller.dashboard')->with('success', 'تم التسجيل بنجاح!');
    }
    // public function store(Request $request)
    // {
    //     // التحقق من المدخلات
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'userstore' => 'required|string|max:255|unique:sellers,userstore',
    //         'email' => 'required|email|unique:sellers,email',
    //         'password' => 'required|string|min:8|confirmed',
    //         'birth_date' => 'required|date',
    //         'passport' => 'required|string|max:255|unique:sellers,passport',
    //         'state' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20|unique:sellers,phone',

    //     ]);

    //     // إنشاء سجل جديد في قاعدة البيانات
    //     $seller = new Seller();
    //     $seller->name = $request->name;
    //     $seller->userstore = $request->userstore;
    //     $seller->email = $request->email;
    //     $seller->password = Hash::make($request->password); // تشفير كلمة المرور
    //     $seller->birth_date = $request->birth_date;
    //     $seller->passport = $request->passport;
    //     $seller->state = $request->state;
    //     $seller->city = $request->city;
    //     $seller->phone = $request->phone;
    //     $seller->dial_code = $request->input('dial_code', ''); // إضافة رمز الاتصال الدولي إذا كان موجودًا
    //     $seller->role = 'seller'; // تعيين دور البائع
    //     $seller->save();

    //     // إنشاء المحفظة مباشرة
    //     Wallet::create([
    //         'seller_id' => $seller->id,
    //         'balance' => 0,
    //     ]);

    //     // إعادة توجيه المستخدم إلى صفحة النجاح أو اللوحة الرئيسية
    //     return redirect()->route('seller.dashboard')->with('success', 'تم التسجيل بنجاح!');
    // }
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'userstore' => 'required|string|max:255|unique:sellers,userstore',
    //         'email' => 'required|email|unique:sellers,email',
    //         'password' => 'required|string|min:8|confirmed',
    //         'birth_date' => 'required|date',
    //         'passport' => 'required|string|max:255|unique:sellers,passport',
    //         'state' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //         'phone' => 'required|string|max:20',

    //     ]);

    //     $fullPhone = $request->input('dial_code') . $request->input('phone');
    //     $validated['password'] = Hash::make($validated['password']);
    //     $validated['role'] = 'seller';

    //     $seller = Seller::create($validated);

    //     Wallet::create([
    //         'seller_id' => $seller->id,
    //         'balance' => 0,
    //     ]);

    //     return redirect()->route('seller.dashboard')->with('success', 'تم التسجيل بنجاح!');
    // }

    // public function store(Request $request)
    // {
    //     // التحقق من المدخلات
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'userstore' => 'required|string|max:255',
    //         'email' => 'required|email|unique:sellers,email',
    //         'password' => 'required|string|min:8|confirmed',
    //         'birth_date' => 'required|date',
    //         'passport' => 'required|string|max:255',
    //         'state' => 'required|string|max:255',
    //         'city' => 'required|string|max:255',
    //     ]);

    //     // إنشاء سجل جديد في قاعدة البيانات
    //     $seller = new Seller();
    //     $seller->name = $request->name;
    //     $seller->userstore = $request->userstore;
    //     $seller->email = $request->email;
    //     $seller->password = Hash::make($request->password); // تشفير كلمة المرور
    //     $seller->birth_date = $request->birth_date;
    //     $seller->passport = $request->passport;
    //     $seller->state = $request->state;
    //     $seller->city = $request->city;
    //     $seller->role = 'seller'; // تعيين دور البائع
    //     $seller->save();


    //     // إنشاء المحفظة مباشرة
    //     Wallet::create([
    //         'seller_id' => $seller->id,
    //         'balance' => 0,
    //     ]);
    //     // إعادة توجيه المستخدم إلى صفحة النجاح أو اللوحة الرئيسية
    //     return redirect()->route('seller.dashboard')->with('success', 'تم التسجيل بنجاح!');
    // }
}
// تأكد من أن لديك نموذج تسجيل البائع في resources/views/auth/seller-register.blade.php
