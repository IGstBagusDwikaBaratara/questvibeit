<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $nama }}</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8px; color: #111; }

        .judul   { margin: 0; text-align: center; font-size: 13px; font-weight: normal; }
        .nama    { margin: 3px 0 4px; text-align: center; font-size: 15px; font-weight: bold; }
        .periode { margin: 0 0 14px; text-align: center; font-size: 9px; }

        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        thead { display: table-header-group; }   /* judul kolom diulang di tiap halaman */
        tr    { page-break-inside: avoid; }      /* satu baris tidak terpotong antar halaman */
        th, td { padding: 4px 4px; border: 1px solid #555; vertical-align: middle; word-wrap: break-word; }
        th { background: #eeeeee; font-weight: normal; text-align: center; }

        /* Tabel kendala punya 11 kolom: huruf dan jarak dikecilkan lagi */
        .rapat th, .rapat td { padding: 3px 3px; font-size: 7px; }

        .c      { text-align: center; }
        .kiri   { text-align: left; }
        .gambar img { width: 32px; }
        .kosong { padding: 24px; text-align: center; color: #666; }
        .cetak  { margin-top: 10px; text-align: right; font-size: 8px; color: #666; }
    </style>
</head>
<body>
    <h1 class="judul">LAPORAN</h1>
    <p class="nama">{{ mb_strtoupper($nama) }}</p>
    <p class="periode">Period {{ $dari->format('d/m/Y') }} - {{ $sampai->format('d/m/Y') }}</p>

    <table class="{{ $jenis === 'kendala' ? 'rapat' : '' }}">
        <thead>
            @if ($jenis === 'kendala')
                <tr>
                    <th style="width: 4%">No</th>
                    <th style="width: 7%">Date</th>
                    <th style="width: 9%">Name of Reporter</th>
                    <th style="width: 8%">Area</th>
                    <th style="width: 9%">Main Category</th>
                    <th style="width: 9%">Sub Category</th>
                    <th style="width: 17%">Constraint</th>
                    <th style="width: 7%">Image</th>
                    <th style="width: 9%">Status</th>
                    <th style="width: 8%">Officer</th>
                    <th style="width: 13%">Solution</th>
                </tr>
            @else
                <tr>
                    <th style="width: 4%">No</th>
                    <th style="width: 8%">Date</th>
                    <th style="width: 10%">Officer</th>
                    <th style="width: 10%">Area</th>
                    <th style="width: 12%">Main Category</th>
                    <th style="width: 13%">Sub Categori</th>
                    <th style="width: 22%">Deskription</th>
                    <th style="width: 9%">Image</th>
                    <th style="width: 12%">Status</th>
                </tr>
            @endif
        </thead>
        <tbody>
            @forelse ($data as $t)
                {{-- Gambar dibaca langsung dari folder storage, bukan lewat alamat web --}}
                @php $berkas = $t->gambar ? storage_path('app/public/' . $t->gambar) : null; @endphp
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">{{ $t->tanggal->format('d/m/Y') }}</td>

                    @if ($jenis === 'kendala')
                        <td class="c">{{ $t->nama_pelapor }}</td>
                        <td class="c">{{ $t->area ?: '-' }}</td>
                        <td class="c">{{ $t->kategori_utama }}</td>
                        <td class="c">{{ $t->subkategori }}</td>
                        {{-- nl2br(e(...)) = baris baru tetap tampil, teksnya tetap aman --}}
                        <td class="kiri">{!! nl2br(e($t->kendala)) !!}</td>
                    @else
                        <td class="c">{{ $t->user->username ?? '-' }}</td>
                        <td class="c">{{ $t->area ?: '-' }}</td>
                        <td class="c">{{ $t->kategori_utama }}</td>
                        <td class="c">{{ $t->subkategori }}</td>
                        <td class="kiri">{!! nl2br(e($t->deskripsi)) !!}</td>
                    @endif

                    <td class="c gambar">
                        @if ($berkas && is_file($berkas))
                            <img src="{{ $berkas }}" alt="">
                        @else
                            -
                        @endif
                    </td>

                    {{-- Status, dengan tanggal selesai di bawahnya kalau sudah selesai --}}
                    <td class="c">
                        {{ $t->status_label }}
                        @if ($t->status === 'selesai' && $t->tanggal_selesai)
                            <br>{{ $t->tanggal_selesai->format('d/m/Y') }}
                        @endif
                    </td>

                    @if ($jenis === 'kendala')
                        <td class="c">{{ $t->petugas->username ?? '-' }}</td>
                        <td class="kiri">{!! $t->solusi ? nl2br(e($t->solusi)) : '-' !!}</td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $jenis === 'kendala' ? 11 : 9 }}" class="kosong">There is no data for this period.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="cetak">Printed by {{ auth()->user()->name }} to {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>