<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Backend\AdminProfileController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ShippingController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\SubSubCategoryController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\CartPageController;
use App\Http\Controllers\User\CheckoutController;
use App\Http\Controllers\User\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::controller(AdminController::class)
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::middleware('admin.guest')->group(function (): void {
            Route::get('/login', 'showLogin')->name('login.form');
            Route::post('/login', 'login')->name('login');

            Route::get('/register', 'showRegister')->name('register.form');
            Route::post('/register', 'store')->name('register');
        });

        Route::middleware('admin.active')->group(function (): void {
            Route::get('/dashboard', 'dashboard')->name('index');
            Route::post('/logout', 'destroy')->name('destroy');
        });
    });

Route::controller(BrandController::class)
    ->prefix('admin/brands')
    ->name('admin.brands.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{brand}/edit', 'edit')->name('edit');
        Route::patch('/{brand}', 'update')->name('update');
        Route::delete('/{brand}', 'destroy')->name('destroy');
        Route::post('/', 'store')->name('store');
    });

Route::controller(CategoryController::class)
    ->prefix('admin/categories')
    ->name('admin.categories.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{category}/edit', 'edit')->name('edit');
        Route::patch('/{category}', 'update')->name('update');
        Route::delete('/{category}', 'destroy')->name('destroy');
        Route::post('/', 'store')->name('store');
    });

Route::controller(SubCategoryController::class)
    ->prefix('admin/subcategories')
    ->name('admin.subcategories.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{subcategory}/edit', 'edit')->name('edit');
        Route::patch('/{subcategory}', 'update')->name('update');
        Route::delete('/{subcategory}', 'destroy')->name('destroy');
        Route::post('/', 'store')->name('store');
    });

Route::controller(SubSubCategoryController::class)
    ->prefix('admin/subsubcategories')
    ->name('admin.subsubcategories.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/{subsubcategory}/edit', 'edit')->name('edit');
        Route::patch('/{subsubcategory}', 'update')->name('update');
        Route::delete('/{subsubcategory}', 'destroy')->name('destroy');
        Route::post('/', 'store')->name('store');
    });

Route::controller(ProductController::class)
    ->prefix('admin/products')
    ->name('admin.products.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{product}/edit', 'edit')->name('edit');
        Route::patch('/{product}', 'update')->name('update');
        Route::patch('/{product}/toggle-status', 'toggleStatus')->name('toggle-status');
        Route::delete('/{product}', 'destroy')->name('destroy');
    });

Route::controller(SliderController::class)
    ->prefix('admin/sliders')
    ->name('admin.sliders.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{slider}/edit', 'edit')->name('edit');
        Route::patch('/{slider}', 'update')->name('update');
        Route::patch('/{slider}/toggle-status', 'toggleStatus')->name('toggle-status');
        Route::delete('/{slider}', 'destroy')->name('destroy');

    });

Route::controller(CouponController::class)
    ->prefix('admin/coupons')
    ->name('admin.coupons.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/{coupon}/edit', 'edit')->name('edit');
        Route::patch('/{coupon}', 'update')->name('update');
        Route::delete('/{coupon}', 'destroy')->name('destroy');
    });
Route::controller(ShippingController::class)
    ->prefix('admin/shipping')
    ->name('admin.shipping.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/divisions', 'divisionsIndex')->name('divisions.index');
        Route::post('/divisions', 'divisionsStore')->name('divisions.store');
        Route::get('/divisions/{division}/edit', 'divisionsEdit')->name('divisions.edit');
        Route::patch('/divisions/{division}', 'divisionsUpdate')->name('divisions.update');
        Route::delete('/divisions/{division}', 'divisionsDestroy')->name('divisions.destroy');
        Route::get('/districts', 'districtsIndex')->name('districts.index');
        Route::post('/districts', 'districtsStore')->name('districts.store');
        Route::get('/districts/{district}/edit', 'districtsEdit')->name('districts.edit');
        Route::patch('/districts/{district}', 'districtsUpdate')->name('districts.update');
        Route::delete('/districts/{district}', 'districtsDestroy')->name('districts.destroy');
        Route::get('/states', 'statesIndex')->name('states.index');
        Route::post('/states', 'statesStore')->name('states.store');
        Route::get('/states/{state}/edit', 'statesEdit')->name('states.edit');
        Route::patch('/states/{state}', 'statesUpdate')->name('states.update');
        Route::delete('/states/{state}', 'statesDestroy')->name('states.destroy');
    });
Route::controller(AdminProfileController::class)
    ->prefix('admin/profile')
    ->name('admin.profile.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });
Route::controller(AdminProfileController::class)
    ->prefix('admin/password')
    ->name('admin.password.')
    ->middleware('admin.active')
    ->group(function (): void {
        Route::get('/', 'editPassword')->name('edit');
        Route::patch('/', 'updatePassword')->name('update');
    });
Route::controller(IndexController::class)->group(function (): void {
    Route::get('/', 'index')->name('index');
    Route::get('/product/{slug}', 'productDetails')->name('frontend.product');
    Route::get('/tag/{tag}', 'taggedProducts')->name('frontend.tag');
    Route::get('/category/{slug}', 'categoryProducts')->name('frontend.category');
    Route::get('/subcategory/{slug}', 'subCategoryProducts')->name('frontend.subcategory');
    Route::get('/subsubcategory/{slug}', 'subSubCategoryProducts')->name('frontend.subsubcategory');
    Route::get('/product/view/modal/{id}', 'productViewModal')->name('frontend.product.modal');
});

Route::controller(CartController::class)->group(function (): void {
    Route::post('/cart/data/store/{id}', 'store')->name('cart.store');
    Route::post('/add-to-wishlist/{product_id}', 'addToWishList')->name('wishlist.store');
    Route::get('/product/mini/cart', 'miniCart')->name('cart.add');
    Route::delete('/cart/remove/{rowId}', 'destroy')->name('cart.remove');
    Route::patch('/cart/update/{rowId}', 'updateCartQuantity')->name('cart.update');
    Route::post('/coupon-apply', 'applyCoupon')->name('coupon.apply');
    Route::delete('/coupon-remove', 'removeCoupon')->name('coupon.remove');
});

Route::controller(CheckoutController::class)->group(function (): void {
    Route::get('/checkout', 'checkoutCreate')->name('checkout.create');
    Route::post('/checkout/store', 'checkoutStore')->name('checkout.store');
    Route::get('/payment', 'paymentPage')->name('payment.page');

});

Route::middleware('auth')->group(function (): void {
    Route::controller(WishlistController::class)->group(function (): void {
        Route::get('/wishlist', 'index')->name('wishlist');
        Route::get('/get-wishlist-products', 'getWishlistProducts')->name('wishlistProducts');
        Route::delete('/remove-from-wishlist/{productId}', 'removeWishlistProduct')->name('removeWishlistProduct');
    });
});

Route::controller(CartPageController::class)->group(function (): void {
    Route::get('/cart', 'index')->name('cart');
    Route::get('/get-cart-products', 'getCartProducts')->name('cartProducts');
    Route::delete('/remove-from-cart/{rowId}', 'removeCartProduct')->name('removeCartProduct');

});
require __DIR__.'/auth.php';
