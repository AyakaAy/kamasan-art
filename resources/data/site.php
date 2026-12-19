<?php

return [
    'brand' => 'MADE KAMASAN',

    'tagline' => 'Preserving the Heritage of Kamasan Painting',

    'contact' => [
        'whatsapp' => config('services.studio.whatsapp', ''),
        'instagram' => '@madekamasan_',
    ],

    'location' =>[
        'address' => 'Jl. Pande Mas, Klungkung, Bali',
        'gmap' => 'Jl. Pande MAS, Kamasan, Kec. Klungkung, Kabupaten Klungkung, Bali 80716',
        'gmap_query' => 'FC24+2G5, Kamasan, Kec. Klungkung, Kabupaten Klungkung, Bali 80716',
        'images' => 'public/assets/images/about/map.webp',
    ],

    'navigation' => [
        ['label' => 'Beranda', 'url' => '/'],
        ['label' => 'Tentang Kami', 'url' => '/tentang'],
        ['label' => 'Katalog', 'url' => '/katalog'],
        ['label' => 'Galeri & Pameran', 'url' => '/galeri'],
        ['label' => 'Lacak Pesanan', 'url' => '/lacak-pesanan'],
        ['label' => 'Kontak Atelier', 'url' => '/kontak'],
    ],
];