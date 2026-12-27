<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\DeployController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderInvoiceController;
use App\Http\Controllers\OrderLabelController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PcBuilderController;
use App\Http\Controllers\ProductBarcodeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/deploy/{action}', DeployController::class)
    ->withoutMiddleware('web')
    ->name('deploy.run');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('seo.sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('seo.robots');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('product.show');
Route::post('/product/{product:slug}/reviews', [ReviewController::class, 'store'])->name('product.review');
Route::get('/pc-builder', [PcBuilderController::class, 'index'])->name('pc-builder.index');
Route::post('/pc-builder/add-to-cart', [PcBuilderController::class, 'addToCart'])->name('pc-builder.add');
Route::get('/drivers', [DriverController::class, 'index'])->name('drivers.index');
Route::get('/drivers/{driver:slug}/download', [DriverController::class, 'download'])->name('drivers.download');
Route::get('/page/{page:slug}', [PageController::class, 'show'])->name('page.show');

Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/toggle', [CompareController::class, 'toggle'])->name('compare.toggle');
Route::delete('/compare', [CompareController::class, 'clear'])->name('compare.clear');

Route::get('/favorites', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/favorites/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

Route::prefix('cart')->name('cart.')->group(function (): void {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::get('/summary', [CartController::class, 'summary'])->name('summary');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/{product}', [CartController::class, 'update'])->name('update');
    Route::delete('/{product}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/lead', [CheckoutController::class, 'captureLead'])->name('checkout.lead');
Route::post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon.apply');
Route::delete('/checkout/coupon', [CheckoutController::class, 'removeCoupon'])->name('checkout.coupon.remove');
Route::get('/order/{order:order_number}/confirmation', [CheckoutController::class, 'confirmation'])->name('order.confirmation');
Route::get('/track-order', [CheckoutController::class, 'track'])->name('order.track');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.post');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register.post');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/account', [CustomerAuthController::class, 'account'])->name('customer.account');
    Route::put('/account/profile', [CustomerAuthController::class, 'updateProfile'])->name('customer.profile.update');
    Route::put('/account/password', [CustomerAuthController::class, 'updatePassword'])->name('customer.password.update');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
    Route::get('/orders/print-labels', [OrderLabelController::class, 'show'])->name('admin.orders.labels');
    Route::get('/orders/print-invoices', [OrderInvoiceController::class, 'show'])->name('admin.orders.invoices');
    Route::get('/products/print-barcodes', [ProductBarcodeController::class, 'show'])->name('admin.products.barcodes');
});
