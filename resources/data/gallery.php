<?php

/*
| Data karya galeri (pajangan / pameran).
| Dibaca oleh ProductController::gallery()
*/

$material         = 'Kain kanvas';
$technique        = 'Lukis tangan tradisional Kamasan';
$exhibitionLabel  = 'Hanya Pajangan Galeri (Tidak Dijual)';
$exhibitionNote   = 'Karya ini merupakan koleksi pajangan galeri saja dan tidak diperjualbelikan maupun dibuka untuk pemesanan.';

$sutasomaDescription = 'Sutasoma menceritakan kisah seorang pangeran yang memiliki sifat bijaksana, penuh kasih sayang, dan menjunjung tinggi nilai kebenaran. Dalam perjalanannya, Sutasoma menghadapi berbagai rintangan dan memilih jalan kedamaian daripada kekerasan. Kisah ini mengajarkan pentingnya toleransi, pengorbanan, keteguhan hati, serta cinta kasih terhadap sesama makhluk hidup.';

return [
    'products' => [
        // 1. Siwa Sradha
        [
            'slug'             => 'siwa-sradha',
            'name'             => 'Siwa Sradha',
            'category'         => 'Galeri',
            'category_slug'    => 'galeri',
            'category_label'   => 'GALERI',
            'availability_slug' => 'sold',
            'order_type'       => 'hanya_pameran',
            'view_only'        => true,
            'stock'            => 0,
            'stok_label'       => 'Tidak dijual (pameran)',
            'size'             => '65 x 65 cm',
            'material'         => $material,
            'technique'        => $technique,
            'description'      => $sutasomaDescription, // TODO: ganti dengan deskripsi Siwa Sradha
            'exhibition_label' => $exhibitionLabel,
            'exhibition_note'  => $exhibitionNote,
            'image'            => 'assets/images/products/siwa-sradha.webp',
        ],

        // 2. Boma Embas
        [
            'slug'             => 'boma-embas',
            'name'             => 'Boma Embas',
            'category'         => 'Pajangan Dinding',
            'category_slug'    => 'galeri',
            'category_label'   => 'Galeri',
            'availability_slug' => 'sold',
            'order_type'       => 'hanya_pameran',
            'view_only'        => true,
            'stock'            => 0,
            'stok_label'       => 'Tidak dijual (pameran)',
            'size'             => '40 x 60 cm',
            'material'         => $material,
            'technique'        => $technique,
            'description'      => 'Boma Embas berkaitan dengan kisah Boma, sosok yang dikenal dalam cerita pewayangan Hindu Bali. Kisah Boma menggambarkan kekuatan, keberanian, dan perjalanan tokoh yang memiliki hubungan erat dengan dunia para dewa. Sosok Boma juga menjadi bagian dari cerita yang memperlihatkan pertarungan antara kekuatan besar dan nilai-nilai kebenaran.',
            'exhibition_label' => $exhibitionLabel,
            'exhibition_note'  => $exhibitionNote,
            'image'            => 'assets/images/products/boma-embas.webp',
        ],

        // 3. Sutasoma
        [
            'slug'             => 'sutasoma',
            'name'             => 'Sutasoma',
            'category'         => 'Galeri',
            'category_slug'    => 'galeri',
            'category_label'   => 'GALERI',
            'availability_slug' => 'po',
            'order_type'       => 'hanya_pameran',
            'view_only'        => false,
            'stock'            => 0,
            'stok_label'       => 'Tidak dijual (pameran)',
            'size'             => '65 x 35 cm',
            'material'         => $material,
            'technique'        => $technique,
            'description'      => $sutasomaDescription,
            'image'            => 'assets/images/products/sutasoma.webp',
        ],
    ],
];