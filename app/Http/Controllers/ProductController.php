<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;

class ProductController extends Controller
{
    /**
     * Halaman katalog produk.
     */
    public function index()
    {
        $products = $this->loadProducts();

        return view('products.index', compact('products'));
    }

    /**
     * Halaman galeri koleksi (pajangan / pameran).
     */
    public function gallery()
    {
        return view('gallery', [ // sesuaikan dengan lokasi file blade galeri
            'displayProducts' => $this->loadProducts('gallery.php'),
        ]);
    }

    /**
     * Halaman detail produk.
     */
    public function show(string $slug)
    {
        $allProducts = $this->loadProducts();

        $product = collect($allProducts)->firstWhere('slug', $slug);

        abort_if(!$product, 404);

        $relatedProducts = collect($allProducts)
            ->reject(fn ($item) => ($item['slug'] ?? '') === $product['slug'])
            ->unique('slug')
            ->take(3)
            ->all();

        $rawPrice = $product['price'] ?? null;

        return view('products.show', array_merge(
            $this->resolveAvailability($product),
            [
                'slug'            => $slug,
                'product'         => $product,
                'relatedProducts' => $relatedProducts,
                'allProducts'     => $allProducts,
                'rawPrice'        => $rawPrice,
                'formattedPrice'  => $this->formatPrice($rawPrice),
                'catalogUrl'      => Route::has('products.index')
                    ? route('products.index')
                    : url('/products'),
                'orderUrl'        => Route::has('orders.create')
                    ? route('orders.create', ['slug' => $product['slug']])
                    : '#',
            ]
        ));
    }

    /**
     * Membaca data produk statis dari resources/data/{file}.
     */
    private function loadProducts(string $file = 'products.php'): array
    {
        $path = resource_path("data/{$file}");
        $data = file_exists($path) ? require $path : [];

        return $data['products'] ?? [];
    }

    /**
     * Menentukan tipe pemesanan dan ketersediaan stok produk.
     */
    private function resolveAvailability(array $product): array
    {
        $orderTypeRaw = strtolower(trim($product['order_type'] ?? 'ready_stock'));
        $isPreOrder   = str_contains($orderTypeRaw, 'pre') || $orderTypeRaw === 'po';
        $stock        = (int) ($product['stock'] ?? 0);
        $isOutOfStock = !$isPreOrder && $stock <= 0;

        return [
            'orderTypeRaw'      => $orderTypeRaw,
            'isPreOrder'        => $isPreOrder,
            'stock'             => $stock,
            'isOutOfStock'      => $isOutOfStock,
            'availabilityKey'   => $isOutOfStock ? 'sold' : ($isPreOrder ? 'po' : 'ready'),
            'availabilityLabel' => match (true) {
                $isOutOfStock => 'Stok Habis',
                $isPreOrder   => 'Pre-Order',
                default       => "Ready: {$stock} unit",
            },
        ];
    }

    /**
     * Memformat harga menjadi "Rp 1.000.000", atau "Hubungi Studio" jika kosong.
     */
    private function formatPrice(mixed $price): string
    {
        if (is_string($price) && trim($price) !== '') {
            $price = trim($price);

            return str_starts_with($price, 'Rp') ? $price : "Rp {$price}";
        }

        if (is_numeric($price) && (float) $price > 0) {
            return 'Rp ' . number_format((float) $price, 0, ',', '.');
        }

        return 'Hubungi Studio';
    }
}