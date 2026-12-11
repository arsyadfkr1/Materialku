<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminMaterialController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderSummaryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ShippingInfoController;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/api/search/suggestions', [CatalogController::class, 'suggestions'])->name('api.search.suggestions');
Route::get('/informasi-pengiriman', [ShippingInfoController::class, 'index'])->name('shipping.info');
Route::post('/api/shipping/calculate', [ShippingInfoController::class, 'calculate'])->name('api.shipping.calculate');
Route::get('/hubungi-toko', [ContactController::class, 'index'])->name('contact.index');
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');

// Kalkulator Material
Route::get('/kalkulator', [CalculatorController::class, 'index'])->name('calculator.index');
Route::post('/api/calculate/ceramic', [CalculatorController::class, 'calculateCeramic'])->name('api.calculate.ceramic');
Route::post('/api/calculate/paint', [CalculatorController::class, 'calculatePaint'])->name('api.calculate.paint');
Route::post('/api/calculate/masonry', [CalculatorController::class, 'calculateMasonry'])->name('api.calculate.masonry');

// Checkout & Ringkasan Pesanan (Tamu)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/lacak-pesanan', [OrderSummaryController::class, 'track'])->name('order.track');
Route::post('/lacak-pesanan/{orderCode}/bukti-pembayaran', [OrderSummaryController::class, 'uploadPaymentProof'])->name('order.upload-payment-proof');
Route::post('/lacak-pesanan/{orderCode}/ulasan', [OrderSummaryController::class, 'storeTestimonial'])->name('order.store-testimonial');
Route::get('/pesanan/{orderCode}', [OrderSummaryController::class, 'show'])->name('order.summary');

// Dashboard & Manajemen Admin (Wajib Login)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminOrderController::class, 'index'])->name('dashboard');
    Route::get('/admin/orders/export-csv', [AdminOrderController::class, 'exportCsv'])->name('admin.orders.export-csv');
    Route::patch('/admin/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::patch('/admin/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('admin.orders.update-payment-status');

    // CRUD Kategori Material
    Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::patch('/admin/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // CRUD Produk Material
    Route::get('/admin/materials', [AdminMaterialController::class, 'index'])->name('admin.materials.index');
    Route::post('/admin/materials', [AdminMaterialController::class, 'store'])->name('admin.materials.store');
    Route::post('/admin/materials/{material}', [AdminMaterialController::class, 'update'])->name('admin.materials.update');
    Route::delete('/admin/materials/{material}', [AdminMaterialController::class, 'destroy'])->name('admin.materials.destroy');

    // Pengaturan Toko
    Route::get('/admin/settings', [AdminSettingController::class, 'edit'])->name('admin.settings.edit');
    Route::patch('/admin/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::fallback(function (Request $request) {
    if ($request->expectsJson() && !$request->header('X-Inertia')) {
        return response()->json(['message' => 'Halaman tidak ditemukan.'], 404);
    }

    $setting = null;
    try {
        $setting = Setting::first();
    } catch (\Throwable) {
        $setting = null;
    }

    return Inertia::render('Errors/NotFound', [
        'setting' => $setting,
        'requestedPath' => '/' . ltrim($request->path(), '/'),
    ])->toResponse($request)->setStatusCode(404);
});
