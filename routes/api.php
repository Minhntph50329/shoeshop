<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\ProductController;
use App\Http\Controllers\Api\Admin\BrandController;
use App\Http\Controllers\Api\Admin\AttributeController;
use App\Http\Controllers\Api\Admin\OrderController;
use App\Http\Controllers\Api\Admin\CustomerController;
use App\Http\Controllers\Api\Admin\StaffController;
use App\Http\Controllers\Api\Admin\RefundController;
use App\Http\Controllers\Api\Admin\VoucherController;
use App\Http\Controllers\Api\Admin\NewsController;
use App\Http\Controllers\Api\Admin\BannerController;
use App\Http\Controllers\Api\Admin\ReviewController;
use App\Http\Controllers\Api\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider or through bootstrap/app.php
| and will be assigned the "api" middleware group.
|
*/

// ==========================================
// QUẢN LÝ DANH MỤC (CATEGORIES API)
// ==========================================
Route::prefix('categories')->group(function () {
    Route::get('/trash', [CategoryController::class, 'trash'])->name('api.categories.trash');
    Route::post('/{id}/restore', [CategoryController::class, 'restore'])->name('api.categories.restore');
    Route::delete('/{id}/force', [CategoryController::class, 'forceDelete'])->name('api.categories.forceDelete');
});
Route::apiResource('categories', CategoryController::class)->names('api.categories');

// ==========================================
// QUẢN LÝ SẢN PHẨM (PRODUCTS API)
// ==========================================
Route::prefix('products')->group(function () {
    Route::get('/trash', [ProductController::class, 'trash'])->name('api.products.trash');
    Route::post('/{id}/restore', [ProductController::class, 'restore'])->name('api.products.restore');
    Route::delete('/{id}/force', [ProductController::class, 'forceDelete'])->name('api.products.forceDelete');
    
    // Hỗ trợ cập nhật qua POST với form-data (khi upload ảnh trong PHP/Postman)
    Route::post('/{id}', [ProductController::class, 'update'])->name('api.products.update.post');
});
Route::apiResource('products', ProductController::class)->names('api.products');

// ==========================================
// QUẢN LÝ THƯƠNG HIỆU (BRANDS API)
// ==========================================
Route::prefix('brands')->group(function () {
    Route::get('/trash', [BrandController::class, 'trash'])->name('api.brands.trash');
    Route::post('/{id}/restore', [BrandController::class, 'restore'])->name('api.brands.restore');
    Route::delete('/{id}/force', [BrandController::class, 'forceDelete'])->name('api.brands.forceDelete');
    
    // Hỗ trợ cập nhật qua POST với form-data (khi upload logo trong FormData)
    Route::post('/{id}', [BrandController::class, 'update'])->name('api.brands.update.post');
});
Route::apiResource('brands', BrandController::class)->names('api.brands');

// ==========================================
// QUẢN LÝ THUỘC TÍNH (ATTRIBUTES API)
// ==========================================
Route::prefix('attributes')->group(function () {
    // Trash & Restore Attributes
    Route::get('/trash', [AttributeController::class, 'trash'])->name('api.attributes.trash');
    Route::post('/{id}/restore', [AttributeController::class, 'restore'])->name('api.attributes.restore');
    Route::delete('/{id}/force', [AttributeController::class, 'forceDelete'])->name('api.attributes.forceDelete');

    // Attribute Values Management
    Route::post('/{attribute}/values', [AttributeController::class, 'storeValue'])->name('api.attributes.values.store');
    Route::delete('/values/{id}', [AttributeController::class, 'destroyValue'])->name('api.attributes.values.destroy');
    Route::get('/values/trash', [AttributeController::class, 'valueTrash'])->name('api.attributes.values.trash');
    Route::post('/values/{id}/restore', [AttributeController::class, 'valueRestore'])->name('api.attributes.values.restore');
    Route::delete('/values/{id}/force', [AttributeController::class, 'valueForceDelete'])->name('api.attributes.values.forceDelete');
});
Route::apiResource('attributes', AttributeController::class)->names('api.attributes');

// ==========================================
// QUẢN LÝ ĐƠN HÀNG (ORDERS API)
// ==========================================
Route::prefix('orders')->group(function () {
    Route::post('/{id}/status', [OrderController::class, 'updateStatus'])->name('api.orders.updateStatus');
    Route::post('/{id}/cancel', [OrderController::class, 'cancel'])->name('api.orders.cancel');
    Route::put('/{id}/payment-status', [OrderController::class, 'updatePaymentStatus'])->name('api.orders.updatePaymentStatus');
});
Route::apiResource('orders', OrderController::class)->only(['index', 'show'])->names('api.orders');

