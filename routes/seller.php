<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    ProductController,
    CartController,
    ProfileController,
    OrderController,
    ReviewController,
    StoreController,
    CategoryController,
};
use App\Http\Controllers\Seller\{
    SellerProductController,
    SellerCategoryController,
    SellerOrderController,
    SellerDashboardController,
    SellerReviewController,
    SellerProfileController,
    SellerSocialController,
    SellerPublicController,
    SellerPaymentController,
};
use App\Http\Controllers\Auth\{
    SellerAuthController,
    RegisterController,
    SocialController,
};
use App\Http\Controllers\Seller\SellerStoreController;
use App\Http\Controllers\Seller\DashboardController;
use App\Http\Controllers\DarkModeController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Seller\SellerSubscriptionController;
use App\Http\Controllers\WalletController;

/*
|--------------------------------------------------------------------------
| Public Store View
|--------------------------------------------------------------------------
|
| هذا المسار يعرض صفحة المتجر العامة لأي بائع عبر رابط المتجر.
| يمكن للمستخدمين تصفح المتجر بدون الحاجة لتسجيل الدخول.
|
*/

Route::get('/store/{userstore}', [StoreController::class, 'publicView'])->name('store.public');


/*
|--------------------------------------------------------------------------
| Seller Guest Routes (for non-authenticated sellers)
|--------------------------------------------------------------------------
|
| هذه المجموعة من المسارات مخصصة للبائعين الذين لم يسجلوا دخولهم بعد.
| تشمل صفحة تسجيل الدخول، التسجيل، وتسجيل الدخول عبر وسائل التواصل الاجتماعي.
| لا يمكن الوصول لهذه الصفحات للبائعين المسجلين الدخول.
|
*/
Route::middleware('guest:seller')->group(function () {

    // عرض نموذج تسجيل الدخول للبائع
    Route::get('login', [SellerAuthController::class, 'showLoginForm'])->name('login');

    // معالجة طلب تسجيل الدخول للبائع
    Route::post('login', [SellerAuthController::class, 'login'])->name('login.post');

    // عرض نموذج تسجيل حساب بائع جديد
    Route::get('register', [SellerAuthController::class, 'showRegisterForm'])->name('register');

    // معالجة طلب التسجيل للبائع الجديد
    Route::post('register', [SellerAuthController::class, 'register'])->name('register.post');

    // بدء تسجيل الدخول عبر مزود خارجي (جوجل، فيسبوك، ...)
    Route::get('/login/{provider}', [SellerSocialController::class, 'redirectToProvider'])->name('social.login');

    // استقبال رد المزود الخارجي بعد محاولة تسجيل الدخول
    Route::get('/login/{provider}/callback', [SellerSocialController::class, 'handleProviderCallback'])->name('social.callback');
});


