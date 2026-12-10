<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami — KAMASAN ART</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Font ikon (hanya font, bukan library JS). Dipakai untuk ikon nilai. --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">

    @vite(['resources/css/app.css', 'resources/css/home/about.css'])
</head>
<body class="km-body">
    @include('layouts.navbar')

    <main id="mainContent" class="km-main-content">
    <div class="about-page" @style(['--about-silhouette: url(' . asset($bg['hero']['image'] ?? '') . ')' => isset($bg['hero'])])>

        {{-- 1. ABOUT HERO --}}
        <header class="about-hero">
            <div class="about-container">
                <p class="about-hero__tagline">{{ $site['tagline'] ?? 'Preserving the Heritage of Kamasan Painting' }}</p>
                <h1 class="about-title about-title--hero about-hero__heading">{{ $about['title'] ?? 'Tentang Kami' }}</h1>
                @if (!empty($about['studio']))
                    <p class="about-lead">{{ $about['studio'] }}</p>
                @endif
            </div>
        </header>

        {{-- 2. OUR STORY / SEJARAH STUDIO --}}
        {{-- Memakai $about['story'] jika nanti diaktifkan, kalau belum memakai $about['description'] --}}
        <section class="about-section" id="our-story">
            @isset($bg['story'])
                <div class="about-sil" aria-hidden="true" @style(['--about-sil-img: url(' . asset($bg['story']['image']) . ')', '--about-sil-x: ' . ($bg['story']['x'] ?? '90%')])></div>
            @endisset

            <div class="about-container about-split">
                <div class="about-media">
                    {{-- Ganti path ini jika sudah ada foto khusus sejarah studio, misal: assets/images/about/story.webp --}}
                    <img src="{{ asset('assets/images/hero/landing-pages.webp') }}" alt="Sejarah dan perjalanan studio {{ $aboutName }}" loading="lazy">
                </div>
                <div>
                    <h2 class="about-title">Sejarah Studio</h2>
                    <p class="about-text">{{ $about['story'] ?? $about['description'] ?? '' }}</p>
                </div>
            </div>
        </section>

        {{-- 3. PROFIL MADE KAMASAN + NILAI --}}
        <section class="about-section" id="profil">
            @isset($bg['profile'])
                <div class="about-sil" aria-hidden="true" @style(['--about-sil-img: url(' . asset($bg['profile']['image']) . ')', '--about-sil-x: ' . ($bg['profile']['x'] ?? '90%')])></div>
            @endisset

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
                            @if ($address)
                                <li>
                                    <span class="about-facts__label">Alamat</span>
                                    <span class="about-facts__value">{{ $address }}</span>
                                </li>
                            @endif
                            <li>
                                <span class="about-facts__label">Instagram</span>
                                <span class="about-facts__value">
                                    <a href="https://instagram.com/{{ ltrim($instagram, '@') }}" target="_blank" rel="noopener">{{ $instagram }}</a>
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
                                        <span class="material-symbols-outlined">{{ $about['value_icons'][$loop->index] ?? 'verified' }}</span>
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
            @isset($bg['process'])
                <div class="about-sil" aria-hidden="true" @style(['--about-sil-img: url(' . asset($bg['process']['image']) . ')', '--about-sil-x: ' . ($bg['process']['x'] ?? '90%')])></div>
            @endisset

            <div class="about-container">
                <div class="about-section-head about-section-head--center">
                    <h2 class="about-title">Proses Pengerjaan Lukisan</h2>
                </div>

                @if (!empty($about['process']))
                    <ol class="about-steps">
                        @foreach ($about['process'] as $step)
                            <li class="about-step">
                                @if (!empty($step['image']))
                                    <div class="about-step__media">
                                        <img src="{{ asset($step['image']) }}" alt="Tahap {{ $loop->iteration }}: {{ $step['title'] }}" loading="lazy">
                                    </div>
                                @endif
                                <div class="about-step__body">
                                    <span class="about-step__no">{{ $loop->iteration }}</span>
                                    <h3>{{ $step['title'] }}</h3>
                                    @if (!empty($step['description']))
                                        <p>{{ $step['description'] }}</p>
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
    </main>

    @include('layouts.footer')

    {{-- Animasi muncul saat scroll --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const page = document.querySelector('.about-page');
        if (!page || !('IntersectionObserver' in window)) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const targets = page.querySelectorAll(
            '.about-hero .about-container > *, ' +
            '.about-split > *, ' +
            '.about-section-head, ' +
            '.about-value, ' +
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
        // baru mulai mengamati.
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                targets.forEach((el) => observer.observe(el));
            });
        });
    });
    </script>
</body>
</html>