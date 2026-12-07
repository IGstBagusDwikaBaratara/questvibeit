@extends('layouts.plain')

@section('title', 'Petunjuk Penggunaan')

{{-- ============================================================
     ISI PETUNJUK. Mau mengubah tulisan? Cukup ubah daftar di bawah ini.
     Tiap topik punya: id, tombol, judul, ringkas, bagian (judul + langkah), tips.
     'urut' => true  : langkah bernomor (1, 2, 3)
     'urut' => false : daftar berpoin
     'admin' => true : hanya terlihat oleh admin
     ============================================================ --}}
@php
    $topik = [
        [
            'id' => 'mulai',
            'tombol' => 'MULAI DI SINI',
            'judul' => 'Selamat datang',
            'ringkas' => "Aplikasi ini dipakai untuk mencatat pekerjaan dan kendala IT di hotel. Ada dua catatan utama, dan penting agar tidak tertukar.",
            'bagian' => [
                [
                    'judul' => 'Mana yang harus saya pakai?',
                    'urut' => false,
                    'langkah' => [
                        "Data Kendala: untuk MASALAH yang dilaporkan orang lain. Contoh: printer Front Office tidak bisa mencetak, WiFi lobi mati.",
                        "Data Aktivitas: untuk PEKERJAAN yang Anda lakukan. Contoh: mengganti kabel LAN, instal ulang komputer, perawatan rutin.",
                        "Satu kejadian bisa dicatat di keduanya: masalahnya di Data Kendala, pekerjaan memperbaikinya di Data Aktivitas.",
                    ],
                ],
                [
                    'judul' => 'Cara membuka menu',
                    'urut' => true,
                    'langkah' => [
                        "Tekan tombol ☰ (tiga garis) di pojok kiri atas. Menu samping akan terbuka.",
                        "Pilih halaman yang diinginkan, misalnya Dashboard, Data Aktivitas, Data Kendala, atau Report.",
                        "Tekan ⋮ (tiga titik) di pojok kanan atas untuk melihat profil, ganti password, mode gelap, dan menghubungi admin.",
                    ],
                ],
                [
                    'judul' => 'Contoh alur kerja sehari-hari',
                    'urut' => true,
                    'langkah' => [
                        "Ada yang melapor: catat di Data Kendala dengan tombol “+ Tambah Data”.",
                        "Saat memperbaiki: catat pekerjaannya di Data Aktivitas.",
                        "Setelah beres: di Data Kendala, ubah Status menjadi Selesai, isi tanggal selesai, dan tulis solusinya lewat ikon pensil.",
                    ],
                ],
            ],
            'tips' => [
                "Pilih topik di atas untuk melihat penjelasan lengkapnya.",
                "Jika ada kendala dengan aplikasi ini, tekan ⋮ lalu “Hubungi Admin”.",
            ],
        ],

        [
            'id' => 'dashboard',
            'tombol' => 'DASHBOARD',
            'judul' => 'Dashboard',
            'ringkas' => "Halaman pertama setelah login. Isinya ringkasan pekerjaan supaya Anda cepat tahu kondisi hari ini.",
            'bagian' => [
                [
                    'judul' => 'Apa saja yang ada di sini?',
                    'urut' => false,
                    'langkah' => [
                        "Empat kartu angka: Total Activities (semua aktivitas), Today's Activity (aktivitas hari ini), Done (sudah selesai), dan On Progress (masih dikerjakan).",
                        "Grafik Ticket Result: jumlah aktivitas tiap bulan di tahun ini. Arahkan kursor (atau sentuh) sebuah titik untuk melihat jumlahnya.",
                        "New Ticket: lima aktivitas terbaru. Tekan “See All” untuk membuka daftar lengkap.",
                    ],
                ],
            ],
            'tips' => [
                "Pakai tombol Data Aktivitas atau Data Kendala di bagian atas untuk berpindah tampilan. Angka, grafik, dan daftar terbaru mengikuti pilihan itu.",
            ],
        ],

        [
            'id' => 'aktivitas',
            'tombol' => 'DATA AKTIVITAS',
            'judul' => 'Data Aktivitas',
            'ringkas' => "Tempat mencatat pekerjaan yang dilakukan tim IT, misalnya mengganti kabel, instal ulang komputer, atau perawatan rutin.",
            'bagian' => [
                [
                    'judul' => 'Menambah aktivitas',
                    'urut' => true,
                    'langkah' => [
                        "Buka menu ☰, lalu pilih “Data Aktivitas”.",
                        "Tekan tombol oranye “+ Tambah Data” di kanan atas (atau tombol + di bawah tabel).",
                        "Isi Tanggal dan Area (boleh memilih dari saran yang muncul).",
                        "Pilih Kategori Utama dulu, baru Sub Kategori bisa dipilih.",
                        "Tulis Deskripsi pekerjaan. Gambar boleh dilampirkan, tapi tidak wajib.",
                        "Tekan SIMPAN. Aktivitas baru otomatis berstatus “Dalam Proses”, dan nama Anda tercatat sebagai Petugas.",
                    ],
                ],
                [
                    'judul' => 'Menandai aktivitas selesai',
                    'urut' => true,
                    'langkah' => [
                        "Di kolom Status, tekan pilihannya (tanda ▼).",
                        "Pilih “Selesai”. Isian Tanggal selesai akan muncul dan sudah terisi hari ini. Ubah kalau tanggalnya berbeda.",
                        "Tekan tombol hijau “Simpan”.",
                        "Untuk mengembalikan, pilih “Dalam Proses”. Pilihan ini langsung tersimpan.",
                    ],
                ],
                [
                    'judul' => 'Mengubah, menghapus, dan mencari',
                    'urut' => false,
                    'langkah' => [
                        "Ikon pensil (kuning): mengubah isi aktivitas.",
                        "Ikon tempat sampah (merah): menghapus. Akan muncul pertanyaan konfirmasi dulu.",
                        "Kotak Cari di bagian atas: ketik nama petugas, area, kategori, atau kata dari deskripsi.",
                    ],
                ],
            ],
            'tips' => [
                "Gambar harus berformat JPG, PNG, atau WEBP, dengan ukuran maksimal 2 MB.",
                "Data yang sudah dihapus tidak bisa dikembalikan.",
                "Isian yang kosong atau salah akan ditandai pesan merah. Perbaiki, lalu simpan lagi.",
            ],
        ],

        [
            'id' => 'kendala',
            'tombol' => 'DATA KENDALA',
            'judul' => 'Data Kendala',
            'ringkas' => "Tempat mencatat masalah IT yang dilaporkan orang lain, misalnya printer rusak atau jaringan mati, beserta cara mengatasinya.",
            'bagian' => [
                [
                    'judul' => 'Mencatat kendala baru',
                    'urut' => true,
                    'langkah' => [
                        "Buka menu ☰, lalu pilih “Data Kendala”.",
                        "Tekan tombol oranye “+ Tambah Data”.",
                        "Isi Tanggal, Nama Pelapor (orang yang melaporkan), dan Area.",
                        "Pilih Kategori Utama, lalu Sub Kategori.",
                        "Tulis Kendala dengan jelas. Gambar boleh dilampirkan, tapi tidak wajib.",
                        "Petugas sudah terisi nama Anda. Ganti jika yang menangani orang lain. Solusi boleh dikosongkan dulu.",
                        "Tekan SIMPAN. Kendala baru otomatis berstatus “Dalam Proses”.",
                    ],
                ],
                [
                    'judul' => 'Setelah kendala selesai ditangani',
                    'urut' => true,
                    'langkah' => [
                        "Di kolom Status, pilih “Selesai”, isi Tanggal selesai, lalu tekan “Simpan” (hijau).",
                        "Tekan ikon pensil, tulis Solusi (cara kendala diatasi), lalu tekan PERBARUI.",
                    ],
                ],
                [
                    'judul' => 'Menghapus dan mencari',
                    'urut' => false,
                    'langkah' => [
                        "Ikon tempat sampah (merah): menghapus kendala, dengan konfirmasi dulu.",
                        "Kotak Cari di bagian atas: ketik nama pelapor, area, kategori, kata dari kendala, atau solusi.",
                    ],
                ],
            ],
            'tips' => [
                "Kalau status diubah ke Selesai dan Petugas masih kosong, nama akun Anda otomatis tercatat sebagai petugas.",
                "Tulis kendala dengan jelas (apa, di mana, sejak kapan) supaya mudah dipahami tim.",
            ],
        ],

        [
            'id' => 'report',
            'tombol' => 'REPORT',
            'judul' => 'Report (Laporan)',
            'ringkas' => "Melihat ringkasan dan grafik pekerjaan dalam periode tertentu, lalu mengunduhnya.",
            'bagian' => [
                [
                    'judul' => 'Cara memakai',
                    'urut' => true,
                    'langkah' => [
                        "Buka menu ☰, lalu pilih “Report”.",
                        "Pilih “Data Aktivitas” atau “Data Kendala” di bagian atas, sesuai laporan yang dibutuhkan.",
                        "Atur periode tanggal (Dari dan Sampai), lalu tekan “Tampilkan”.",
                        "Lihat jumlah dan grafiknya. Arahkan kursor (atau sentuh) grafik untuk melihat angkanya.",
                        "Tekan .pdf atau .xlsx untuk mengunduh laporan.",
                    ],
                ],
            ],
            'tips' => [
                "PDF cocok untuk dicetak atau dikirim. Excel (.xlsx) cocok untuk diolah lagi di spreadsheet.",
            ],
        ],

        [
            'id' => 'akun',
            'tombol' => 'MANAGE ACCOUNT',
            'admin' => true,
            'judul' => 'Manage Account (khusus admin)',
            'ringkas' => "Halaman ini hanya terlihat oleh admin, untuk mengatur akun pengguna.",
            'bagian' => [
                [
                    'judul' => 'Yang bisa dilakukan',
                    'urut' => false,
                    'langkah' => [
                        "Melihat daftar semua akun.",
                        "Mengubah peran (Admin atau Staf) lewat pilihan di tabel.",
                        "Mengubah data akun lewat ikon pensil.",
                        "Menghapus akun Staf lewat ikon tempat sampah.",
                    ],
                ],
            ],
            'tips' => [
                "Berikan peran Admin hanya kepada orang yang memang perlu mengatur akun.",
            ],
        ],

        [
            'id' => 'password',
            'tombol' => 'GANTI PASSWORD',
            'judul' => 'Mengganti password',
            'ringkas' => "Sebaiknya ganti password secara berkala, dan jangan berikan kepada siapa pun.",
            'bagian' => [
                [
                    'judul' => 'Langkah-langkah',
                    'urut' => true,
                    'langkah' => [
                        "Tekan ⋮ (tiga titik) di pojok kanan atas, lalu pilih “Ganti Password”.",
                        "Isi username Anda dan password lama.",
                        "Isi password baru, lalu ketik sekali lagi di kolom konfirmasi.",
                        "Tekan tombol simpan. Pesan hijau akan muncul jika berhasil.",
                    ],
                ],
            ],
            'tips' => [
                "Gunakan password yang mudah diingat tapi sulit ditebak, misalnya gabungan huruf dan angka.",
            ],
        ],

        [
            'id' => 'menu',
            'tombol' => 'MENU AKUN ⋮',
            'judul' => 'Menu Akun (tiga titik)',
            'ringkas' => "Tombol ⋮ di pojok kanan atas, tepat di sebelah lonceng. Berisi pengaturan pribadi dan bantuan.",
            'bagian' => [
                [
                    'judul' => 'Isi menunya',
                    'urut' => false,
                    'langkah' => [
                        "Foto dan nama Anda: tekan untuk membuka halaman Profil (ganti foto dan data diri).",
                        "Ganti Password: membuka form ganti password.",
                        "Mode Gelap / Mode Terang: geser saklar untuk mengubah tampilan. Pilihan Anda diingat.",
                        "Hubungi Admin: membuka WhatsApp dengan pesan yang sudah terisi nama dan halaman Anda. Tinggal tambahkan penjelasan lalu kirim.",
                        "Tentang: informasi singkat tentang aplikasi.",
                    ],
                ],
            ],
            'tips' => [
                "Lonceng di sebelahnya menampilkan notifikasi. Titik merah berarti ada yang belum dibaca.",
            ],
        ],

        [
            'id' => 'logout',
            'tombol' => 'LOGOUT',
            'judul' => 'Keluar dari akun',
            'ringkas' => "Selalu logout setelah selesai, terutama jika komputer dipakai bergantian.",
            'bagian' => [
                [
                    'judul' => 'Langkah-langkah',
                    'urut' => true,
                    'langkah' => [
                        "Tekan tombol ☰ di pojok kiri atas untuk membuka menu samping.",
                        "Tekan “Logout” di bagian paling bawah menu.",
                        "Akan muncul pertanyaan konfirmasi. Pilih Yes untuk keluar, atau No jika tidak jadi.",
                    ],
                ],
            ],
            'tips' => [],
        ],
    ];