/*
|--------------------------------------------------------------------------
| Seller Authenticated Routes
|--------------------------------------------------------------------------
|
| هذه المجموعة من المسارات محمية وتتطلب تسجيل دخول البائع.
| تشمل جميع عمليات إدارة المتجر، المنتجات، الطلبات، الملف الشخصي، الاشتراكات، الدفع، والإشعارات.
|
*/
Route::middleware('auth:seller')->group(function () {

    // تسجيل خروج البائع
    Route::post('logout', [SellerAuthController::class, 'logout'])->name('logout');

    // لوحة تحكم البائع الرئيسية
    Route::get('dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | إدارة المنتجات
    |--------------------------------------------------------------------------
    */
    // Route::resource('products', SellerProductController::class)->names('products');
    // Route::put('products/{productid}', [ProductController::class, 'update'])->name('products.update');

    // عرض كل المنتجات
    Route::get('products', [SellerProductController::class, 'index'])->name('products.index');
    // عرض صفحة إضافة منتج جديد
    Route::get('products/create', [SellerProductController::class, 'create'])->name('products.create');
    // تخزين منتج جديد
    Route::post('products', [SellerProductController::class, 'store'])->name('products.store');
    // عرض منتج محدد
    Route::get('products/{id}', [SellerProductController::class, 'show'])->name('products.show');
    // عرض صفحة تعديل منتج
    Route::get('products/{id}/edit', [SellerProductController::class, 'edit'])->name('products.edit');
    // تحديث منتج
    Route::put('products/{id}', [SellerProductController::class, 'update'])->name('products.update');
    // حذف منتج
    Route::delete('products/{id}', [SellerProductController::class, 'destroy'])->name('products.destroy');
    // البحث عن منتج
    Route::get('products-search', [SellerProductController::class, 'search'])->name('products.search');
    // فلترة المنتجات
    Route::get('products-filter', [SellerProductController::class, 'filter'])->name('products.filter');
    /*
    |--------------------------------------------------------------------------
    | إدارة الفئات
    |--------------------------------------------------------------------------
    */
    Route::resource('categories', SellerCategoryController::class)->names('categories');

    /*
    |--------------------------------------------------------------------------
    | إدارة الطلبات
    |--------------------------------------------------------------------------
    */
    // عرض جميع الطلبات للبائع
    Route::get('orders', [SellerOrderController::class, 'index'])->name('orders.index');

    // عرض تفاصيل طلب معين
    Route::get('orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');

    // تحديث حالة عنصر معين في الطلب (مثل حالة المنتج في الطلب)
    Route::put('orders/items/{item}/status', [SellerOrderController::class, 'updateItemStatus'])->name('orders.updateItemStatus');

    // تأكيد الدفع لطلب معين
    Route::put('orders/{order}/confirm-payment', [SellerOrderController::class, 'confirmPayment'])->name('orders.confirmPayment');

    // تحديث حالة الطلب بالكامل
    Route::post('orders/{order}/update-status', [SellerOrderController::class, 'updateOrderStatus'])->name('orders.updateOrderStatus');

    // تعديل بيانات الطلب (مثلاً تعديل معلومات)
    Route::patch('orders/{order}', [SellerOrderController::class, 'update'])->name('orders.update');

    // حذف طلب
    Route::delete('orders/{order}', [SellerOrderController::class, 'destroy'])->name('orders.destroy');


    /*
    |--------------------------------------------------------------------------
    | إدارة المتجر (إنشاء، تعديل، تفعيل)
    |--------------------------------------------------------------------------
    */
    // عرض نموذج إنشاء المتجر
    Route::get('store', [SellerStoreController::class, 'create'])->name('store.create');

    // حفظ بيانات المتجر الجديدة
    Route::post('store', [SellerStoreController::class, 'store'])->name('store');

    // عرض نموذج تعديل بيانات المتجر
    Route::get('/store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');

    // تحديث بيانات المتجر
    Route::post('/store/update', [SellerStoreController::class, 'update'])->name('store.update');

    // تفعيل المتجر (مثلاً بعد إنشاء الاشتراك أو الدفع)
    Route::post('/store/activate', [SellerDashboardController::class, 'activateStore'])->name('store.activate');


    /*
    |--------------------------------------------------------------------------
    | إدارة الملف الشخصي للبائع
    |--------------------------------------------------------------------------
    */
    // عرض بيانات الملف الشخصي
    Route::get('profile', [SellerProfileController::class, 'index'])->name('profile.show');

    // نموذج تعديل الملف الشخصي
    Route::get('profile/edit', [SellerProfileController::class, 'edit'])->name('profile.edit');

    // تحديث بيانات الملف الشخصي
    Route::post('profile/update', [SellerProfileController::class, 'update'])->name('profile.update');

    // حذف حساب البائع
    Route::delete('profile', [SellerProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | العرض العام للبائعين (صفحة عامة لأي بائع)
    |--------------------------------------------------------------------------
    */
    Route::get('/sellers/{seller}', [SellerPublicController::class, 'show'])->name('sellers.show');

    /*
    |--------------------------------------------------------------------------
    | تفعيل وضعية الظلام (Dark Mode)
    |--------------------------------------------------------------------------
    */
    Route::post('toggle-dark-mode', [DarkModeController::class, 'toggle'])->name('toggle.dark.mode');


    /*
    |--------------------------------------------------------------------------
    | إدارة الاشتراكات والدفع
    |--------------------------------------------------------------------------
    */
    // بدء اشتراك جديد (دفع)
    Route::post('/subscribe', [SellerPaymentController::class, 'subscribe'])->name('subscribe');

    // قائمة الاشتراكات
    Route::get('/subscriptions', [SellerSubscriptionController::class, 'index'])->name('subscriptions.index');

    // نموذج إنشاء اشتراك جديد
    Route::get('/subscriptions/create', [SellerSubscriptionController::class, 'create'])->name('subscriptions.create');

    // حفظ الاشتراك الجديد
    Route::post('/subscriptions/store', [SellerSubscriptionController::class, 'store'])->name('subscriptions.store');

    // تعديل اشتراك موجود
    Route::get('/subscriptions/{id}/edit', [SellerSubscriptionController::class, 'edit'])->name('subscriptions.edit');

    // عرض صفحة الاشتراكات في لوحة التحكم
    Route::get('seller/subscriptions', [SellerDashboardController::class, 'subscriptions'])->name('subscriptions');

    // اختيار الاشتراك المناسب
    Route::get('/subscriptions/choose', [SellerSubscriptionController::class, 'choose'])->name('subscriptions.choose');

    // سجل الاشتراكات السابقة
    Route::get('/subscriptions/history', [SellerSubscriptionController::class, 'subscriptionHistory'])->name('subscriptions.history');

    // عرض تفاصيل اشتراك معين
    Route::get('/subscriptions/{id}', [SellerSubscriptionController::class, 'show'])->name('subscriptions.show');

    // تأكيد الاشتراك
    Route::post('subscriptions/{id}', [SellerSubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');

    // تعديل الاشتراك الحالي
    Route::get('/subscription', [SellerSubscriptionController::class, 'edit'])->name('subscription.edit');
    Route::post('/subscription', [SellerSubscriptionController::class, 'update'])->name('subscription.update');

    /*
    |--------------------------------------------------------------------------
    | شحن المحفظة الإلكترونية للبائع
    |--------------------------------------------------------------------------
    */
    Route::get('/wallet/topup', [WalletController::class, 'topupForm'])->name('wallet.topup');
    Route::post('/wallet/topup', [WalletController::class, 'topup'])->name('wallet.topup.store');


    /*
    |--------------------------------------------------------------------------
    | الإشعارات للبائع
    |--------------------------------------------------------------------------
    */
    // استرجاع أحدث الإشعارات الغير مقروءة
    Route::get('/notifications/latest', function () {
        return response()->json(Auth::guard('seller')->user()->unreadNotifications);
    })->middleware('auth:seller')->name('notifications.latest');

    // تعليم جميع الإشعارات كمقروءة
    Route::get('/notifications/read-all', function () {
        Auth::guard('seller')->user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'marked']);
    })->middleware('auth:seller')->name('notifications.readAll');
});


//*
// إذا أردت تفعيل مسارات الدفع لاحقًا، يمكنك إلغاء التعليق عنها
Route::middleware(['auth:seller'])->group(function () {
    Route::get('payment/create', [PaymentController::class, 'createPaymentIntent'])->name('payment.create');
    Route::post('payment/handle', [PaymentController::class, 'handlePayment'])->name('payment.handle');
});
