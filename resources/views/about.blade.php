@extends('layouts.app')

@section('title', 'Tentang Kami — KAMASAN ART')

@push('styles')
    {{-- Font ikon (hanya font, bukan library JS). Dipakai untuk ikon kartu. --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
@endpush

@php
    /* ---------- Data dari resources/data/site.php ---------- */
    $siteFile = resource_path('data/site.php');
    $siteData = file_exists($siteFile) ? require $siteFile : [];

    $whatsappRaw = $siteData['contact']['whatsapp'] ?? '';
    $instagram = $siteData['contact']['instagram'] ?? '@madekamasan_';

    $cleanWa = preg_replace('/[^0-9]/', '', $whatsappRaw);
    $waNumber = str_starts_with($cleanWa, '0') ? '62' . substr($cleanWa, 1) : $cleanWa;
    $waIsValid = preg_match('/^62[0-9]{8,13}$/', $waNumber) === 1;

    $mapsRaw = $siteData['location']['maps_url']
        ?? $siteData['contact']['google_maps_url']
        ?? $siteData['google_maps_url']
        ?? '';

    $addressFull = $siteData['location']['address'] ?? $siteData['address'] ?? '';
    $shortAddress = $siteData['location']['short_address']
        ?? $siteData['short_address']
        ?? $addressFull;

    $mapsQuery = $addressFull !== ''
        ? $addressFull
        : (($siteData['brand'] ?? 'KAMASAN ART') . ' Kamasan Klungkung Bali');

    $googleMapsUrl = $mapsRaw !== ''
        ? $mapsRaw
        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapsQuery);

    $studio = [
        'name' => $siteData['brand'] ?? 'KAMASAN ART',
        'tagline' => $siteData['tagline'] ?? 'Merawat Warisan Seni Lukis Kamasan Bali',
        'address' => $addressFull,
        'instagram' => $instagram,
        'instagram_url' => 'https://instagram.com/' . ltrim($instagram, '@'),
        'whatsapp_label' => $whatsappRaw,
        'whatsapp_url' => $waIsValid ? "https://wa.me/{$waNumber}" : null,
        'short_address' => $shortAddress,
        'google_maps_url' => $googleMapsUrl,
    ];

    /* ---------- Data dari resources/data/about.php ---------- */
    $aboutFile = resource_path('data/about.php');
    $about = file_exists($aboutFile) ? require $aboutFile : [];

    $aboutName = ucwords(strtolower($about['name'] ?? 'Made Kamasan'));   // "MADE KAMASAN" -> "Made Kamasan"
    $owner = $about['owner'] ?? [];
    $values = $about['values'] ?? [];
    $valueIcons = ['spa', 'verified', 'auto_awesome'];                    // ikon dekoratif saja

    /*
     * Data 'process' di about.php berbentuk datar:
     * 'Tahapan 1' + 'image', 'Tahapan 2' + 'image 2', 'Tahapan 3' + 'image 3'.
     * Di sini kita ubah menjadi daftar langkah agar mudah di-loop.
     */
    $processData = $about['process'] ?? [];
    $processSteps = [];
    for ($n = 1; isset($processData["Tahapan $n"]); $n++) {
        $processSteps[] = [
            'title' => ucwords(strtolower($processData["Tahapan $n"])),
            'image' => $processData[$n === 1 ? 'image' : "image $n"] ?? null,
        ];
    }

    /*
     * Deskripsi tiap tahap TIDAK ada di about.php. Kosongkan array ini kalau
     * hanya ingin menampilkan data dari about.php; isi hanya dengan teks yang
     * sudah dikonfirmasi pihak studio.
     */
    $processTexts = [
        'Dari akar kata reka yang berarti membentuk, menyusun kembali, atau menggambar—tahap awal merancang komposisi adegan, tokoh, dan alur cerita Kamasan pada media yang telah disiapkan.',
        'Dari kata dasar cawi yang bermakna mengukir, memahat, atau menegaskan bentuk—mempertegas garis dan detail ornamen agar struktur tokoh serta motif tampak lebih berdimensi.',
        'Pengisian dan penyempurnaan warna pada bidang tokoh, latar, serta ornamen sesuai karakter seni lukis Kamasan hingga karya tampil utuh dan berwibawa.',
    ];
@endphp

@section('content')
<div class="about-page">

    {{-- 1. ABOUT HERO --}}
    <header class="about-hero">
        <div class="about-container">
            <p class="about-hero__tagline">{{ $studio['tagline'] }}</p>
            <h1 class="about-title about-title--hero about-hero__heading">{{ $about['title'] ?? 'Tentang Kami' }}</h1>
            @if (!empty($about['studio']))
                <p class="about-lead">{{ $about['studio'] }}</p>
            @endif
        </div>
    </header>

    {{-- 2. OUR STORY / SEJARAH STUDIO --}}
    {{-- Memakai $about['story'] jika nanti diaktifkan, kalau belum memakai $about['description'] --}}
    <section class="about-section" id="our-story">
        <div class="about-container about-split">
            <div class="about-media">
                {{-- Ganti path ini jika sudah ada foto khusus sejarah studio, misal: assets/images/about/story.webp --}}
                <img src="{{ asset('assets/images/hero/landing-pages.jpg') }}" alt="Sejarah dan perjalanan studio {{ $aboutName }}" loading="lazy">
            </div>
            <div>
                <h2 class="about-title">Sejarah Studio</h2>
                <p class="about-text">{{ $about['story'] ?? $about['description'] ?? '' }}</p>
            </div>
        </div>
    </section>

    {{-- 3. PROFIL MADE KAMASAN + NILAI --}}
<section class="about-section" id="profil">
    <div class="about-container">

        {{-- Bagian atas: profil --}}
        <div class="about-split about-split--reverse about-split--stretch">
            <div class="about-media">
                @if (!empty($owner['image']))
                    <img src="{{ asset($owner['image']) }}" alt="{{ $owner['name'] ?? $aboutName }}, pemilik studio {{ $aboutName }}" loading="lazy">
                @endif
            </div>
            <div>
                <h2 class="about-title">Profil {{ $aboutName }}</h2>
                @if (!empty($owner['description']))
                    <p class="about-text">{{ $owner['description'] }}</p>
                @endif

                <ul class="about-facts">
                    <li>
                        <span class="about-facts__label">Studio</span>
                        <span class="about-facts__value">{{ $aboutName }}</span>
                    </li>
                    @if (!empty($owner['name']))
                        <li>
                            <span class="about-facts__label">Pemilik</span>
                            <span class="about-facts__value">{{ $owner['name'] }}</span>
                        </li>
                    @endif
                    @if ($studio['address'])
                        <li>
                            <span class="about-facts__label">Alamat</span>
                            <span class="about-facts__value">{{ $studio['address'] }}</span>
                        </li>
                    @endif
                    <li>
                        <span class="about-facts__label">Instagram</span>
                        <span class="about-facts__value">
                            <a href="{{ $studio['instagram_url'] }}" target="_blank" rel="noopener">{{ $studio['instagram'] }}</a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bagian bawah: nilai (hanya tampil jika ada data) --}}
        @if (count($values) > 0)
            <div class="about-values-block">
                <div class="about-section-head about-section-head--center">
                    <h3 class="about-title about-title--sub">Nilai yang Kami Pegang</h3>
                </div>

                {{-- <ol> karena nilai-nilai ini bernomor --}}
                <ol class="about-value-list">
                    @foreach ($values as $value)
                        <li class="about-value">
                            <span class="about-value__no" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="about-value__icon" aria-hidden="true">
                                <span class="material-symbols-outlined">{{ $valueIcons[$loop->index % count($valueIcons)] }}</span>
                            </span>
                            <p class="about-value__text">{{ $value }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

    </div>
</section>

    {{-- 4. PROSES PENGERJAAN LUKISAN --}}
    <section class="about-section" id="proses">
        <div class="about-container">
            <div class="about-section-head about-section-head--center">
                <h2 class="about-title">Proses Pengerjaan Lukisan</h2>
            </div>

            @if (count($processSteps) > 0)
                <ol class="about-steps">
                    @foreach ($processSteps as $step)
                        <li class="about-step">
                            @if ($step['image'])
                                <div class="about-step__media">
                                    <img src="{{ asset($step['image']) }}" alt="Tahap {{ $loop->iteration }}: {{ $step['title'] }}" loading="lazy">
                                </div>
                            @endif
                            <div class="about-step__body">
                                <span class="about-step__no">{{ $loop->iteration }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                @if (!empty($processTexts[$loop->index]))
                                    <p>{{ $processTexts[$loop->index] }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="about-text">Dokumentasi proses pengerjaan belum tersedia.</p>
            @endif
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.about-page');
    if (!page || !('IntersectionObserver' in window)) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const targets = page.querySelectorAll(
        '.about-hero .about-container > *, ' +
        '.about-split > *, ' +
        '.about-section-head, ' +
        '.about-card, ' +
        '.about-value, ' +
        '.about-slider, ' +
        '.about-step'
    );

    targets.forEach((el) => {
        el.classList.add('about-reveal');

        const index = Array.from(el.parentElement.children).indexOf(el);
        el.style.setProperty('--about-delay', Math.min(index, 4) * 120 + 'ms');
    });

    page.classList.add('about-anim');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    // Tunggu 2 frame supaya keadaan awal (tersembunyi) sempat tergambar,
    // baru mulai mengamati. Dengan begitu elemen di layar pertama
    // (hero dan sejarah studio) juga ikut beranimasi.
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            targets.forEach((el) => observer.observe(el));
        });
    });
});
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const viewport = slider.querySelector('[data-slider-viewport]');
        const count = viewport.children.length;
        const dots = slider.querySelectorAll('[data-slider-dot]');
        const prev = slider.querySelector('[data-slider-prev]');
        const next = slider.querySelector('[data-slider-next]');

        const current = () => Math.round(viewport.scrollLeft / viewport.clientWidth);

        const goTo = (index) => {
            viewport.scrollTo({
                left: index * viewport.clientWidth,
                behavior: reduceMotion ? 'auto' : 'smooth',
            });
        };

        const updateDots = () => {
            const active = current();
            dots.forEach((dot, i) => {
                dot.setAttribute('aria-current', i === active ? 'true' : 'false');
            });
        };

        // Berputar: dari gambar terakhir kembali ke yang pertama, dan sebaliknya
        if (next) next.addEventListener('click', () => goTo((current() + 1) % count));
        if (prev) prev.addEventListener('click', () => goTo((current() - 1 + count) % count));
        dots.forEach((dot, i) => dot.addEventListener('click', () => goTo(i)));

        // Tombol keyboard saat slider sedang difokuskan
        viewport.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') { e.preventDefault(); goTo((current() + 1) % count); }
            if (e.key === 'ArrowLeft')  { e.preventDefault(); goTo((current() - 1 + count) % count); }
        });

        viewport.addEventListener('scroll', updateDots, { passive: true });
        window.addEventListener('resize', updateDots);
        updateDots();
    });
});
</script>
@endpush