@endphp

@section('content')
<section class="sheet sheet--lebar">
    <h1 class="sheet__title">PETUNJUK PENGGUNAAN</h1>
    <p class="guide-intro">Pilih topik di bawah, lalu ikuti langkah-langkahnya.</p>

    {{-- Tombol topik --}}
    <div class="guide-grid">
        @foreach ($topik as $t)
            @continue(! empty($t['admin']) && ! auth()->user()->can('kelola-akun'))
            <button type="button" class="guide-btn"
                    aria-controls="isi-{{ $t['id'] }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                    data-target="isi-{{ $t['id'] }}">
                {{ $t['tombol'] }}
            </button>
        @endforeach
    </div>

    {{-- Penjelasan tiap topik. Hanya satu yang tampil; JavaScript menukarnya saat tombol ditekan. --}}
    <div class="guide-panels" aria-live="polite">
        @foreach ($topik as $t)
            @continue(! empty($t['admin']) && ! auth()->user()->can('kelola-akun'))
            <article class="guide-panel" id="isi-{{ $t['id'] }}" @unless ($loop->first) hidden @endunless>
                <h2 class="guide-panel__judul">{{ $t['judul'] }}</h2>
                <p class="guide-panel__ringkas">{{ $t['ringkas'] }}</p>

                @foreach ($t['bagian'] as $b)
                    <h3 class="guide-panel__sub">{{ $b['judul'] }}</h3>
                    @if ($b['urut'])
                        <ol class="guide-panel__langkah">
                            @foreach ($b['langkah'] as $l)
                                <li>{{ $l }}</li>
                            @endforeach
                        </ol>
                    @else
                        <ul class="guide-panel__langkah">
                            @foreach ($b['langkah'] as $l)
                                <li>{{ $l }}</li>
                            @endforeach
                        </ul>
                    @endif
                @endforeach

                @if (! empty($t['tips']))
                    <div class="guide-tips">
                        <strong>Perlu diingat</strong>
                        <ul>
                            @foreach ($t['tips'] as $tip)
                                <li>{{ $tip }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </article>
        @endforeach
    </div>
</section>
@endsection

{{-- @push mengirim script ini ke @stack('scripts') di layout --}}
@push('scripts')
<script>
    (function () {
        const tombol = document.querySelectorAll('.guide-btn');
        const panel  = document.querySelectorAll('.guide-panel');
        const kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        tombol.forEach((btn) => {
            btn.addEventListener('click', () => {
                // Tandai tombol yang aktif
                tombol.forEach((b) => b.setAttribute('aria-pressed', 'false'));
                btn.setAttribute('aria-pressed', 'true');

                // Tampilkan hanya penjelasan milik tombol ini
                panel.forEach((p) => { p.hidden = p.id !== btn.dataset.target; });
                const aktif = document.getElementById(btn.dataset.target);

                // Penjelasan muncul pelan, dan di HP layar digeser agar langsung terlihat
                if (!kurangGerak) {
                    aktif.animate(
                        [{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'translateY(0)' }],
                        { duration: 350, easing: 'ease-out' }
                    );
                }
                aktif.scrollIntoView({ behavior: kurangGerak ? 'auto' : 'smooth', block: 'nearest' });
            });
        });
    })();
</script>
@endpush