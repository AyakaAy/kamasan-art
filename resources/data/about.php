<?php

    return [

        'title' => 'Tentang Kami',

        'name' => 'MADE KAMASAN',

        // Nama untuk ditampilkan di judul/teks halaman (huruf biasa, bukan kapital)
        'display_name' => 'Made Kamasan',

        'description' => 'Berakar dari warisan seni lukis tradisional Kamasan yang diwariskan secara turun-temurun, Made Kamasan terus berkembang mengikuti perjalanan zaman. Berawal dari proses berkarya dengan teknik dan media tradisional, studio ini kemudian mengeksplorasi dunia seni digital sebagai bentuk pengembangan kreativitas. Seiring perkembangannya, Made Kamasan menghadirkan pendekatan hybrid yang memadukan unsur seni tradisional dengan teknologi digital. Perpaduan ini menjadi langkah untuk memperluas kemungkinan dalam berkarya, tanpa meninggalkan karakter, nilai budaya, dan identitas seni lukis Kamasan. Bagi kami, tradisi bukan sekadar warisan masa lalu, melainkan identitas yang terus hidup dan dapat berkembang melalui inovasi.',

        'owner' => [
            'name' => 'I Ketut Sukanta',
            'image' => 'assets/images/about/pemilik-studio.webp',
            'description' => 'I Ketut Sukanta adalah seorang seniman dan pengrajin yang memiliki keahlian dalam seni lukis tradisional Kamasan. Dengan pengalaman bertahun-tahun, beliau telah mengembangkan karya-karya yang memadukan teknik tradisional dengan pendekatan kontemporer. Sebagai pemilik studio, I Ketut Sukanta berkomitmen untuk melestarikan warisan budaya Bali melalui seni lukis Kamasan, sambil mendorong inovasi dan kreativitas dalam setiap karyanya.',
        ],

        // 'story' => 'Cerita atau sejarah studio',

        'painting' => 'Seni lukis Kamasan merupakan seni lukis tradisional Bali yang menampilkan tokoh dan kisah dari cerita seperti Ramayana, Mahabharata, dan Tantri. Karya-karya ini dikenal melalui penggambaran tokoh, ornamen, serta susunan adegan yang kaya akan detail. Made Kamasan terus menghadirkan karya dengan menjaga karakter seni lukis Kamasan sekaligus mengeksplorasi pengembangan melalui media digital.',

        'values' => [
            'Pelestarian seni dan budaya Kamasan',
            'Menjaga karakter dan identitas karya tradisional',
            'Mengembangkan kreativitas melalui pendekatan tradisional dan digital',
        ],

        // Ikon dekoratif untuk tiap nilai (urutannya mengikuti 'values')
        'value_icons' => ['spa', 'verified', 'auto_awesome'],

        'studio' => 'Made Kamasan merupakan studio seni lukis yang berlokasi di Desa Kamasan, Klungkung, Bali. Studio ini berkarya dalam seni lukis tradisional Kamasan dan terus mengembangkan cara memperkenalkan karyanya kepada masyarakat melalui platform digital.',

        // Tahapan pengerjaan lukisan, satu item per tahap (urutan = urutan tampil)
        'process' => [
            [
                'title' => 'Ngereka',
                'image' => 'assets/images/process/ngereka.webp',
                // BELUM DIKONFIRMASI studio: periksa arti kata sebelum dipublikasikan
                'description' => 'Dari akar kata reka yang berarti membentuk, menyusun kembali, atau menggambar—tahap awal merancang komposisi adegan, tokoh, dan alur cerita Kamasan pada media yang telah disiapkan.',
            ],
            [
                'title' => 'Nyawi',
                'image' => 'assets/images/process/nyawi.webp',
                // BELUM DIKONFIRMASI studio: periksa arti kata sebelum dipublikasikan
                'description' => 'Dari kata dasar cawi yang bermakna mengukir, memahat, atau menegaskan bentuk—mempertegas garis dan detail ornamen agar struktur tokoh serta motif tampak lebih berdimensi.',
            ],
            [
                'title' => 'Pewarnaan',
                'image' => 'assets/images/process/pewarnaan.webp',
                'description' => 'Pengisian dan penyempurnaan warna pada bidang tokoh, latar, serta ornamen sesuai karakter seni lukis Kamasan hingga karya tampil utuh dan berwibawa.',
            ],
        ],

        // Siluet produk di latar tiap bagian halaman About.
        // 'x' = posisi horizontal pusat siluet (kiri kecil, kanan besar). Hapus satu item untuk mematikan siluetnya.
        'backgrounds' => [
            'hero'    => ['image' => 'assets/images/products/bima-swarga.webp'],
            'story'   => ['image' => 'assets/images/products/mandara-giri.webp', 'x' => '90%'],
            'profile' => ['image' => 'assets/images/products/siwa-murti.webp',   'x' => '8%'],
            'process' => ['image' => 'assets/images/products/sutasoma.webp',     'x' => '90%'],
        ],

    ];