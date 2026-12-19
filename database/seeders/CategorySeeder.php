<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pajangan Dinding',
                'description' => 'Koleksi lukisan Wayang Kamasan untuk dekorasi dan pajangan dinding.',
            ],
            [
                'name' => 'Upacara Adat',
                'description' => 'Karya seni dan perlengkapan yang berkaitan dengan kebutuhan upacara adat Bali.',
            ],
            [
                'name' => 'Fashion & Aksesoris',
                'description' => 'Produk kerajinan dan aksesoris dengan sentuhan seni Kamasan.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                $category
            );
        }
    }
}