// ==========================================
// QUẢN LÝ KHÁCH HÀNG (CUSTOMERS API)
// ==========================================
Route::prefix('customers')->group(function () {
    Route::get('/trash', [CustomerController::class, 'trash'])->name('api.customers.trash');
    Route::post('/{id}/restore', [CustomerController::class, 'restore'])->name('api.customers.restore');
    Route::delete('/{id}/force', [CustomerController::class, 'forceDelete'])->name('api.customers.forceDelete');
    Route::put('/{id}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('api.customers.toggleStatus');
    Route::get('/{id}/orders', [CustomerController::class, 'orders'])->name('api.customers.orders');

    // Hỗ trợ cập nhật qua POST với form-data (khi upload avatar)
    Route::post('/{id}', [CustomerController::class, 'update'])->name('api.customers.update.post');
});
Route::apiResource('customers', CustomerController::class)->names('api.customers');

// ==========================================
// QUẢN LÝ NHÂN VIÊN & BAN QUẢN TRỊ (STAFFS API)
// Dùng middleware 'web' để nhận session auth & phân quyền Super Admin / Admin / Staff
// ==========================================
Route::middleware('web')->prefix('staffs')->group(function () {
    Route::get('/trash', [StaffController::class, 'trash'])->name('api.staffs.trash');
    Route::post('/{id}/restore', [StaffController::class, 'restore'])->name('api.staffs.restore');
    Route::delete('/{id}/force', [StaffController::class, 'forceDelete'])->name('api.staffs.forceDelete');
    Route::put('/{id}/role', [StaffController::class, 'updateRole'])->name('api.staffs.updateRole');
    Route::put('/{id}/toggle-status', [StaffController::class, 'toggleStatus'])->name('api.staffs.toggleStatus');

    // Hỗ trợ cập nhật qua POST với form-data (khi upload avatar)
    Route::post('/{id}', [StaffController::class, 'update'])->name('api.staffs.update.post');
});
Route::middleware('web')->apiResource('staffs', StaffController::class)->names('api.staffs');

// ==========================================
// QUẢN LÝ TRẢ HÀNG & HOÀN TIỀN (REFUNDS API)
// ==========================================
Route::prefix('refunds')->group(function () {
    Route::post('/{id}/action', [RefundController::class, 'handleAction'])->name('api.refunds.action');
});
Route::apiResource('refunds', RefundController::class)->only(['index', 'show'])->names('api.refunds');

// ==========================================
// QUẢN LÝ MÃ GIẢM GIÁ (VOUCHERS / COUPONS API)
// ==========================================
Route::prefix('vouchers')->group(function () {
    Route::get('/trash', [VoucherController::class, 'trash'])->name('api.vouchers.trash');
    Route::post('/{id}/restore', [VoucherController::class, 'restore'])->name('api.vouchers.restore');
    Route::delete('/{id}/force', [VoucherController::class, 'forceDelete'])->name('api.vouchers.forceDelete');
    Route::put('/{id}/toggle-status', [VoucherController::class, 'toggleStatus'])->name('api.vouchers.toggleStatus');
});
Route::apiResource('vouchers', VoucherController::class)->names('api.vouchers');

// ==========================================
// QUẢN LÝ BÀI VIẾT & TIN TỨC (NEWS API)
// ==========================================
Route::prefix('news')->group(function () {
    Route::get('/trash', [NewsController::class, 'trash'])->name('api.news.trash');
    Route::post('/{id}/restore', [NewsController::class, 'restore'])->name('api.news.restore');
    Route::delete('/{id}/force', [NewsController::class, 'forceDelete'])->name('api.news.forceDelete');
    Route::put('/{id}/toggle-status', [NewsController::class, 'toggleStatus'])->name('api.news.toggleStatus');
    Route::get('/categories', [NewsController::class, 'categories'])->name('api.news.categories');
    Route::post('/categories', [NewsController::class, 'storeCategory'])->name('api.news.categories.store');
    
    // Hỗ trợ cập nhật qua POST với form-data (khi upload ảnh thumbnail trong Fetch/FormData)
    Route::post('/{id}', [NewsController::class, 'update'])->name('api.news.update.post');
});
Route::apiResource('news', NewsController::class)->names('api.news');

// ==========================================
// QUẢN LÝ BANNER (BANNERS API)
// ==========================================
Route::prefix('banners')->group(function () {
    Route::get('/trash', [BannerController::class, 'trash'])->name('api.banners.trash');
    Route::post('/{id}/restore', [BannerController::class, 'restore'])->name('api.banners.restore');
    Route::delete('/{id}/force', [BannerController::class, 'forceDelete'])->name('api.banners.forceDelete');
    Route::put('/{id}/toggle-status', [BannerController::class, 'toggleStatus'])->name('api.banners.toggleStatus');
    
    // Hỗ trợ cập nhật qua POST với form-data (khi upload ảnh banner trong Fetch/FormData)
    Route::post('/{id}', [BannerController::class, 'update'])->name('api.banners.update.post');
});
Route::apiResource('banners', BannerController::class)->names('api.banners');

// ==========================================
// QUẢN LÝ ĐÁNH GIÁ (REVIEWS API)
// ==========================================
Route::prefix('reviews')->group(function () {
    Route::put('/{id}/toggle-status', [ReviewController::class, 'toggleStatus'])->name('api.reviews.toggleStatus');
    Route::post('/{id}/reply', [ReviewController::class, 'reply'])->name('api.reviews.reply');
});
Route::apiResource('reviews', ReviewController::class)->only(['index', 'show', 'destroy'])->names('api.reviews');

// ==========================================
// BÁO CÁO TỔNG QUAN (DASHBOARD API)
// ==========================================
Route::prefix('dashboard')->group(function () {
    Route::get('/overview', [DashboardController::class, 'overview'])->name('api.dashboard.overview');
});

// ==========================================
// SẢN PHẨM PHÍA CLIENT (CLIENT PRODUCTS API)
// ==========================================
Route::prefix('client/products')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\ProductController::class, 'index'])->name('api.client.products.index');
    Route::get('/{product}', [\App\Http\Controllers\Api\Client\ProductController::class, 'show'])->name('api.client.products.show');
    Route::get('/{product}/related', [\App\Http\Controllers\Api\Client\ProductController::class, 'related'])->name('api.client.products.related');
});

