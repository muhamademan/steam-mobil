<?php

/*
|--------------------------------------------------------------------------
| Ulasan Google Maps Soraya Steam
|--------------------------------------------------------------------------
|
| Salin ulasan asli dari Google Maps ke daftar "items" di bawah.
| Selama "items" masih kosong, halaman menampilkan testimoni contoh
| (tanpa logo Google). Setelah mengubah file ini, jalankan:
|   php artisan config:clear
|
*/

return [

    // Link halaman Google Maps Soraya Steam (tombol "Lihat semua ulasan")
    'google_maps_url' => 'https://share.google/tMpGw45npjJptWad6',

    // Angka rating & jumlah ulasan seperti yang tertera di Google Maps
    'rating' => 5.0,
    'total' => 26,

    'items' => [
        [
            'name' => 'Ismail Shaleh',
            'rating' => 5,
            'text' => 'Singgah tuk cuci mobil, lumayan rame tapi tempat nyaman',
            'date' => 'Juni 2026',
        ],
        [
            'name' => 'PyQ',
            'rating' => 5,
            'text' => 'bersih hasilnya, tempatnya luas. satu tempat dgn steam ini ada warung, bisa sekalian minum atau ngemil nyambi nunggu mamangnya nyuci',
            'date' => '11 Mar 2025',
        ],
        [
            'name' => 'Depoy Dasril',
            'rating' => 5,
            'text' => 'Tempatnya enak bisa nunggu sekalian ngopi jd tidak bosan, hasilnya juga bersih sampai dalem-dalemnya... - kamsahamidah -',
            'date' => '12 Feb 2025',
        ],
    ],

];