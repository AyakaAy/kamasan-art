<section class="km-home-sans py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-2 text-[#F5C767] text-[11px] font-semibold tracking-[0.2em] uppercase">
                    <span class="w-8 h-px bg-[#F5C767]/60"></span> Galeri Atelier
                </span>
                <h2 class="km-home-serif text-3xl sm:text-4xl lg:text-[2.75rem] font-semibold leading-[1.2] text-stone-100 mt-5">
                    Jejak Goresan di <span class="italic font-normal text-[#F5C767]">Studio Kami</span>
                </h2>
            </div>
            <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 border border-amber-500/30 bg-white/5 px-6 py-3.5 text-xs font-semibold uppercase tracking-[0.15em] text-stone-200 transition hover:bg-white/10">
                Jelajahi Galeri <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
            @forelse ($galleryItems ?? [] as $index => $item)
                <figure class="group relative overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511] {{ $index === 0 ? 'col-span-2 row-span-2' : '' }}">
                    <div class="km-home-batik-bg {{ $index === 0 ? 'aspect-[4/3] lg:aspect-auto lg:h-full lg:min-h-[420px]' : 'aspect-square' }}">
                        @if (!empty($item->image ?? $item['image'] ?? null))
                            <img src="{{ asset('images/' . ($item->image ?? $item['image'])) }}" alt="{{ $item->title ?? $item['title'] ?? 'Galeri Kamasan' }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" onerror="this.style.display='none'">
                        @endif
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#120f0c]/95 to-transparent px-5 pb-4 pt-12">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F5C767]">{{ $item->category ?? $item['category'] ?? 'Kamasan Klasik' }}</span>
                        <span class="km-home-serif mt-1 block text-lg font-semibold leading-snug text-stone-100">{{ $item->title ?? $item['title'] ?? 'Karya Kamasan' }}</span>
                    </figcaption>
                </figure>
            @empty
                <figure class="group relative col-span-2 row-span-2 overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511]">
                    <div class="km-home-batik-bg flex aspect-[4/3] items-center justify-center lg:aspect-auto lg:h-full lg:min-h-[420px]">
                        <span class="km-home-serif px-8 text-center text-4xl italic text-[#F5C767]/25 sm:text-5xl" aria-hidden="true">Epik Kamasan</span>
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#120f0c]/95 to-transparent px-6 pb-5 pt-14">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F5C767]">Mahabharata</span>
                        <span class="km-home-serif mt-1 block text-2xl font-semibold text-stone-100">Kisah Agung di Kain Blacu</span>
                    </figcaption>
                </figure>

                <figure class="group relative overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511]">
                    <div class="km-home-batik-bg flex aspect-square items-center justify-center">
                        <span class="km-home-serif px-6 text-center text-2xl italic text-[#F5C767]/25" aria-hidden="true">Rama &amp; Sinta</span>
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#120f0c]/95 to-transparent px-5 pb-4 pt-12">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F5C767]">Ramayana</span>
                        <span class="km-home-serif mt-1 block text-lg font-semibold text-stone-100">Romansa Suci</span>
                    </figcaption>
                </figure>

                <figure class="group relative overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511]">
                    <div class="km-home-batik-bg flex aspect-square items-center justify-center">
                        <span class="km-home-serif px-6 text-center text-2xl italic text-[#F5C767]/25" aria-hidden="true">Kuas Bambu</span>
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#120f0c]/95 to-transparent px-5 pb-4 pt-12">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F5C767]">Di Balik Studio</span>
                        <span class="km-home-serif mt-1 block text-lg font-semibold text-stone-100">Proses Ngawi &amp; Nyawi</span>
                    </figcaption>
                </figure>

                <figure class="group relative overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511]">
                    <div class="km-home-batik-bg flex aspect-square items-center justify-center">
                        <span class="km-home-serif px-6 text-center text-2xl italic text-[#F5C767]/25" aria-hidden="true">Rangda</span>
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#120f0c]/95 to-transparent px-5 pb-4 pt-12">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F5C767]">Calon Arang</span>
                        <span class="km-home-serif mt-1 block text-lg font-semibold text-stone-100">Simbol Keseimbangan</span>
                    </figcaption>
                </figure>

                <figure class="group relative overflow-hidden rounded-lg border border-amber-500/20 bg-[#1a1511]">
                    <div class="km-home-batik-bg flex aspect-square items-center justify-center">
                        <span class="km-home-serif px-6 text-center text-2xl italic text-[#F5C767]/25" aria-hidden="true">Desa Kamasan</span>
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#120f0c]/95 to-transparent px-5 pb-4 pt-12">
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F5C767]">Klungkung, Bali</span>
                        <span class="km-home-serif mt-1 block text-lg font-semibold text-stone-100">Sentra Para Maestro</span>
                    </figcaption>
                </figure>
            @endforelse
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 bg-[#F7C96B] hover:bg-[#f9d486] text-[#181410] font-semibold text-xs tracking-[0.15em] uppercase px-7 py-4 rounded-md transition">
                LIHAT GALERI LENGKAP <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>