// ==========================================
// GIỎ HÀNG PHÍA CLIENT (CLIENT CART API)
// Dùng middleware 'web' để nhận session auth
// ==========================================
Route::middleware('web')->prefix('client/cart')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\CartController::class, 'index'])->name('api.client.cart.index');
    Route::post('/add', [\App\Http\Controllers\Api\Client\CartController::class, 'store'])->name('api.client.cart.store');
    Route::delete('/clear', [\App\Http\Controllers\Api\Client\CartController::class, 'clear'])->name('api.client.cart.clear');
    Route::delete('/remove-multiple', [\App\Http\Controllers\Api\Client\CartController::class, 'removeMultiple'])->name('api.client.cart.removeMultiple');
    Route::put('/{id}', [\App\Http\Controllers\Api\Client\CartController::class, 'update'])->name('api.client.cart.update');
    Route::delete('/{id}', [\App\Http\Controllers\Api\Client\CartController::class, 'destroy'])->name('api.client.cart.destroy');
});

// ==========================================
// XÁC THỰC PHÍA CLIENT (CLIENT AUTH API)
// Dùng middleware 'web' để quản lý session auth & CSRF
// ==========================================
Route::middleware('web')->prefix('client/auth')->group(function () {
    Route::post('/register', [\App\Http\Controllers\Api\Client\AuthController::class, 'register'])->name('api.client.auth.register');
    Route::post('/register/verify-otp', [\App\Http\Controllers\Api\Client\AuthController::class, 'verifyRegisterOtp'])->name('api.client.auth.register.verifyOtp');
    Route::post('/register/resend-otp', [\App\Http\Controllers\Api\Client\AuthController::class, 'resendRegisterOtp'])->name('api.client.auth.register.resendOtp');
    Route::post('/login', [\App\Http\Controllers\Api\Client\AuthController::class, 'login'])->name('api.client.auth.login');
    Route::post('/logout', [\App\Http\Controllers\Api\Client\AuthController::class, 'logout'])->name('api.client.auth.logout');
    Route::get('/me', [\App\Http\Controllers\Api\Client\AuthController::class, 'me'])->name('api.client.auth.me');
});

