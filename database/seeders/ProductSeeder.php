<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $dataFile = resource_path('data/products.php');

        if (!file_exists($dataFile)) {
            throw new \RuntimeException('File products.php tidak ditemukan.');
        }

        $data = require $dataFile;
        $products = $data['products'] ?? [];

        // Harga minimum dan maksimum produk Pre-Order.
        $priceRanges = [
            'ider-ider' => [
                'min_price' => 850000,
                'max_price' => 3500000,
            ],
            'tempat-alat-tulis' => [
                'min_price' => 150000,
                'max_price' => 250000,
            ],
            'vas-bunga' => [
                'min_price' => 200000,
                'max_price' => 300000,
            ],
        ];

        foreach ($products as $item) {
            $slug = $item['slug'];

            // Abaikan produk yang slug-nya sudah pernah diproses.
            $category = Category::where('name', $item['category'])->first();

            if (!$category) {
                throw new \RuntimeException(
                    "Kategori {$item['category']} tidak ditemukan."
                );
            }

            // Normalisasi tipe pesanan.
            $orderTypeRaw = strtolower(trim($item['order_type'] ?? 'ready_stock'));

            $isPreOrder = str_contains($orderTypeRaw, 'pre')
                || $orderTypeRaw === 'po';

            $orderType = $isPreOrder ? 'pre_order' : 'ready_stock';

            // Tentukan skema harga.
            $price = $isPreOrder ? null : $item['price'];

            $range = $priceRanges[$slug] ?? [];

            if ($isPreOrder && empty($range)) {
                throw new \RuntimeException(
                    "Rentang harga untuk {$slug} belum ditentukan."
                );
            }

            // Data produk yang akan dimasukkan.
            Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => $item['image'] ?? null,
                    'size' => trim($item['size'] ?? ''),
                    'material' => $item['material'] ?? null,

                    'price' => $price,
                    'min_price' => $range['min_price'] ?? null,
                    'max_price' => $range['max_price'] ?? null,

                    'order_type' => $orderType,
                    'stock' => $isPreOrder
                        ? null
                        : (int) ($item['stock'] ?? 0),

                    'is_featured' => false,
                    'is_active' => true,
                ]
            );
        }
    }
}
