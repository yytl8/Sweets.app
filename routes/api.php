<?php



// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\SellerApiProductController;
// use App\Http\Controllers\Seller\{

//     Auth\RegisterController,
//     Auth\SocialController,

//     ontroller,


// };
// use App\Http\Controllers\{
//     HomeController,
//     ProductController,
//     CartController,
//     ProfileController,
//     OrderController,
//     ReviewController,
//     StoreController,
//     CategoryController,
//     SellerController,



// };
// use App\Http\Controllers\Auth\SellerAuthController;
// use App\Http\Controllers\Seller\SellerSocialController;
// use App\Http\Controllers\Seller\DashboardController;
// use App\Http\Controllers\Seller\SellerProductController;
// use App\Http\Controllers\Seller\SellerReviewController;
// use App\Http\Controllers\Seller\SellerProfileController;
// use App\Http\Controllers\SellerOrderController;
// use App\Http\Controllers\Auth\SocialiteController;


// Route::middleware('seller.api')->group(function () {
//     Route::post('/seller/products', [SellerApiProductController::class, 'index']);
//     Route::post('logout', [SellerAuthController::class, 'logout'])->name('logout');

//     Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     // إدارة المنتجات
//     Route::resource('products', SellerProductController::class)->names([
//         'index'   => 'products.index',
//         'create'  => 'products.create',
//         'store'   => 'products.store',
//         'edit'    => 'products.edit',
//         'update'  => 'products.update',
//         'destroy' => 'products.destroy',
//         'show'    => 'products.show',
//     ]);

//     // إدارة الطلبات
//     Route::get('orders', [SellerOrderController::class, 'index'])->name('orders.index');
//     Route::get('orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
//     Route::patch('orders/{order}', [SellerOrderController::class, 'update'])->name('orders.update');
//     Route::delete('orders/{order}', [SellerOrderController::class, 'destroy'])->name('orders.destroy');
//     // إدارة المراجعات
//     Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');



//     // التقييمات
//     Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');

//     // الملف الشخصي
//     Route::get('profile', [SellerProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('profile', [SellerProfileController::class, 'update'])->name('profile.update');
// });
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Seller\{

//     Auth\RegisterController,
//     Auth\SocialController,

//     ontroller,


// };
// use App\Http\Controllers\{
//     HomeController,
//     ProductController,
//     CartController,
//     ProfileController,
//     OrderController,
//     ReviewController,
//     StoreController,
//     CategoryController,
//     SellerController,



// };
// use App\Http\Controllers\Auth\SellerAuthController;
// use App\Http\Controllers\Seller\SellerSocialController;
// use App\Http\Controllers\Seller\DashboardController;
// use App\Http\Controllers\Seller\SellerProductController;
// use App\Http\Controllers\Seller\SellerReviewController;
// use App\Http\Controllers\Seller\SellerProfileController;
// use App\Http\Controllers\SellerOrderController;
// use App\Http\Controllers\Auth\SocialiteController;




// // المسارات العامة للمستخدمين العاديين
// Route::get('/', [HomeController::class, 'index'])->name('home');

// // المنتجات
// Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
// Route::get('/search', [ProductController::class, 'search'])->name('search');

// // المتاجر والتصنيفات
// Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');
// Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// // عربة التسوق
// Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
// Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
// Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
// Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

// // المسارات المحمية للمستخدمين العاديين
// Route::middleware(['auth'])->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
//     Route::post('/order/{productId}', [OrderController::class, 'store'])->name('orders.store');
//     Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
//     Route::post('/cart/checkout', [OrderController::class, 'checkout'])->name('cart.checkout');
//     Route::post('/products/{productId}/review', [ReviewController::class, 'store'])->name('reviews.store');
// });

// // مسارات تسجيل الدخول والتسجيل للبائع
// Route::get('login', [SellerAuthController::class, 'showLoginForm'])->name('login');
// Route::post('login', [SellerAuthController::class, 'login'])->name('login.post');
// Route::get('register', [SellerAuthController::class, 'showRegisterForm'])->name('register');
// Route::post('register', [SellerAuthController::class, 'register'])->name('register.post');
// Route::post('logout', [SellerAuthController::class, 'logout'])->name('logout');

// // مسارات تسجيل الدخول الاجتماعي للبائع
// Route::get('/login/{provider}', [SellerSocialController::class, 'redirectToProvider'])->name('social.login');
// Route::get('/login/{provider}/callback', [SellerSocialController::class, 'handleProviderCallback'])->name('social.callback');

// // المسارات المحمية للبائعين باستخدام توكن الـ API
// Route::middleware('seller.auth.token')->prefix('seller')->group(function () {
//     Route::post('logout', [SellerAuthController::class, 'logout'])->name('logout');
//     Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     // إدارة المنتجات
//     Route::resource('products', SellerProductController::class)->names([
//         'index' => 'products.index',
//         'create' => 'products.create',
//         'store' => 'products.store',
//         'edit' => 'products.edit',
//         'update' => 'products.update',
//         'destroy' => 'products.destroy',
//         'show' => 'products.show',
//     ]);

//     // إدارة الطلبات
//     Route::get('orders', [SellerOrderController::class, 'index'])->name('orders.index');
//     Route::get('orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
//     Route::patch('orders/{order}', [SellerOrderController::class, 'update'])->name('orders.update');
//     Route::delete('orders/{order}', [SellerOrderController::class, 'destroy'])->name('orders.destroy');

//     // إدارة المراجعات
//     Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

//     // التقييمات
//     Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');

//     // الملف الشخصي
//     Route::get('profile', [SellerProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('profile', [SellerProfileController::class, 'update'])->name('profile.update');
// });


// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
