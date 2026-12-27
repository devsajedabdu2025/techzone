<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// 1) الصفحات الثابتة: كلها تابعة لـ PageController
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

// 2) الصفحة الرابعة: صفحة ثابتة لا تحتاج Controller
Route::view('/offers', 'pages.offers')->name('offers');

// 3) المنتجات: products.index للقائمة و products.show للتفاصيل
Route::resource('products', ProductController::class)->only(['index', 'show']);

// 4) المطلب الإضافي: روابط الإدارة، الرابط يبدأ بـ admin/ والاسم يبدأ بـ admin.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
});

// 5) أي رابط غير موجود (يبقى دائماً آخر سطر في الملف)
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
