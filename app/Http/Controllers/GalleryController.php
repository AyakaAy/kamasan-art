
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    private function getGalleryProducts()
    {
        $galleryData = require resource_path('data/gallery.php');

        return $galleryData['products'] ?? [];
    }

    public function index()
    {
        $Gallery = $this->getGalleryProducts();

        return view('gallery.index', compact('Gallery'));
    }

    public function show($slug)
    {
        $products = $this->getGalleryProducts();

        $product = collect($products)->first(function ($item) use ($slug) {
            return ($item['slug'] ?? '') === $slug;
        });

        if (!$product) {
            abort(404);
        }

        return view('gallery.show', [
            'product' => $product,
            'slug' => $slug,
        ]);
    }
}
