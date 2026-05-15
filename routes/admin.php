<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSellerController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\PaymentShopController;
use Illuminate\Support\Facades\Route;

// مسارات تسجيل الدخول الخاصة بالأدمن - فقط للمستخدمين غير المسجلين (Guests)
Route::middleware('guest:admin')->group(function () {
    // عرض نموذج تسجيل دخول الأدمن
    Route::get('admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    // معالجة طلب تسجيل الدخول
    Route::post('admin/login', [AuthController::class, 'login'])->name('admin.login.post');
});

// مسارات محمية للأدمن (بعد تسجيل الدخول)
Route::middleware('auth:admin')->group(function () {
    // تسجيل خروج الأدمن
    Route::get('admin/logout', [AuthController::class, 'logout'])->name('alogout');

    // صفحة لوحة تحكم الأدمن الرئيسية
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('adashboard');

    // إدارة البائعين
    // Route::get('asellers', [AdminSellerController::class, 'index'])->name('asellers.index');
    Route::get('/asellers', [AdminSellerController::class, 'index'])->name('asellers.index');

    // هذا هو المسار لتغيير حالة البائع
    // Route::post('/asellers/{id}/toggle', [AdminSellerController::class, 'toggleStatus'])->name('asellers.toggle');
    // Route::post('/stores/{id}/toggle', [AdminSellerController::class, 'toggle'])->name('astores.toggle');
    Route::post('/astores/{id}/toggle', [AdminSellerController::class, 'toggleStore'])->name('astores.toggle');
    // Route::post('asellers/{id}/toggle-status', [AdminSellerController::class, 'toggleStatus'])->name('asellers.toggleStatus');
    Route::delete('asellers/{id}', [AdminSellerController::class, 'destroy'])->name('asellers.destroy');

    // إدارة المنتجات
    Route::get('aproducts', [AdminProductController::class, 'index'])->name('aproducts.index');

    // إدارة الفئات
    Route::get('acategories', [AdminCategoryController::class, 'index'])->name('acategories.index');

    // إدارة المستخدمين العاديين
    Route::get('ausers', [AdminUserController::class, 'index'])->name('ausers.index');

    // عرض الطلبات
    Route::get('aorders', [AdminOrderController::class, 'index'])->name('aorders.index');

    // إدارة الاشتراكات (مثلاً اشتراكات البائعين)
    Route::get('subscriptions', [PaymentShopController::class, 'index'])->name('asubscriptions.index');
    Route::post('subscriptions/{id}/approve', [PaymentShopController::class, 'approve'])->name('asubscriptions.approve');
    Route::post('subscriptions/{id}/reject', [PaymentShopController::class, 'reject'])->name('asubscriptions.reject');
});
