<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Koleksi — KAMASAN ART</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/home/gallery.css'])
    <style>
        :root {
            --motif-kiri: url("{{ asset('assets/images/kamasan/motif-kiri.png') }}");
            --motif-kanan: url("{{ asset('assets/images/kamasan/motif-kanan.png') }}");
        }
    </style>
</head>
<body class="kamasan-body is-gallery-mode">
    <div class="kamasan-gallery-side kamasan-gallery-side--left" aria-hidden="true"></div>
    <div class="kamasan-gallery-side kamasan-gallery-side--right" aria-hidden="true"></div>

    <div class="kamasan-full-bar">
        @include('layouts.navbar')
    </div>

    @php
        $displayProducts = [
            // ==========================================
            // 1. SIWA SRADHA
            // ==========================================
            [
                'slug' => 'siwa-sradha',
                'name' => 'Siwa Sradha',

                'category' => 'Galeri',
                'category_slug' => 'galeri',
                'category_label' => 'GALERI',

                'availability_slug' => 'sold',
                'order_type' => 'hanya_pameran',
                'view_only' => true,

                'stock' => 0,
                'stok_label' => 'Tidak dijual (pameran)',

                'size' => '65 x 65 cm',
                'material' => 'Kain kanvas',
                'technique' => 'Lukis tangan tradisional Kamasan',

                'description' => 'Sutasoma menceritakan kisah seorang pangeran yang memiliki sifat bijaksana, penuh kasih sayang, dan menjunjung tinggi nilai kebenaran. Dalam perjalanannya, Sutasoma menghadapi berbagai rintangan dan memilih jalan kedamaian daripada kekerasan. Kisah ini mengajarkan pentingnya toleransi, pengorbanan, keteguhan hati, serta cinta kasih terhadap sesama makhluk hidup.',

                'exhibition_label' => 'Hanya Pajangan Galeri (Tidak Dijual)',
                'exhibition_note' => 'Karya ini merupakan koleksi pajangan galeri saja dan tidak diperjualbelikan maupun dibuka untuk pemesanan.',

                'image' => 'assets/images/products/siwa-sradha.webp',
            ],

            // ==========================================
            // 2. BOMA EMBAS
            // ==========================================
            [
                'slug' => 'boma-embas',
                'name' => 'Boma Embas',

                'category' => 'Pajangan Dinding',
                'category_slug' => 'galeri',
                'category_label' => 'Galeri',

                'availability_slug' => 'sold',
                'order_type' => 'hanya_pameran',
                'view_only' => true,

                'stock' => 0,
                'stok_label' => 'Tidak dijual (pameran)',

                'size' => '40 x 60 cm',
                'material' => 'Kain kanvas',
                'technique' => 'Lukis tangan tradisional Kamasan',

                'description' => 'Boma Embas berkaitan dengan kisah Boma, sosok yang dikenal dalam cerita pewayangan Hindu Bali. Kisah Boma menggambarkan kekuatan, keberanian, dan perjalanan tokoh yang memiliki hubungan erat dengan dunia para dewa. Sosok Boma juga menjadi bagian dari cerita yang memperlihatkan pertarungan antara kekuatan besar dan nilai-nilai kebenaran.',

                'exhibition_label' => 'Hanya Pajangan Galeri (Tidak Dijual)',
                'exhibition_note' => 'Karya ini merupakan koleksi pajangan galeri saja dan tidak diperjualbelikan maupun dibuka untuk pemesanan.',

                'image' => 'assets/images/products/boma-embas.webp',
            ],

            // ==========================================
            // 3. SUTASOMA
            // ==========================================
            [
                'slug' => 'sutasoma',
                'name' => 'Sutasoma',

                'category' => 'Galeri',
                'category_slug' => 'galeri',
                'category_label' => 'GALERI',

                'availability_slug' => 'po',
                'order_type' => 'hanya_pameran',
                'view_only' => false,

                'stock' => 0,
                'stok_label' => 'Tidak dijual (pameran)',

                'size' => '65 x 35 cm',
                'material' => 'Kain kanvas',
                'technique' => 'Lukis tangan tradisional Kamasan',

                'description' => 'Sutasoma menceritakan kisah seorang pangeran yang memiliki sifat bijaksana, penuh kasih sayang, dan menjunjung tinggi nilai kebenaran. Dalam perjalanannya, Sutasoma menghadapi berbagai rintangan dan memilih jalan kedamaian daripada kekerasan. Kisah ini mengajarkan pentingnya toleransi, pengorbanan, keteguhan hati, serta cinta kasih terhadap sesama makhluk hidup.',

                'image' => 'assets/images/products/sutasoma.webp',
            ],
        ];

        $placeholderImg = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">'
            . '<rect width="100%" height="100%" fill="#2B2723"/>'
            . '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#A8A29E" font-family="sans-serif" font-size="22">Gambar belum tersedia</text>'
            . '</svg>'
        );

        $resolveGalleryImage = function ($rawImg) use ($placeholderImg) {
            $cleanRaw = trim((string) $rawImg);
            if ($cleanRaw === '') {
                return $placeholderImg;
            }
            if (
                str_starts_with($cleanRaw, 'http://') ||
                str_starts_with($cleanRaw, 'https://') ||
                str_starts_with($cleanRaw, '/')
            ) {
                return $cleanRaw;
            }

            $cleanRel = ltrim($cleanRaw, '/');
            $baseName = pathinfo($cleanRel, PATHINFO_FILENAME);
            $origExt = strtolower(pathinfo($cleanRel, PATHINFO_EXTENSION));
            $extensions = array_values(array_unique(array_filter([
                $origExt === 'wedp' ? 'webp' : $origExt,
                'webp',
                'jpg',
                'jpeg',
                'png',
            ])));

            $origDir = dirname($cleanRel);
            $folders = array_values(array_unique(array_filter([
                ($origDir !== '.' && $origDir !== '') ? $origDir : null,
                'assets/images/products',
                'assets/images/kamasan',
                'images/kamasan',
                'images/products',
                'images',
                'storage',
            ])));

            foreach ($folders as $folder) {
                foreach ($extensions as $ext) {
                    $candidate = trim($folder, '/') . '/' . $baseName . '.' . $ext;
                    if (file_exists(public_path($candidate))) {
                        return asset($candidate);
                    }
                }
            }

            if (file_exists(public_path($cleanRel))) {
                return asset($cleanRel);
            }

            return asset($cleanRel);
        };
    @endphp

    <main class="container py-5">
        <div class="kamasan-stack-container">
            <header class="text-center mx-auto mb-5 reveal-up" style="max-width: 720px; --reveal-delay: 0ms;">
                <div class="kamasan-eyebrow text-uppercase mb-2">
                    &mdash; Kurasi Karya Wayang Kamasan &mdash;
                </div>
                <h1 class="kamasan-serif display-5 fw-semibold mb-3">
                    Gallery Koleksi Wayang Kamasan
                </h1>
                <p class="kamasan-muted-text fs-6 mb-0">
                    Jelajahi beragam karya lukis tradisional Bali.
                </p>
            </header>

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 small kamasan-muted-text reveal-up" style="--reveal-delay: 100ms;">
                <div>
                    Menampilkan <strong class="kamasan-gold-accent">{{ count($displayProducts) }}</strong> koleksi karya
                </div>
                <div class="kamasan-filter-label text-uppercase">Kamasan Art</div>
            </div>

            <div class="d-flex flex-column gap-4" id="productCatalogGrid">
                @foreach ($displayProducts as $index => $product)
                    @php
                        $codeLabel = 'G' . ($index + 1);
                        $orderTypeRaw = strtolower(trim((string) ($product['order_type'] ?? 'hanya_pameran')));
                        $availSlug = strtolower(trim((string) ($product['availability_slug'] ?? '')));
                        $isViewOnly = ($product['view_only'] ?? false) === true || $orderTypeRaw === 'hanya_pameran';
                        $isPo = !$isViewOnly && ($availSlug === 'po' || str_contains($orderTypeRaw, 'pre') || $orderTypeRaw === 'po');
                        $stock = (int) ($product['stock'] ?? 0);
                        $isSold = $isViewOnly || $availSlug === 'sold' || (!$isPo && $stock <= 0);

                        $stockLabel = ucfirst((string) ($product['stok_label']
                            ?? ($isViewOnly ? 'Tidak dijual (pameran)' : ($isSold ? 'Stok Habis' : ($isPo ? 'Pre-Order' : "Ready: {$stock} unit")))));

                        $catLabel = strtoupper((string) ($product['category_label'] ?? $product['category'] ?? 'GALERI'));
                        $sizeVal = $product['size'] ?? '-';
                        $materialVal = $product['material'] ?? 'Kain kanvas';
                        $techniqueShort = str_contains(strtolower((string) ($product['technique'] ?? '')), 'lukis tangan')
                            ? 'Lukis Tangan'
                            : ($product['technique'] ?? 'Lukis Tangan');
                        $titleVal = $product['name'] ?? 'Karya Kamasan';
                        $descVal = trim((string) ($product['description'] ?? ''));
                        $imgSrc = $resolveGalleryImage($product['image'] ?? '');
                        $staggerDelay = min(($index + 1) * 110, 440);
                    @endphp

                    <article class="kamasan-gal-card reveal-up" style="--reveal-delay: {{ $staggerDelay }}ms;">
                        <div class="kamasan-gal-header">
                            <span class="kamasan-gal-code-badge">
                                {{ $codeLabel }} &middot; {{ $catLabel }}
                            </span>

                            <span class="kamasan-gal-stock {{ $isPo ? 'is-po' : ($isSold ? 'is-sold' : '') }}">
                                <span class="kamasan-gal-dot"></span>
                                {{ $stockLabel }}
                            </span>
                        </div>

                        <div class="kamasan-gal-media">
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $titleVal }}"
                                 data-fallback="{{ $placeholderImg }}"
                                 class="kamasan-gallery-card-img">
                        </div>

                        <div class="kamasan-gal-body">
                            <h2 class="kamasan-gal-title">{{ $titleVal }}</h2>

                            @if ($descVal !== '')
                                <p class="kamasan-gal-desc">{{ $descVal }}</p>
                            @endif

                            <div class="kamasan-gal-footer">
                                <span class="kamasan-gal-size">Ukuran: {{ $sizeVal }}</span>
                                <span class="kamasan-gal-material">{{ $materialVal }} &middot; {{ $techniqueShort }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </main>

    @if (\Illuminate\Support\Facades\View::exists('layouts.footer'))
        <div class="kamasan-full-bar">
            @include('layouts.footer')
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            document.body.classList.add('is-gallery-mode');

            document.querySelectorAll('img.kamasan-gallery-card-img[data-fallback]').forEach((img) => {
                img.addEventListener('error', function () {
                    if (img.src !== img.dataset.fallback) {
                        img.src = img.dataset.fallback;
                    }
                }, { once: true });
            });

            const revealItems = document.querySelectorAll('.reveal-up');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -30px 0px'
                });

                revealItems.forEach((el) => observer.observe(el));
            } else {
                revealItems.forEach((el) => el.classList.add('is-visible'));
            }
        })();
    </script>
</body>
</html>