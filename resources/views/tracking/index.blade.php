<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelacakan Status Pesanan | KAMASAN ART</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/tracking/tracking-product.css'])
</head>
<body class="km-track-body">
    @include('layouts.navbar')

    <main class="km-track-page">
        <div class="km-track-container">

            {{-- Header & Kolom Pencarian Kode --}}
            <header class="km-track-hero">
                <span class="km-track-eyebrow">• SISTEM VERIFIKASI AUTENTIK STUDIO KAMASAN</span>
                <h1 class="km-track-title">Pelacakan Status Pesanan</h1>
                <p class="km-track-subtitle">
                    Pantau perkembangan pengerjaan mahakarya dan verifikasi pembayaran Anda secara transparan menggunakan kode pelacakan unik.
                </p>

                <form action="{{ route('tracking.show') }}" method="GET" class="km-track-search-box">
                    <div class="km-track-search-bar">
                        <div class="km-track-input-wrap">
                            <span class="km-track-icon" aria-hidden="true">❖</span>
                            <input
                                type="text"
                                name="code"
                                value="{{ session('not_found_code', '') }}"
                                placeholder="Masukkan kode pelacakan (Contoh: KM-20261121-RS1001)"
                                aria-label="Kode Pelacakan Pesanan"
                                autocomplete="off"
                                required
                            >
                        </div>
                        <button type="submit" class="km-track-btn-gold">
                            LACAK SEKARANG <span aria-hidden="true">⌕</span>
                        </button>
                    </div>

                    <div class="km-track-footnotes">
                        <span>🔒 Privasi &amp; Data Pribadi (FR-UAS-24) Terproteksi</span>
                        <span>Kode unik diberikan saat pengajuan formulir terverifikasi</span>
                    </div>
                </form>
            </header>

            {{-- Pesan Netral Jika Kode Tidak Ditemukan (FR-UAS-25) --}}
            @if(session('not_found_code'))
                <div class="km-track-alert">
                    <strong>Kode Pelacakan Tidak Ditemukan</strong>
                    <p>
                        Kode <code>{{ session('not_found_code') }}</code> tidak tercatat pada arsip studio. Pastikan penulisan kode sesuai dengan bukti pengajuan formulir Anda.
                    </p>
                </div>
            @endif

    </main>

    @include('layouts.footer')

</body>
</html>