<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;

// ==================================================
// HALAMAN INFORMASI PUBLIK (HomeController)
// ==================================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/home', [HomeController::class, 'index']);

Route::get('/about', [HomeController::class, 'about'])
    ->name('about');

Route::get('/contact', [HomeController::class, 'contact'])
    ->name('contact');


// ==================================================
// KATALOG & DETAIL PRODUK (ProductController)
// ==================================================

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])
    ->name('products.show');


// ==================================================
// GALLERY (ProductController)
// ==================================================

Route::get('/galeri', [ProductController::class, 'gallery'])
    ->name('gallery');


// ==================================================
// PEMESANAN (OrderController)
// ==================================================

Route::get('/orders/{slug}', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders/{slug}', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders/success/{trackingCode}', [OrderController::class, 'success'])
    ->name('orders.success');


// ==================================================
// TRACKING PESANAN (TrackingController)
// ==================================================

Route::get('/tracking', [TrackingController::class, 'index'])
    ->middleware('throttle:20,1')
    ->name('tracking.index');

Route::get('/tracking/detail', [TrackingController::class, 'show'])
    ->middleware('throttle:20,1')
    ->name('tracking.show');


// ==================================================
// ADMIN DASHBOARD
// ==================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Orders (Manajemen Pesanan)
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', fn () => view('admin.orders.index'))->name('index');
            Route::get('/{id}', fn ($id) => view('admin.orders.show', compact('id')))->name('show');
        });

        // Products (Katalog & Stok)
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', fn () => view('admin.products.index'))->name('index');
            Route::get('/create', fn () => view('admin.products.create'))->name('create');
            Route::get('/{id}', fn ($id) => view('admin.products.show', compact('id')))->name('show');
            Route::get('/{id}/edit', fn ($id) => view('admin.products.edit', compact('id')))->name('edit');
        });
    });


// ==================================================
// API WILAYAH INDONESIA
// ==================================================

Route::get('/api/wilayah/{level}/{id?}', function ($level, $id = null) {

    $baseUrl = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    $url = match ($level) {
        'provinces' => "$baseUrl/provinces.json",
        'regencies' => $id ? "$baseUrl/regencies/$id.json" : null,
        'districts' => $id ? "$baseUrl/districts/$id.json" : null,
        'villages'  => $id ? "$baseUrl/villages/$id.json" : null,
        default     => null,
    };

    if (!$url) {
        return response()->json([
            'status' => 'error',
            'message' => 'Wilayah tidak ditemukan',
            'data' => [],
        ], 404);
    }

    // Cache selama 24 jam
    $data = Cache::remember(
        "wilayah_{$level}_{$id}",
        now()->addDay(),
        function () use ($url) {

            $response = Http::withoutVerifying()
                ->timeout(15)
                ->get($url);

            if (!$response->successful() || !is_array($response->json())) {
                return [];
            }

            // Menyesuaikan key ID menjadi code untuk JavaScript
            return collect($response->json())
                ->map(fn ($item) => [
                    'code' => $item['id'] ?? '',
                    'name' => $item['name'] ?? '',
                ])
                ->values()
                ->all();
        }
    );

    return response()->json([
        'status' => 'success',
        'data' => $data,
    ]);
});


// ==================================================
// AUTHENTICATION ROUTES
// ==================================================

require __DIR__ . '/auth.php';