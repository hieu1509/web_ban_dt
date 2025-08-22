<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RamController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VariantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Route::get('/', function () {
//     return view('welcome');
// });

// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');

//Trang chi tiết sản phẩm
Route::get('/detailProduct/{id}', [HomeController::class, 'detailProduct'])->name('detailProduct');

// Trang blog
Route::get('/blog', [HomeController::class, 'indexBlog'])->name('indexBlog');
// Trang chi tiết blog
Route::get('/detailBlog/{id}', [HomeController::class, 'detailBlog'])->name('detailBlog');

// Trang liên hệ
Route::get('/contactUs', [HomeController::class, 'contactUs'])->name('contactUs');

// Trang yêu thích
Route::get('/wishList', [HomeController::class, 'wishList'])->name('wishList');

// Trang đăng nhập
Route::get('/SignIn', [HomeController::class, 'SignIn'])->name('SignIn');
Route::post('/login', [HomeController::class, 'login'])->name('login');

// Trang đăng ký
Route::get('/SingUp', [HomeController::class, 'SingUp'])->name('SingUp');
Route::post('/storeSingUp', [HomeController::class, 'storeSingUp'])->name('storeSingUp');

// Trang tài khoản của tôi
Route::get('/MyAccount/{id}', [HomeController::class, 'MyAccount'])->name('MyAccount');
Route::put('/updateMyAccount/{id}', [HomeController::class, 'updateMyAccount'])->name('updateMyAccount');

// Đăng xuất
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');

// List cart
Route::get('/ListCart', [CartController::class, 'index'])->name('cart');


Route::middleware(['auth', 'role:1'])->prefix('admin')->name('admin.')->group(function () {
// Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/home', [VariantController::class, 'indexHome'])->name('indexHome');

    Route::prefix('category')->name('category.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/add', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('variant')->name('variant.')->group(function () {
        Route::get('/', [VariantController::class, 'index'])->name('index');
    });

    Route::prefix('color')->name('color.')->group(function () {
        Route::get('/', [ColorController::class, 'index'])->name('index');
        Route::get('/create', [ColorController::class, 'create'])->name('create');
        Route::post('/add', [ColorController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ColorController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ColorController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [ColorController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('ram')->name('ram.')->group(function () {
        Route::get('/', [RamController::class, 'index'])->name('index');
        Route::get('/create', [RamController::class, 'create'])->name('create');
        Route::post('/add', [RamController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [RamController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [RamController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [RamController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('storage')->name('storage.')->group(function () {
        Route::get('/', [StorageController::class, 'index'])->name('index');
        Route::get('/create', [StorageController::class, 'create'])->name('create');
        Route::post('/add', [StorageController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [StorageController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [StorageController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [StorageController::class, 'destroy'])->name('destroy');
    });


    Route::prefix('product')->name('product.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/add', [ProductController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ProductController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ProductController::class, 'update'])->name('update');
        Route::get('/detail/{slug}', [ProductController::class, 'detail'])->name('detail');
        Route::delete('/destroy/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/add', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('destroy');
        Route::put('/refund/{id}', [UserController::class, 'refund'])->name('refund');
    });

    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');
        Route::get('/create', [BlogController::class, 'create'])->name('create');
        Route::post('/add', [BlogController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [BlogController::class, 'update'])->name('update');
        Route::get('/detail/{id}', [BlogController::class, 'detail'])->name('detail');
        Route::delete('/destroy/{id}', [BlogController::class, 'destroy'])->name('destroy');
    });
});
