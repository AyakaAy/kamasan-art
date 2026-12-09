<section class="km-home-sans py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-2 text-[#F5C767] text-[11px] font-semibold tracking-[0.2em] uppercase">
                    <span class="w-8 h-px bg-[#F5C767]/60"></span> Koleksi Pilihan
                </span>
                <h2 class="km-home-serif text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold leading-[1.2] text-stone-100 mt-5">
                    Mahakarya Pilihan <span class="italic font-normal text-[#F5C767]">Kamasan Klasik</span>
                </h2>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 border border-amber-500/30 bg-white/5 px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.15em] text-stone-200 transition hover:bg-white/10">
                Lihat Semua Katalog <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($featuredProducts ?? [] as $product)
                @php
                    $productName = data_get($product, 'name') ?? data_get($product, 'title') ?? 'Lukisan Kamasan';
                    $productImage = data_get($product, 'image');
                    $productMedium = data_get($product, 'medium') ?? 'Pigmen alami di kain blacu';
                    $productSize = data_get($product, 'size') ?? '60 × 90 cm';
                    $productPrice = data_get($product, 'price');

                    if (!empty($productImage)) {
                        $cleanPath = ltrim($productImage, '/');
                        $imageUrl = str_starts_with($cleanPath, 'assets/')
                            ? asset($cleanPath)
                            : asset('assets/images/products/' . $cleanPath);
                    } else {
                        $imageUrl = null;
                    }
                @endphp
                <article class="group overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511] transition hover:border-amber-500/40">
                    <div class="km-home-batik-bg relative aspect-[4/5] overflow-hidden">
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" alt="{{ $productName }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center">
                                <span class="km-home-serif px-8 text-center text-5xl italic text-[#F5C767]/25" aria-hidden="true">Kamasan</span>
                            </div>
                        @endif
                        <span class="absolute left-4 top-4 rounded-full border border-amber-500/30 bg-black/60 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.15em] text-amber-300">Tersedia</span>
                    </div>
                    <div class="p-5">
                        <h3 class="km-home-serif text-xl font-semibold leading-snug text-stone-100">{{ $productName }}</h3>
                        <p class="mt-2 text-xs uppercase tracking-[0.12em] text-stone-500">{{ $productMedium }} • {{ $productSize }}</p>
                        <div class="mt-4 flex items-center justify-between gap-3 border-t border-amber-500/15 pt-4">
                            <span class="text-sm font-semibold text-[#F5C767]">
                                @if (is_numeric($productPrice))
                                    Rp {{ number_format((float) $productPrice, 0, ',', '.') }}
                                @elseif (!empty($productPrice))
                                    {{ $productPrice }}
                                @else
                                    Harga Inquiry
                                @endif
                            </span>
                            <a href="{{ route('products.index') }}" class="text-[11px] font-semibold uppercase tracking-[0.15em] text-stone-300 transition hover:text-[#F5C767]">Detail →</a>
                        </div>
                    </div>
                </article>
            @empty
                @php
                    $fallbackProducts = [
                        [
                            'title' => 'Bima Swarga',
                            'image' => 'assets/images/products/bima-swarga.webp',
                            'medium' => 'Pigmen alami di kain blacu',
                            'size' => '60 × 90 cm',
                            'badge' => 'Koleksi Utama',
                        ],
                        [
                            'title' => 'Garuda Wisnu Kencana',
                            'image' => 'assets/images/products/garuda-wisnu-kencana.webp',
                            'medium' => 'Pigmen mineral di kain blacu',
                            'size' => '70 × 100 cm',
                            'badge' => 'Klasik Gelgel',
                        ],
                        [
                            'title' => 'Ider-Ider Klasik',
                            'image' => 'assets/images/products/ider-ider.webp',
                            'medium' => 'Pigmen alami di kain blacu',
                            'size' => '50 × 70 cm',
                            'badge' => 'Ber-Sertifikat',
                        ],
                        [
                            'title' => 'Siwa Murti',
                            'image' => 'assets/images/products/siwa-murti.webp',
                            'medium' => 'Pigmen tumbuhan di kain blacu',
                            'size' => '60 × 80 cm',
                            'badge' => 'Langka',
                        ],
                    ];
                @endphp
                @foreach ($fallbackProducts as $fallback)
                    <article class="group overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511] transition hover:border-amber-500/40">
                        <div class="km-home-batik-bg relative aspect-[4/5] overflow-hidden">
                            <img src="{{ asset($fallback['image']) }}" alt="{{ $fallback['title'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                            <span class="absolute left-4 top-4 rounded-full border border-amber-500/30 bg-black/60 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.15em] text-amber-300">{{ $fallback['badge'] }}</span>
                        </div>
                        <div class="p-5">
                            <h3 class="km-home-serif text-xl font-semibold leading-snug text-stone-100">{{ $fallback['title'] }}</h3>
                            <p class="mt-2 text-xs uppercase tracking-[0.12em] text-stone-500">{{ $fallback['medium'] }} • {{ $fallback['size'] }}</p>
                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-amber-500/15 pt-4">
                                <span class="text-sm font-semibold text-[#F5C767]">Harga Inquiry</span>
                                <a href="{{ route('products.index') }}" class="text-[11px] font-semibold uppercase tracking-[0.15em] text-stone-300 transition hover:text-[#F5C767]">Detail →</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

