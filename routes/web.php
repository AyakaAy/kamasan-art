<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Http;

// Halaman Informasi Publik (HomeController)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::view('/tracking', 'tracking.index')->name('tracking');

// login admin
Route::view('/admin/login', 'admin.login')->name('admin.login');

// Halaman Katalog & Detail Produk (ProductController)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

// Halaman Lacak Pesanan (TrackingController)
Route::get('/tracking', [TrackingController::class, 'index'])
    ->middleware('throttle:20,1')
    ->name('tracking.index');

// Halaman detail hasil pelacakan (menghilangkan error Route [tracking.show] not defined)
Route::get('/tracking/detail', [TrackingController::class, 'show'])
    ->middleware('throttle:20,1')
    ->name('tracking.show');

// home
Route::get('/home', function () {
    return view('home');
});

// katalog produk
Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

// detail produk
Route::get('/products/{slug}', function (string $slug) {
    return view('products.show', ['slug' => $slug]);
})->name('products.show');

// Pemesanan
Route::get('/orders/{slug}', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders/{slug}', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders/success/{trackingCode}', [OrderController::class, 'success'])
    ->name('orders.success');

// provinsi, kota, kecamatan, desa
Route::get('/api/wilayah/{level}/{id?}', function ($level, $id = null) {
    $baseUrl = 'https://wilayah.web.id/api';

    $url = match ($level) {
        'provinces' => "$baseUrl/provinces",
        'regencies' => "$baseUrl/regencies/$id",
        'districts' => "$baseUrl/districts/$id",
        'villages' => "$baseUrl/villages/$id",
        default => null,
    };

    if (!$url) {
        return response()->json(['message' => 'Wilayah tidak ditemukan'], 404);
    }

    $response = Http::timeout(15)->get($url, [
        'limit' => 1000,
        'page' => 1,
    ]);

    return response()->json($response->json(), $response->status());
});

// form login admin
Route::get('/admin/login', function () {
    return view('auth.login');
})->name('admin.login');

// lacak pesanan
Route::get('/tracking', function () {
    return view('tracking.index');
})->name('tracking.index');

// Halaman detail per karya berdasarkan slug
Route::get('/gallery/{slug}', function (string $slug) {
    return view('gallery.show', ['slug' => $slug]);
})->name('gallery.show');

// tetapkan paling bawah ini di akhir file routes/web.php
require __DIR__.'/auth.php';