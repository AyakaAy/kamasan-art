<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Koleksi — KAMASAN ART</title>

    {{-- Bootstrap & Fonts --}}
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
        // Data karya dikirim dari ProductController::gallery() sebagai $displayProducts
        $defaultMaterial = 'Kain kanvas';

        /*
        |--------------------------------------------------------------------------
        | Gambar placeholder
        |--------------------------------------------------------------------------
        */
        $placeholderImg = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">'
            . '<rect width="100%" height="100%" fill="#2B2723"/>'
            . '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#A8A29E" font-family="sans-serif" font-size="22">Gambar belum tersedia</text>'
            . '</svg>'
        );

        /*
        |--------------------------------------------------------------------------
        | Resolver URL gambar
        |--------------------------------------------------------------------------
        | - URL penuh / path absolut langsung dipakai.
        | - Path relatif dicari di beberapa folder & ekstensi sampai ketemu.
        */
        $resolveGalleryImage = function (?string $rawImg) use ($placeholderImg): string {
            $path = trim((string) $rawImg);

            if ($path === '') {
                return $placeholderImg;
            }

            if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://', '/'])) {
                return $path;
            }

            $relative = ltrim($path, '/');
            $baseName = pathinfo($relative, PATHINFO_FILENAME);
            $origExt  = strtolower(pathinfo($relative, PATHINFO_EXTENSION));
            $origDir  = dirname($relative);

            // 'wedp' adalah typo umum dari 'webp'
            $extensions = array_unique(array_filter([
                $origExt === 'wedp' ? 'webp' : $origExt,
                'webp', 'jpg', 'jpeg', 'png',
            ]));

            $folders = array_unique(array_filter([
                in_array($origDir, ['.', ''], true) ? null : $origDir,
                'assets/images/products',
                'assets/images/kamasan',
                'images/kamasan',
                'images/products',
                'images',
                'storage',
            ]));

            foreach ($folders as $folder) {
                foreach ($extensions as $ext) {
                    $candidate = trim($folder, '/') . '/' . $baseName . '.' . $ext;

                    if (file_exists(public_path($candidate))) {
                        return asset($candidate);
                    }
                }
            }

            // Tidak ketemu di mana pun: kembalikan path aslinya
            return asset($relative);
        };
    @endphp

    <main class="container py-5">
        <div class="kamasan-stack-container">

            {{-- Header --}}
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

            {{-- Ringkasan jumlah koleksi --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 small kamasan-muted-text reveal-up"
                 style="--reveal-delay: 100ms;">
                <div>
                    Menampilkan <strong class="kamasan-gold-accent">{{ count($displayProducts) }}</strong> koleksi karya
                </div>
                <div class="kamasan-filter-label text-uppercase">Kamasan Art</div>
            </div>

            {{-- Daftar karya --}}
            <div class="d-flex flex-column gap-4" id="productCatalogGrid">
                @foreach ($displayProducts as $index => $product)
                    @php
                        // --- Status ketersediaan ---
                        $orderType = strtolower(trim((string) ($product['order_type'] ?? 'hanya_pameran')));
                        $availSlug = strtolower(trim((string) ($product['availability_slug'] ?? '')));
                        $stock     = (int) ($product['stock'] ?? 0);

                        $isViewOnly = ($product['view_only'] ?? false) === true || $orderType === 'hanya_pameran';
                        $isPo       = !$isViewOnly && ($availSlug === 'po' || $orderType === 'po' || str_contains($orderType, 'pre'));
                        $isSold     = $isViewOnly || $availSlug === 'sold' || (!$isPo && $stock <= 0);

                        $statusClass = $isPo ? 'is-po' : ($isSold ? 'is-sold' : '');

                        $defaultStockLabel = match (true) {
                            $isViewOnly => 'Tidak dijual (pameran)',
                            $isSold     => 'Stok Habis',
                            $isPo       => 'Pre-Order',
                            default     => "Ready: {$stock} unit",
                        };
                        $stockLabel = ucfirst((string) ($product['stok_label'] ?? $defaultStockLabel));

                        // --- Data tampilan ---
                        $codeLabel = 'G' . ($index + 1);
                        $catLabel  = strtoupper((string) ($product['category_label'] ?? $product['category'] ?? 'GALERI'));
                        $title     = $product['name'] ?? 'Karya Kamasan';
                        $desc      = trim((string) ($product['description'] ?? ''));
                        $size      = $product['size'] ?? '-';
                        $material  = $product['material'] ?? $defaultMaterial;
                        $technique = $product['technique'] ?? 'Lukis Tangan';
                        $techniqueShort = str_contains(strtolower($technique), 'lukis tangan') ? 'Lukis Tangan' : $technique;

                        $imgSrc       = $resolveGalleryImage($product['image'] ?? '');
                        $revealDelay  = min(($index + 1) * 110, 440);
                    @endphp

                    <article class="kamasan-gal-card reveal-up" style="--reveal-delay: {{ $revealDelay }}ms;">
                        <div class="kamasan-gal-header">
                            <span class="kamasan-gal-code-badge">
                                {{ $codeLabel }} &middot; {{ $catLabel }}
                            </span>

                            <span class="kamasan-gal-stock {{ $statusClass }}">
                                <span class="kamasan-gal-dot"></span>
                                {{ $stockLabel }}
                            </span>
                        </div>

                        <div class="kamasan-gal-media">
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $title }}"
                                 data-fallback="{{ $placeholderImg }}"
                                 class="kamasan-gallery-card-img">
                        </div>

                        <div class="kamasan-gal-body">
                            <h2 class="kamasan-gal-title">{{ $title }}</h2>

                            @if ($desc !== '')
                                <p class="kamasan-gal-desc">{{ $desc }}</p>
                            @endif

                            <div class="kamasan-gal-footer">
                                <span class="kamasan-gal-size">Ukuran: {{ $size }}</span>
                                <span class="kamasan-gal-material">{{ $material }} &middot; {{ $techniqueShort }}</span>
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
            // Ganti gambar yang gagal dimuat dengan placeholder
            document.querySelectorAll('img.kamasan-gallery-card-img[data-fallback]').forEach((img) => {
                img.addEventListener('error', () => {
                    if (img.src !== img.dataset.fallback) {
                        img.src = img.dataset.fallback;
                    }
                }, { once: true });
            });

            // Animasi reveal saat elemen masuk viewport
            const revealItems = document.querySelectorAll('.reveal-up');

            if (!('IntersectionObserver' in window)) {
                revealItems.forEach((el) => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -30px 0px',
            });

            revealItems.forEach((el) => observer.observe(el));
        })();
    </script>
</body>
</html>
