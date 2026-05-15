<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    HomeController,
    ProductController,
    CartController,
    ProfileController,
    OrderController,
    ReviewController,
    StoreController,
    SellerCategoryController,
    SellerController,
    DarkModeController,
    WishlistController,
    StoreReviewController,
    WalletController,
    SearchController,
    CategoryController
};
use App\Http\Controllers\Seller\{
    DashboardController,
    SellerOrderController
};
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\ChatbotController;

// الصفحة الرئيسية للموقع - تعرض الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/search', [SearchController::class, 'index'])->name('search');

Route::get('/category/{id}/products', [CategoryController::class, 'products'])->name('category.products');
Route::get('/search-ajax', [SearchController::class, 'ajaxSearch'])->name('search.ajax');


Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/store/{id}', [StoreController::class, 'show'])->name('store.show');
Route::get('/category/{id}', [CategoryController::class, 'show'])->name('category.show');
// Route::get('/search', [SearchController::class, 'autocomplete'])->name('search.autocomplete');
// عرض قائمة المنتجات
Route::get('products', [ProductController::class, 'index'])->name('products.index');
Route::get('/search', [SearchController::class, 'fullSearch'])->name('search.full');
// عرض تفاصيل منتج معين باستخدام معرف المنتج
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// عرض منتجات بائع معين عن طريق معرف البائع
Route::get('store/{seller_id}/products', [ProductController::class, 'productsBySeller'])->name('store.products');

// عرض قائمة المتاجر
Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');

// عرض صفحة متجر معين (حسب معرف المتجر)
Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');

// عرض المتجر للزوار (عرض عام بدون صلاحيات خاصة)
Route::get('/store/{userstore}', [StoreController::class, 'publicView'])->name('store.public');

// صفحة البحث عن المنتجات
// Route::get('/search', [ProductController::class, 'search'])->name('search');

// تغيير لغة الموقع - دعم العربية والإنجليزية فقط
Route::get('lang/{locale}', function ($locale) {
    // التأكد من أن اللغة المطلوبة من اللغات المدعومة فقط
    if (in_array($locale, ['ar', 'en'])) {
        // حفظ اللغة المختارة في الجلسة
        Session::put('locale', $locale);
        // تعيين اللغة المختارة للتطبيق
        App::setLocale($locale);
    }
    // إعادة توجيه المستخدم للصفحة التي كان فيها أو للصفحة الرئيسية
    return redirect()->to(request()->get('return_to', url('/')));
})->name('lang.switch');

// مسار لإضافة أو إزالة منتج من المفضلة (Wishlist)

// مجموعة مسارات تتطلب تسجيل دخول المستخدم (middleware 'auth')
Route::middleware(['auth'])->group(function () {

    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('favorites.remove');
    // عرض صفحة تعديل الملف الشخصي للمستخدم
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // تحديث بيانات الملف الشخصي
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // حذف حساب المستخدم
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // إضافة تقييم لمنتج معين
    Route::post('reviews/{product}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('/products/{product}/review-form', [ReviewController::class, 'form'])->name('reviews.form');

    // إضافة تقييم لمتجر معين
    Route::post('stores/{store}/review', [StoreReviewController::class, 'store'])->name('store.review');
    Route::post('/cart/toggle/{product}', [CartController::class, 'toggle'])->name('cart.toggle');
    // عربة التسوق - إزالة منتج من العربة
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // تحديث كمية منتج معين في العربة
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

    // الحصول على عدد المنتجات في العربة (لتحديث الواجهة مثلاً)
    Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

    // عرض صفحة عربة التسوق
    Route::get('/cart', [CartController::class, 'showCart'])->name('cart.index');

    // إضافة منتج إلى العربة
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

    // الحصول على عدد المنتجات في قائمة المفضلة (Wishlist)
    Route::get('/wishlist/count', [WishlistController::class, 'count'])->name('cart.count');

    // إضافة تقييم لمنتج (نفس المسار السابق يمكن تكراره أو استخدام واحد فقط)
    Route::post('/products/{productId}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // إتمام عملية الطلب (Checkout)
    Route::post('/orders', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/direct-order', [OrderController::class, 'directOrder'])->name('orders.direct');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');


    // عرض قائمة الطلبات الخاصة بالمستخدم
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // عرض تفاصيل طلب معين
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // تحميل طلب بصيغة PDF (مثلاً لفاتورة)
    Route::get('/orders/{order}/pdf', [OrderController::class, 'downloadPdf'])->name('orders.pdf');

    // تحديث حالة الطلب (مثلاً تأكيد الدفع) بواسطة بائع (SellerOrderController)
    Route::patch('/order-items/{id}/update-status', [SellerOrderController::class, 'updateItemStatus'])
        ->name('orderItems.updateStatus');

    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // صفحة عرض الدفع
    Route::get('/payment', fn() => view('frontend.orders.payment'))->name('payment');

    // عرض نموذج تأكيد الدفع (صفحة الدفع نفسها)
    Route::view('/payment/confirm', 'frontend.orders.payment')->name('payment.form');

    // معالجة تأكيد الدفع (بعد إدخال بيانات الدفع)
    Route::post('/payment/confirm', [PaymentController::class, 'confirm'])->name('payment.confirm');

    // دفع بواسطة رصيد المحفظة
    Route::post('/wallet/pay', [PaymentController::class, 'walletPay'])->name('wallet.pay');
    Route::post('/wallet/undo', [WalletController::class, 'undoPayment'])->name('wallet.undo');
});

// تحميل ملفات مسارات أخرى مثل التسجيل والدخول (auth.php) ومسارات الأدمن (admin.php)
require base_path('routes/auth.php');
require base_path('routes/admin.php');
