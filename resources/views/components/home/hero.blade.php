<section class="about-hero km-hero relative overflow-hidden py-16 lg:py-24 bg-[#14110f] text-[#f5f2ed]">
    <div class="about-container max-w-[1180px] mx-auto px-5 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <div class="about-badge km-badge inline-flex items-center gap-2 bg-[#26211d] border border-[rgba(229,184,105,0.18)] text-[#e5b869] text-[0.72rem] font-bold tracking-[0.14em] uppercase px-4 py-1.5 rounded-full mb-5">
                ATELIER SENI TRADISI KLUNGKUNG • CAGAR BUDAYA
            </div>

            <h1 class="font-serif text-[clamp(2.5rem,6vw,4.5rem)] font-bold leading-[1.12] mb-6 text-[#f5f2ed]">
                Keagungan Warisan Seni <br>
                <span class="text-[#e5b869] italic">Lukis Wayang Kamasan</span>
            </h1>

            <p class="text-[#a89f96] text-base lg:text-lg mb-8 max-w-2xl mx-auto leading-relaxed">
                Mahakarya adiluhung tradisi abad pertengahan Bali dari Desa Kamasan, Klungkung. Diciptakan dengan pewarna alami, ketelitian kuas bambu, dan filosofi sakral.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4 mb-12">
                <a href="{{ route('gallery') }}" class="km-btn-gold inline-flex items-center gap-2 bg-[#e5b869] hover:bg-[#f0c982] text-[#14110f] font-bold text-sm px-6 py-3.5 rounded-xl transition-all duration-200">
                    JELAJAHI KATALOG 
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('about') }}" class="km-btn-outline inline-flex items-center gap-2 bg-[#1d1916] hover:bg-[#26211d] text-[#f5f2ed] border border-[rgba(229,184,105,0.18)] font-semibold text-sm px-6 py-3.5 rounded-xl transition-all duration-200">
                    KISAH WARISAN KAMI 📜
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-6 lg:gap-10 pt-4 border-t border-[rgba(229,184,105,0.18)] text-[0.8rem] text-[#a89f96]">
                <div class="flex items-center gap-2">
                    <span class="text-[#e5b869]">✓</span> 100% PEWARNA ALAMI
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[#e5b869]">🖌️</span> KUAS BULU & BAMBU
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[#e5b869]">🛡️</span> SERTIFIKAT BERNOMOR
                </div>
            </div>
        </div>

        {{-- Framed Showcase Visual --}}
        <div class="mt-14 max-w-4xl mx-auto">
            <div class="about-media relative rounded-2xl overflow-hidden border border-[rgba(229,184,105,0.22)] bg-[#1d1916] shadow-2xl">
                <div class="absolute inset-0 bg-gradient-to-t from-[#14110f] via-transparent to-transparent z-10 opacity-60"></div>
                <img src="https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=1200&q=80" alt="Lukisan Wayang Kamasan" class="w-full h-[380px] lg:h-[480px] object-cover hover:scale-105 transition-transform duration-700">
                <div class="absolute bottom-6 left-6 right-6 z-20 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-[#14110f]/90 backdrop-blur-md p-4 rounded-xl border border-[rgba(229,184,105,0.2)]">
                    <div>
                        <span class="text-xs font-bold text-[#e5b869] tracking-widest uppercase">Koleksi Utama Atelier</span>
                        <h4 class="font-serif text-lg text-[#f5f2ed] font-semibold">Mahabharata Epik — Seri Kamasan Klasik</h4>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-xs font-bold text-[#e5b869] hover:underline flex items-center gap-1">
                        Lihat Detail Galeri &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
