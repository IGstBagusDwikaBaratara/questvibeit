<?php

// Daftar Kategori Utama dan Subkategori untuk form tiket.
// Format:  'Kategori Utama' => ['Subkategori 1', 'Subkategori 2', ...]
//
// Mau menambah atau mengubah pilihan? Cukup edit file ini, lalu jalankan:
//   php artisan optimize:clear
// Hindari tanda koma (,) di dalam nama kategori atau subkategori.
return [

    'Hardware' => [
        'Computer / PC',
        'Laptop',
        'Printer',
        'Monitor',
        'Others',
    ],

    'Software' => [
        'Operational System',
        'Offices App',
        'Email',
        'Antivirus',
        'Debugging',
        'Others',
    ],

    'Network' => [
        'Internet',
        'Wi-Fi',
        'Wi-Fi Employee',
        'LAN Cable',
        'Router / Switch',
        'Access Point',
    ],

    'Hotel System' => [
        'PMS / Front Office',
        'POS Restaurant & Cashier',
        'Key Card Room',
        'TV & IPTV Room',
    ],

    'Security & Communication' => [
        'CCTV',
        'NVR / DVR',
        'Telephone',
        'HT',
        'Lobby / Restaurant Speakers',
    ],

    'Design' => [
        'Poster / Banner',
        'Social Media Content',
        'Web Design',
        'Édit Photo / Video',
    ],

    'Others' => [
        'Others',
    ],

];