// ==========================================
// YÊU THÍCH SẢN PHẨM PHÍA CLIENT (CLIENT WISHLIST API)
// Dùng middleware 'web' để quản lý session auth & CSRF
// ==========================================
Route::middleware('web')->prefix('client/wishlist')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\WishlistController::class, 'index'])->name('api.client.wishlist.index');
    Route::post('/', [\App\Http\Controllers\Api\Client\WishlistController::class, 'store'])->name('api.client.wishlist.store');
    Route::post('/toggle/{productId}', [\App\Http\Controllers\Api\Client\WishlistController::class, 'toggle'])->name('api.client.wishlist.toggle');
    Route::get('/check/{productId}', [\App\Http\Controllers\Api\Client\WishlistController::class, 'check'])->name('api.client.wishlist.check');
    Route::delete('/{productId}', [\App\Http\Controllers\Api\Client\WishlistController::class, 'destroy'])->name('api.client.wishlist.destroy');
});

// ==========================================
// THANH TOÁN & CHECKOUT PHÍA CLIENT (CLIENT CHECKOUT API)
// Dùng middleware 'web' để quản lý session auth & CSRF
// ==========================================
Route::middleware('web')->prefix('client/checkout')->group(function () {
    Route::get('/summary', [\App\Http\Controllers\Api\Client\CheckoutController::class, 'summary'])->name('api.client.checkout.summary');
    Route::post('/calculate', [\App\Http\Controllers\Api\Client\CheckoutController::class, 'calculate'])->name('api.client.checkout.calculate');
    Route::post('/apply-voucher', [\App\Http\Controllers\Api\Client\CheckoutController::class, 'applyVoucher'])->name('api.client.checkout.applyVoucher');
    Route::post('/order', [\App\Http\Controllers\Api\Client\CheckoutController::class, 'order'])->name('api.client.checkout.order');
    Route::post('/vnpay-simulate', [\App\Http\Controllers\Api\Client\CheckoutController::class, 'vnpaySimulate'])->name('api.client.checkout.vnpaySimulate');
});

// ==========================================
// HỒ SƠ CÁ NHÂN PHÍA CLIENT (CLIENT PROFILE API)
// Dùng middleware 'web' để quản lý session auth & CSRF
// ==========================================
Route::middleware('web')->prefix('client/profile')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\ProfileController::class, 'index'])->name('api.client.profile.index');
    Route::match(['post', 'put'], '/', [\App\Http\Controllers\Api\Client\ProfileController::class, 'updateProfile'])->name('api.client.profile.update');
    Route::put('/password', [\App\Http\Controllers\Api\Client\ProfileController::class, 'updatePassword'])->name('api.client.profile.password');
    Route::post('/change-email/send-otp', [\App\Http\Controllers\Api\Client\ProfileController::class, 'sendChangeEmailOtp'])->name('api.client.profile.changeEmail.sendOtp');
    Route::post('/change-email/verify-otp', [\App\Http\Controllers\Api\Client\ProfileController::class, 'verifyChangeEmailOtp'])->name('api.client.profile.changeEmail.verifyOtp');
    Route::get('/addresses', [\App\Http\Controllers\Api\Client\ProfileController::class, 'getAddresses'])->name('api.client.profile.addresses');
    Route::post('/addresses', [\App\Http\Controllers\Api\Client\ProfileController::class, 'storeAddress'])->name('api.client.profile.addresses.store');
    Route::delete('/addresses/{id}', [\App\Http\Controllers\Api\Client\ProfileController::class, 'destroyAddress'])->name('api.client.profile.addresses.destroy');
});

// ==========================================
// ĐƠN HÀNG PHÍA CLIENT (CLIENT ORDERS API)
// Dùng middleware 'web' để quản lý session auth & CSRF
// ==========================================
Route::middleware('web')->prefix('client/orders')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\OrderController::class, 'index'])->name('api.client.orders.index');
    Route::get('/{id}', [\App\Http\Controllers\Api\Client\OrderController::class, 'show'])->name('api.client.orders.show');
    Route::post('/{id}/cancel', [\App\Http\Controllers\Api\Client\OrderController::class, 'cancel'])->name('api.client.orders.cancel');
    Route::post('/{id}/confirm', [\App\Http\Controllers\Api\Client\OrderController::class, 'confirm'])->name('api.client.orders.confirm');
    Route::post('/{id}/update-address', [\App\Http\Controllers\Api\Client\OrderController::class, 'updateAddress'])->name('api.client.orders.updateAddress');
});

