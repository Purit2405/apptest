<?php

use Illuminate\Support\Facades\Route;

// Admin Controllers
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\PointController;

// User Controller
use App\Http\Controllers\User\UserPointController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard Redirect (ตาม role)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.home');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | USER ZONE
    |--------------------------------------------------------------------------
    */
    Route::prefix('user')
    ->name('user.')
    ->middleware('auth')
    ->group(function () {

        // 🏠 หน้า Home (แต้ม / โปร / สินค้า / banner)
        Route::get('/home', [UserPointController::class, 'index'])
            ->name('home');

        // 🎁 แลกโปรโมชั่น
        Route::post('/redeem/promotion', [UserPointController::class, 'redeemPromotion'])
            ->name('redeem.promotion');

        // 🛒 แลกสินค้า
        Route::post('/redeem/product', [UserPointController::class, 'redeemProduct'])
            ->name('redeem.product');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ZONE
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('auth')
        ->group(function () {

            // Dashboard
            Route::get('/dashboard', function () {
                if (!auth()->user()->isAdmin()) {
                    abort(404);
                }
                return view('admin.dashboard');
            })->name('dashboard');

            // CRUD
            Route::resource('categories', CategoryController::class);
            Route::resource('products', ProductController::class);
            Route::resource('promotions', PromotionController::class);
            Route::resource('banners', BannerController::class);

            /*
            |--------------------------------------------------------------------------
            | POINT SYSTEM (ADMIN เติมแต้ม)
            |--------------------------------------------------------------------------
            */
            Route::get('/points/create', [PointController::class, 'create'])
                ->name('points.create');

            Route::post('/points/find', [PointController::class, 'findUserByPhone'])
                ->name('points.find');

            Route::post('/points/store', [PointController::class, 'store'])
                ->name('points.store');

            Route::get('/points/history', [PointController::class, 'history'])
                ->name('points.history');
        });
});
