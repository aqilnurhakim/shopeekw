<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;

use App\Http\Controllers\Buyer\StorefrontController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| PUBLIC STORE
|--------------------------------------------------------------------------
*/

Route::get('/', [StorefrontController::class, 'index'])
    ->name('store.home');

Route::get('/produk/{product:slug}', [StorefrontController::class, 'show'])
    ->name('store.products.show');

/*
|--------------------------------------------------------------------------
| GUEST (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::controller(AuthController::class)->group(function () {

        Route::get('/login', 'showLogin')
            ->name('login');

        Route::post('/login', 'login')
            ->name('login.store');

        Route::get('/register', 'showRegister')
            ->name('register');

        Route::post('/register', 'register')
            ->name('register.store');
    });
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| BUYER AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {

        Route::get('/dashboard', [StorefrontController::class, 'dashboard'])
            ->name('dashboard');

        /*
        |-------------------------------------
        | Cart
        |-------------------------------------
        */

        Route::prefix('cart')->name('cart.')->group(function () {

            Route::get('/', [CartController::class, 'index'])
                ->name('index');

            Route::post('/{product}', [CartController::class, 'add'])
                ->name('add');

            Route::patch('/{product}', [CartController::class, 'update'])
                ->name('update');

            Route::delete('/{product}', [CartController::class, 'remove'])
                ->name('remove');

            Route::delete('/', [CartController::class, 'clear'])
                ->name('clear');
        });

        /*
        |-------------------------------------
        | Checkout
        |-------------------------------------
        */

        Route::get('/checkout', [CheckoutController::class, 'show'])
            ->name('checkout.show');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        /*
        |-------------------------------------
        | Orders
        |-------------------------------------
        */

        Route::prefix('orders')->name('orders.')->group(function () {

            Route::get('/', [BuyerOrderController::class, 'index'])
                ->name('index');

            Route::get('/{order}', [BuyerOrderController::class, 'show'])
                ->name('show');

            Route::get('/{order}/receipt', [BuyerOrderController::class, 'receipt'])
                ->name('receipt');
        });
    });

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |-------------------------------------
        | Dashboard
        |-------------------------------------
        */

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |-------------------------------------
        | Products
        |-------------------------------------
        */

        Route::resource('products', AdminProductController::class);

        /*
        |-------------------------------------
        | Orders
        |-------------------------------------
        */

        Route::prefix('orders')->name('orders.')->group(function () {

            Route::get('/', [AdminOrderController::class, 'index'])
                ->name('index');

            Route::get('/{order}', [AdminOrderController::class, 'show'])
                ->name('show');

            Route::patch('/{order}/status', [AdminOrderController::class, 'updateStatus'])
                ->name('status');

            Route::get('/{order}/receipt', [AdminOrderController::class, 'receipt'])
                ->name('receipt');
        });

        /*
        |-------------------------------------
        | Users / Buyers
        |-------------------------------------
        */

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');
    });

/*
|--------------------------------------------------------------------------
| 404 FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    abort(404);
});