// ==========================================
// ĐÁNH GIÁ SẢN PHẨM PHÍA CLIENT (CLIENT REVIEWS API)
// Dùng middleware 'web' để quản lý session auth & CSRF
// ==========================================
Route::middleware('web')->prefix('client/reviews')->group(function () {
    Route::get('/product/{productId}', [\App\Http\Controllers\Api\Client\ReviewController::class, 'getByProduct'])->name('api.client.reviews.byProduct');
    Route::get('/check-eligibility/{productId}', [\App\Http\Controllers\Api\Client\ReviewController::class, 'checkEligibility'])->name('api.client.reviews.checkEligibility');
    Route::post('/', [\App\Http\Controllers\Api\Client\ReviewController::class, 'store'])->name('api.client.reviews.store');
    Route::get('/{id}', [\App\Http\Controllers\Api\Client\ReviewController::class, 'show'])->name('api.client.reviews.show');
    Route::match(['post', 'put'], '/{id}', [\App\Http\Controllers\Api\Client\ReviewController::class, 'update'])->name('api.client.reviews.update');
    Route::delete('/{id}', [\App\Http\Controllers\Api\Client\ReviewController::class, 'destroy'])->name('api.client.reviews.destroy');
});

// ==========================================
// TRANG CHỦ PHÍA CLIENT (CLIENT HOME API)
// Dùng middleware 'web' để đồng bộ session auth (nếu có wishlist)
// ==========================================
Route::middleware('web')->prefix('client/home')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\HomeController::class, 'index'])->name('api.client.home.index');
    Route::get('/banners', [\App\Http\Controllers\Api\Client\HomeController::class, 'banners'])->name('api.client.home.banners');
    Route::get('/categories', [\App\Http\Controllers\Api\Client\HomeController::class, 'categories'])->name('api.client.home.categories');
    Route::get('/brands', [\App\Http\Controllers\Api\Client\HomeController::class, 'brands'])->name('api.client.home.brands');
    Route::get('/latest-products', [\App\Http\Controllers\Api\Client\HomeController::class, 'latestProducts'])->name('api.client.home.latestProducts');
    Route::get('/best-sellers', [\App\Http\Controllers\Api\Client\HomeController::class, 'bestSellers'])->name('api.client.home.bestSellers');
    Route::get('/featured-products', [\App\Http\Controllers\Api\Client\HomeController::class, 'featuredProducts'])->name('api.client.home.featuredProducts');
    Route::get('/news', [\App\Http\Controllers\Api\Client\HomeController::class, 'news'])->name('api.client.home.news');
});

// ==========================================
// TIN TỨC PHÍA CLIENT (CLIENT NEWS API)
// Dùng middleware 'web' để quản lý session tăng view
// ==========================================
Route::middleware('web')->prefix('client/news')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\NewsController::class, 'index'])->name('api.client.news.index');
    Route::get('/categories', [\App\Http\Controllers\Api\Client\NewsController::class, 'categories'])->name('api.client.news.categories');
    Route::get('/recent', [\App\Http\Controllers\Api\Client\NewsController::class, 'recent'])->name('api.client.news.recent');
    Route::get('/{idOrSlug}', [\App\Http\Controllers\Api\Client\NewsController::class, 'show'])->name('api.client.news.show');
});

// ==========================================
// LIÊN HỆ PHÍA CLIENT (CLIENT CONTACT API)
// Dùng middleware 'web' và throttle để chống spam liên tục
// ==========================================
Route::middleware(['web', 'throttle:30,1'])->prefix('client/contact')->group(function () {
    Route::get('/', [\App\Http\Controllers\Api\Client\ContactController::class, 'index'])->name('api.client.contact.index');
    Route::post('/', [\App\Http\Controllers\Api\Client\ContactController::class, 'store'])->name('api.client.contact.store');
    Route::get('/my-contacts', [\App\Http\Controllers\Api\Client\ContactController::class, 'myContacts'])->name('api.client.contact.myContacts');
    Route::get('/{id}', [\App\Http\Controllers\Api\Client\ContactController::class, 'show'])->name('api.client.contact.show');
});

// ==========================================
// AI CHATBOT TƯ VẤN SẢN PHẨM (CLIENT CHATBOT API)
// Dùng middleware 'web' để lưu lịch sử hội thoại theo session
// ==========================================
Route::middleware(['web', 'throttle:30,1'])->prefix('client/chatbot')->group(function () {
    Route::get('/history', [\App\Http\Controllers\Api\Client\ChatbotController::class, 'history'])->name('api.client.chatbot.history');
    Route::post('/message', [\App\Http\Controllers\Api\Client\ChatbotController::class, 'message'])->name('api.client.chatbot.message');
    Route::delete('/history', [\App\Http\Controllers\Api\Client\ChatbotController::class, 'clearHistory'])->name('api.client.chatbot.clear');
});




