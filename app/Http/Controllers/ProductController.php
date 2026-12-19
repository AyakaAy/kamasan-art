<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Route;

class ProductController extends Controller
{
    /**
     * Mengambil produk aktif dari database dalam format
     * array agar tetap kompatibel dengan Blade yang ada.
     */
    private function loadProducts(): array
    {
        return Product::with('category')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get()
            ->map(function ($product) {
                $data = $product->toArray();

                // Pertahankan format category yang digunakan Blade lama.
                $data['category'] = $product->category?->name ?? 'Koleksi';
                $data['category_slug'] = $product->category?->slug ?? 'koleksi';

                return $data;
            })
            ->all();
    }

    /**
     * Halaman katalog produk.
     */
    public function index()
    {
        $products = $this->loadProducts();

        return view('products.index', compact('products'));
    }

    /**
     * Halaman galeri.
     * Galeri menggunakan produk yang sama dengan katalog,
     * bukan lagi mengambil gallery.php.
     */
   public function gallery()
    {
        $selectedGallery = [
            'siwa-sradha',
            'boma-embas',
            'sutasoma',
        ];

        $displayProducts = collect($this->loadProducts())
            ->whereIn('slug', $selectedGallery)
            ->values()
            ->all();

    return view('gallery', compact('displayProducts'));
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
            ->filter(fn ($item) =>
                $item['slug'] !== $product['slug']
                && $item['category_slug'] === $product['category_slug']
            )
            ->take(3)
            ->values()
            ->all();

        // Jika produk dalam kategori yang sama kurang dari 3,
        // lengkapi dengan produk dari kategori lain.
        if (count($relatedProducts) < 3) {
            $additionalProducts = collect($allProducts)
                ->reject(fn ($item) =>
                    $item['slug'] === $product['slug']
                    || collect($relatedProducts)->contains('slug', $item['slug'])
                )
                ->take(3 - count($relatedProducts));

            $relatedProducts = array_merge(
                $relatedProducts,
                $additionalProducts->all()
            );
        }

        $rawPrice = $product['price'] ?? null;

        return view('products.show', array_merge(
            $this->resolveAvailability($product),
            [
                'slug' => $slug,
                'product' => $product,
                'relatedProducts' => $relatedProducts,
                'allProducts' => $allProducts,
                'rawPrice' => $rawPrice,
                'formattedPrice' => $this->formatPrice($product),
                'catalogUrl' => Route::has('products.index')
                    ? route('products.index')
                    : url('/products'),
                'orderUrl' => Route::has('orders.create')
                    ? route('orders.create', ['slug' => $product['slug']])
                    : '#',
            ]
        ));
    }

    /**
     * Menentukan tipe pemesanan dan ketersediaan stok.
     */
    private function resolveAvailability(array $product): array
    {
        $isPreOrder = $product['order_type'] === 'pre_order';
        $stock = (int) ($product['stock'] ?? 0);
        $isOutOfStock = !$isPreOrder && $stock <= 0;

        return [
            'orderTypeRaw' => $product['order_type'],
            'isPreOrder' => $isPreOrder,
            'stock' => $stock,
            'isOutOfStock' => $isOutOfStock,
            'availabilityKey' => $isOutOfStock
                ? 'sold'
                : ($isPreOrder ? 'po' : 'ready'),
            'availabilityLabel' => match (true) {
                $isOutOfStock => 'Stok Habis',
                $isPreOrder => 'Pre-Order',
                default => "Ready: {$stock} unit",
            },
        ];
    }

    /**
     * Memformat harga tetap atau rentang harga.
     */
    private function formatPrice(array $product): string
    {
        if ($product['price'] !== null) {
            return 'Rp ' . number_format(
                (int) $product['price'],
                0,
                ',',
                '.'
            );
        }

        if (
            $product['min_price'] !== null
            && $product['max_price'] !== null
        ) {
            return 'Rp ' . number_format(
                (int) $product['min_price'],
                0,
                ',',
                '.'
            ) . ' – Rp ' . number_format(
                (int) $product['max_price'],
                0,
                ',',
                '.'
            );
        }

        return 'Hubungi Studio';
    }
}
