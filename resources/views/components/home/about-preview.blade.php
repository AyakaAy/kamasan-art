<section class="about-section py-20 bg-[#171513] text-[#d5ccbf] relative border-t border-[rgba(221,185,111,0.22)]">
    <div class="about-container max-w-[1180px] mx-auto px-5">
        <div class="about-split grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Left: Text content --}}
            <div>
                <span class="about-eyebrow text-[#ddb96f] text-xs font-bold tracking-[0.16em] uppercase block mb-3">
                    WARISAN TURUN-TEMURUN
                </span>
                <h2 class="about-title font-serif text-3xl lg:text-4xl font-bold text-[#e9e1dd] mb-6 leading-tight">
                    Menjaga Kemurnian Seni Lukis Klasik di Jantung Desa Kamasan
                </h2>
                <p class="about-text text-[#d5ccbf] mb-4 text-base leading-relaxed">
                    Desa Kamasan di Klungkung, Bali, dikenal sebagai pusat penciptaan seni rupa klasik wayang Bali sejak masa Kerajaan Gelgel. Di atelier kami, setiap goresan menceritakan epos luhur Ramayana dan Mahabharata dengan pakem tradisional yang tidak lekang oleh waktu.
                </p>
                <p class="about-text text-[#a69a84] mb-8 text-sm leading-relaxed">
                    Kami mempertahankan proses otentik: mulai dari pembuatan kanvas kain tradisional berkanji beras, peracikan pigmen warna alami dari batu dan tanah, hingga penggunaan kuas bulu bambu buatan tangan sendiri.
                </p>

                <div class="flex flex-wrap items-center gap-6 pt-2">
                    <a href="{{ route('about') }}" class="about-btn km-btn-gold inline-flex items-center gap-2 bg-[#ddb96f] hover:bg-[#ebd091] text-[#171513] font-bold text-sm px-6 py-3.5 rounded-xl transition-all duration-200">
                        Baca Kisah Warisan Kami &rarr;
                    </a>
                    <div class="flex items-center gap-3 text-sm text-[#a69a84]">
                        <span class="text-xl font-serif text-[#ddb96f]">3+</span> Generasi Seniman Maestro
                    </div>
                </div>
            </div>

            {{-- Right: Visual / Image Grid Preview --}}
            <div class="about-media relative rounded-2xl overflow-hidden border border-[rgba(221,185,111,0.22)] bg-[#28241f] min-h-[400px] shadow-2xl flex items-center justify-center">
                <div class="absolute inset-0 bg-radial from-[rgba(221,185,111,0.15)] to-transparent pointer-events-none"></div>
                <img src="https://images.unsplash.com/photo-1582561285078-4359871e7d0f?auto=format&fit=crop&w=1000&q=80" alt="Proses Lukis Kamasan" class="w-full h-full object-cover absolute inset-0 opacity-80 hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-[#171513] via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6 z-10 p-5 bg-[#171513]/90 backdrop-blur-md rounded-xl border border-[rgba(221,185,111,0.2)]">
                    <div class="flex items-center gap-3 mb-1">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#ddb96f] animate-pulse"></span>
                        <span class="text-xs font-bold text-[#ddb96f] uppercase tracking-wider">Atelier Klungkung Bali</span>
                    </div>
                    <p class="text-xs text-[#a69a84]">Setiap mahakarya disertai sertifikasi keaslian bernomor langsung dari sentra Kamasan.</p>
                </div>
            </div>
        </div>
    </div>
</section>
