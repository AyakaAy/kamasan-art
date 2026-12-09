<section class="km-home-sans py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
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
                    <img src="{{ asset('images/about-kamasan.jpg') }}" alt="Studio pelukis Wayang Kamasan di Desa Kamasan" class="h-full w-full object-cover opacity-70" onerror="this.style.display='none'">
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
