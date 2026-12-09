<section class="relative w-full min-h-[88vh] flex items-center overflow-hidden bg-[#120f0c] km-home-sans">
    <img src="{{ asset('assets/images/hero/landing-pages.jpg') }}" alt="Lukisan Wayang Kamasan" class="absolute inset-0 w-full h-full object-cover object-right opacity-60">
    <div class="absolute inset-0 km-hero-overlay"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full relative z-10 pt-28 pb-20">
        <div class="max-w-2xl text-left">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-amber-500/30 bg-black/50 text-amber-300/90 text-[11px] tracking-[0.2em] uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5C767] shrink-0"></span>
                ATELIER SENI TRADISI KLUNGKUNG • CAGAR BUDAYA
            </span>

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

