<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RatingController;

use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });



// الصفحة الرئيسية
// Route::get('/', [HomeController::class, 'index'])->name('pages.home');

// صفحة المنتجات
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// تفاصيل المنتج (معرّف ID)
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// إرسال تقييم
Route::post('/products/{id}/rate', [RatingController::class, 'store'])->name('ratings.store');

// تسجيل الدخول
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// انشاء مستخدم جديد
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// اضافة المنتجات
// Route::resource('productss', ProductController::class);
// // // php artisan make:controller PostController --resource


// // مسارات عامة يشوفها أي زائر
// Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// مسارات محمية ما تنفتح إلا بعد تسجيل الدخول
Route::middleware(['auth'])->group(function () {
    Route::resource('productss', ProductController::class)->except(['index', 'show']);
});


// // // php artisan serve

// admin =>
// usrename = "admin@gmail.com"
// password = "123456789"
