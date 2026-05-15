<?php
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// مسارات مخصصة للزوار (الغير مسجلين فقط)
Route::middleware('guest')->group(function () {
    // عرض نموذج تسجيل مستخدم جديد
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');

    // حفظ بيانات التسجيل في قاعدة البيانات
    Route::post('register', [RegisteredUserController::class, 'store'])->name('register.store');

    // عرض نموذج تسجيل الدخول
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');

    // تنفيذ عملية تسجيل الدخول والتحقق من البيانات
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    // عرض نموذج طلب إعادة تعيين كلمة المرور
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');

    // إرسال رابط إعادة تعيين كلمة المرور عبر البريد الإلكتروني
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    // عرض نموذج إعادة تعيين كلمة المرور باستخدام التوكن المرسل بالبريد
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');

    // حفظ كلمة المرور الجديدة بعد إعادة التعيين
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// مسارات مخصصة للمستخدمين المسجلين (بعد تسجيل الدخول)
Route::middleware('auth')->group(function () {
    // عرض إشعار طلب تأكيد البريد الإلكتروني (إذا لم يؤكد المستخدم بريده)
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');

    // رابط تأكيد البريد الإلكتروني مع التحقق من صحة الرابط
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

    // إعادة إرسال رابط التحقق بالبريد الإلكتروني (محدود بعدد مرات معينة)
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')->name('verification.send');

    // عرض نموذج تأكيد كلمة المرور عند إجراء عمليات حساسة
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');

    // تنفيذ تأكيد كلمة المرور
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // تحديث كلمة المرور الحالية للمستخدم
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // تسجيل الخروج
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// صفحة اختيار نوع التسجيل (مشتري أو بائع)
Route::get('/register-choice', fn() => view('auth.register-choice'))->name('register.choice');
