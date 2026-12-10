@extends('layouts.app')
@vite(['resources/css/home/home.css'])
@section('title', 'KAMASAN ART — Pusat Seni Wayang Klasik & Warisan Budaya')

@section('content')
    <div class="km-home-page">
    <section class="relative w-full min-h-[88vh] flex items-center overflow-hidden bg-[#120f0c] km-home-sans">
        <img src="{{ asset('assets/images/hero/landing-pages.webp') }}" alt="Lukisan Wayang Kamasan" class="absolute inset-0 w-full h-full object-cover object-right opacity-60">
        <div class="absolute inset-0 km-hero-overlay"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full relative z-10 pt-20 pb-16">
            <div class="max-w-2xl text-left km-hero-content">

                <h1 class="km-home-serif text-4xl sm:text-5xl lg:text-6xl font-semibold leading-[1.12] text-stone-100 mt-6">
                    Keagungan Warisan Seni<br>
                    Lukis <span class="italic font-normal text-[#F5C767]">Wayang Kamasan</span>
                </h1>

                <p class="text-stone-300/90 text-base sm:text-lg leading-relaxed max-w-xl mt-5">
                    Mahakarya adiluhung tradisi abad pertengahan Bali dari Desa Kamasan, Klungkung. Diciptakan dengan pewarna alami, ketelitian kuas bambu, dan filosofi sakral.
                </p>

                <div class="flex flex-wrap items-center gap-4 mt-8">
                    <a href="{{ route('products.index') }}" class="bg-[#F7C96B] hover:bg-[#f9d486] text-[#181410] font-semibold text-xs tracking-[0.15em] uppercase px-7 py-4 rounded-md inline-flex items-center gap-2 transition">
                        JELAJAHI KATALOG <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('about') }}" class="bg-white/5 hover:bg-white/10 border border-white/15 text-stone-200 font-semibold text-xs tracking-[0.15em] uppercase px-7 py-4 rounded-md inline-flex items-center gap-2.5 transition">
                        KISAH WARISAN KAMI
                        <svg class="w-4 h-4 text-[#F5C767]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C10.5 5.2 8.6 4.5 6.5 4.5c-.8 0-1.6.1-2.5.3v13.7c.9-.2 1.7-.3 2.5-.3 2.1 0 4 .7 5.5 2 1.5-1.3 3.4-2 5.5-2 .8 0 1.6.1 2.5.3V4.8c-.9-.2-1.7-.3-2.5-.3-2.1 0-4 .7-5.5 2Zm0 0v13.7"/></svg>
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-6 sm:gap-8 mt-10 pt-2 text-[11px] tracking-[0.15em] uppercase text-stone-400">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#F5C767]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3.75 6.75a4.5 4.5 0 1 1 4.27-5.63M12 3.75a8.25 8.25 0 1 0 8.25 8.25"/></svg>
                        100% PEWARNA ALAMI
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#F5C767]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 3.5 5 5L9 20l-5.5 1L4.5 15.5l11-12Zm0 0-11 12m11-12 3-3m-3 3L8.5 7"/></svg>
                        KUAS BULU &amp; BAMBU
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#F5C767]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12Zm0 0 1.6 3.4a1 1 0 0 0 1.4.5l1.1-.6-1-3m-3.1-.3-1 3.3a1 1 0 0 1-1.4.5l-1.1-.6 1-3m2.5-2.2v2.5"/></svg>
                        SERTIFIKAT BERNOMOR
                    </span>
                </div>
            </div>
        </div>
    </section>

    <div class="km-home-batik-bg">
        <section class="km-home-sans py-10 lg:py-14">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center km-about-grid">
                    <div>
                        <span class="inline-flex items-center gap-2 text-[#F5C767] text-[11px] font-semibold tracking-[0.2em] uppercase">
                            <span class="w-8 h-px bg-[#F5C767]/60"></span> Warisan Turun-Temurun
                        </span>
                        <h2 class="km-home-serif text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold leading-[1.2] text-stone-100 mt-5">
                            Menjaga Kemurnian Seni Lukis Klasik di Jantung Desa Kamasan
                        </h2>
                        <p class="text-stone-400 text-base leading-relaxed mt-5">
                            Sejak masa Kerajaan Gelgel, Desa Kamasan di Klungkung menjadi sentra para pelukis wayang Bali. Di atelier kami, epos Ramayana dan Mahabharata dilukis dengan pakem tradisional yang diwariskan dari generasi ke generasi.
                        </p>

                        <ul class="mt-8 space-y-5">
                            <li class="flex gap-4">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-amber-500/25 bg-[#1a1511] text-[#F5C767]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.6-9.3-9A5.4 5.4 0 0 1 12 6a5.4 5.4 0 0 1 9.3 6C19 16.4 12 21 12 21Z"/></svg>
                                </span>
                                <span>
                                    <strong class="block text-sm font-semibold text-stone-200">Pakem Gelgel yang Sakral</strong>
                                    <span class="mt-1 block text-sm leading-relaxed text-stone-400">Ikonografi wayang mengikuti pakem klasik Bali tanpa penyimpangan bentuk dan karakter.</span>
                                </span>
                            </li>
                            <li class="flex gap-4">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-amber-500/25 bg-[#1a1511] text-[#F5C767]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c3.5 4.2 6 7.3 6 10.2A6 6 0 0 1 6 13.2C6 10.3 8.5 7.2 12 3Z"/></svg>
                                </span>
                                <span>
                                    <strong class="block text-sm font-semibold text-stone-200">Pewarna Alami Buatan Tangan</strong>
                                    <span class="mt-1 block text-sm leading-relaxed text-stone-400">Pigmen dari batu, tanah, dan tumbuhan Bali yang diramu dan ditumbuk secara tradisional.</span>
                                </span>
                            </li>
                            <li class="flex gap-4">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-amber-500/25 bg-[#1a1511] text-[#F5C767]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12Zm0 0 1.6 3.4a1 1 0 0 0 1.4.5l1.1-.6-1-3m-3.1-.3-1 3.3a1 1 0 0 1-1.4.5l-1.1-.6 1-3"/></svg>
                                </span>
                                <span>
                                    <strong class="block text-sm font-semibold text-stone-200">Sertifikat Keaslian Bernomor</strong>
                                    <span class="mt-1 block text-sm leading-relaxed text-stone-400">Setiap karya disertai nomor sertifikat langsung dari sentra Kamasan, Klungkung.</span>
                                </span>
                            </li>
                        </ul>

                        <a href="{{ route('about') }}" class="mt-9 inline-flex items-center gap-2 bg-[#F7C96B] hover:bg-[#f9d486] text-[#181410] font-semibold text-xs tracking-[0.15em] uppercase px-7 py-4 rounded-md transition">
                            BACA KISAH KAMI <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="relative overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511] shadow-2xl">
                        <div class="km-home-batik-bg aspect-[4/3] w-full">
                            <img src="{{  asset('assets/images/products/siwa-murti.webp') }}" alt="Studio pelukis Wayang Kamasan di Desa Kamasan" class="h-full w-full object-cover opacity-70" onerror="this.style.display='none'">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#120f0c]/90 via-transparent to-transparent"></div>
                        <div class="absolute inset-x-5 bottom-5 flex items-center gap-3 rounded-md border border-amber-500/20 bg-[#120f0c]/85 px-5 py-4 backdrop-blur">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-[#F5C767]"></span>
                            <p class="text-xs leading-relaxed text-stone-300">
                                <span class="font-semibold uppercase tracking-[0.15em] text-[#F5C767]">Atelier Klungkung, Bali</span><br>
                                Setiap mahakarya lahir dari ketelitian kuas bambu dan filosofi sakral.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="km-home-sans pt-5 pb-10 lg:pt-6 lg:pb-12">
            <div class="max-w-7xl mx-auto px-6 lg:px-12">
                <div class="mx-auto max-w-2xl text-center km-heritage-head">
                    <span class="inline-flex items-center gap-2 text-[#F5C767] text-[11px] font-semibold tracking-[0.2em] uppercase">
                        <span class="w-8 h-px bg-[#F5C767]/60"></span> Warisan &amp; Teknik <span class="w-8 h-px bg-[#F5C767]/60"></span>
                    </span>
                    <h2 class="km-home-serif text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold leading-[1.2] text-stone-100 mt-4">
                        Empat Pilar <span class="italic font-normal text-[#F5C767]">Seni Kamasan</span>
                    </h2>
                    <p class="text-stone-400 leading-relaxed mt-3">
                        Dari pakem kuno hingga proses melukis yang sakral, setiap karya dijaga keasliannya melalui empat pilar tradisi Klungkung.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="km-heritage-card rounded-lg border border-amber-500/20 bg-[#1a1511] p-6 transition hover:border-amber-500/40">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full border border-amber-500/25 bg-[#120f0c] text-[#F5C767]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0-16C9.8 5.6 7.5 6.2 4.5 6.2v13.3c3 0 5.3-.6 7.5-2.2m0-13.3c2.2 1.6 4.5 2.2 7.5 2.2v13.3c-3 0-5.3-.6-7.5-2.2"/></svg>
                        </span>
                        <h3 class="km-home-serif mt-4 text-2xl font-semibold text-stone-100">Pakem Wayang Klasik</h3>
                        <p class="mt-3 text-sm leading-relaxed text-stone-400">Bentuk, garis, dan karakter tokoh mengikuti pakem Gelgel yang sakral dan tidak berubah sejak berabad-abad.</p>
                    </article>

                    <article class="km-heritage-card rounded-lg border border-amber-500/20 bg-[#1a1511] p-6 transition hover:border-amber-500/40">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full border border-amber-500/25 bg-[#120f0c] text-[#F5C767]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c3.5 4.2 6 7.3 6 10.2A6 6 0 0 1 6 13.2C6 10.3 8.5 7.2 12 3Z"/><path stroke-linecap="round" d="M9.5 13.5a2.5 2.5 0 0 0 2.5 2.5"/></svg>
                        </span>
                        <h3 class="km-home-serif mt-4 text-2xl font-semibold text-stone-100">Pigmen Mineral &amp; Alam</h3>
                        <p class="mt-3 text-sm leading-relaxed text-stone-400">Warna diramu dari batu, tanah, dan tumbuhan Bali — ditumbuk, dicampur, dan memberi kilau abadi pada kain.</p>
                    </article>

                    <article class="km-heritage-card rounded-lg border border-amber-500/20 bg-[#1a1511] p-6 transition hover:border-amber-500/40">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full border border-amber-500/25 bg-[#120f0c] text-[#F5C767]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4zM4 9h16M4 15h16M9 4v16M15 4v16"/></svg>
                        </span>
                        <h3 class="km-home-serif mt-4 text-2xl font-semibold text-stone-100">Kain Blacu Tradisional</h3>
                        <p class="mt-3 text-sm leading-relaxed text-stone-400">Media kain blacu pilihan disiapkan dengan kanji beras, memberi permukaan halus untuk goresan kuas bambu.</p>
                    </article>

                    <article class="km-heritage-card rounded-lg border border-amber-500/20 bg-[#1a1511] p-6 transition hover:border-amber-500/40">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full border border-amber-500/25 bg-[#120f0c] text-[#F5C767]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15.5 3.5 5 5L9 20l-5.5 1L4.5 15.5l11-12Zm0 0-11 12m11-12 3-3m-3 3L8.5 7"/></svg>
                        </span>
                        <h3 class="km-home-serif mt-4 text-2xl font-semibold text-stone-100">Proses Ngawi &amp; Nyawi</h3>
                        <p class="mt-3 text-sm leading-relaxed text-stone-400">Tahap menggambar pola (ngawi) dilanjutkan mewarnai (nyawi) dengan ketelitian kuas bulu dan bambu buatan tangan.</p>
                    </article>
                </div>
            </div>
        </section>
    </div>
    </div>
@endsection

@push('scripts')
    {{-- Animasi muncul saat scroll --}}
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const page = document.querySelector('.km-home-page');
        if (!page || !('IntersectionObserver' in window)) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const targets = page.querySelectorAll(
            '.km-hero-content > *, ' +
            '.km-about-grid > *, ' +
            '.km-heritage-head, ' +
            '.km-heritage-card'
        );

        targets.forEach((el) => {
            el.classList.add('km-reveal');

            const index = Array.from(el.parentElement.children).indexOf(el);
            el.style.setProperty('--km-delay', Math.min(index, 4) * 120 + 'ms');
        });

        page.classList.add('km-anim');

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
@endpush