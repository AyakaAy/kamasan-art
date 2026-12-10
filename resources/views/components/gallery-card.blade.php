@php
    $categorySlug = strtolower($gallery['category_slug'] ?? $product['category'] ?? 'galeri');
    $availabilitySlug = strtolower($product['availability_slug'] ?? $product['availability'] ?? 'ready');
    $detailUrl = $product['detail_url'] ?? (isset($product['id']) ? url('/products/' . $product['id']) : '#');
@endphp

<div class="col-12 col-md-6 col-lg-4 catalog-product-item"
     data-category="{{ $categorySlug }}"
     data-availability="{{ $availabilitySlug }}">
    <article class="kamasan-product-card h-100 d-flex flex-column justify-content-between">
        <div>
            <div class="position-relative overflow-hidden">
                <img src="{{ asset($product['image'] ?? 'assets/images/kamasan/motif-kiri.png') }}"
                     alt="{{ $product['title'] ?? 'Karya Wayang Kamasan' }}"
                     class="w-100 object-fit-cover"
                     style="height: 240px;">
                <span class="position-absolute bottom-0 start-0 m-3 px-2 py-1 small fw-semibold text-uppercase bg-dark text-light border border-secondary rounded-1">
                    {{ $product['category_label'] ?? strtoupper(str_replace('-', ' ', $categorySlug)) }}
                </span>
            </div>

            <div class="p-4 pb-2">
                <div class="d-flex justify-content-between align-items-center small kamasan-muted-text mb-2">
                    <span>Ukuran: {{ $product['size'] ?? '40 x 60 cm' }}</span>
                    <span class="kamasan-gold-accent">{{ $product['material'] ?? 'Kain kanvas' }}</span>
                </div>

                <h3 class="h5 kamasan-serif text-uppercase fw-semibold mb-2">
                    {{ $product['title'] ?? 'Karya Kamasan' }}
                </h3>

                <p class="small kamasan-muted-text mb-3">
                    {{ $product['description'] ?? 'Karya lukis tradisional gaya Kamasan dengan pewarnaan khas.' }}
                </p>
            </div>
        </div>

        <div class="px-4 pb-4 pt-2">
            <div class="small text-uppercase kamasan-muted-text mb-1">Harga Karya</div>
            <div class="fs-4 kamasan-serif mb-3">
                Rp {{ number_format((int) ($product['price'] ?? 0), 0, ',', '.') }}
            </div>

            <a href="{{ $detailUrl }}" class="btn kamasan-btn-primary w-100 py-2 fw-semibold text-uppercase small">
                Lihat Detail &amp; Pesan &rarr;
            </a>
        </div>
    </article>
</div>