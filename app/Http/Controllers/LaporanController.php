<?php

namespace App\Http\Controllers;

use App\Models\Kendala;
use App\Models\Aktivitas;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class LaporanController extends Controller
{
    // Nama yang ditampilkan untuk tiap jenis laporan
    private const JENIS = [
        'aktivitas' => 'Aktivitas',
        'kendala'   => 'Kendala',
    ];

    // ------------------------------------------------------------
    // Halaman yang dipanggil dari routes/web.php
    // ------------------------------------------------------------

    public function aktivitas(Request $request)
    {
        return $this->tampil($request, 'aktivitas');
    }

    public function kendala(Request $request)
    {
        return $this->tampil($request, 'kendala');
    }

    public function pdfAktivitas(Request $request)
    {
        return $this->unduhPdf($request, 'aktivitas');
    }

    public function pdfKendala(Request $request)
    {
        return $this->unduhPdf($request, 'kendala');
    }

    public function excelAktivitas(Request $request)
    {
        return $this->unduhExcel($request, 'aktivitas');
    }

    public function excelKendala(Request $request)
    {
        return $this->unduhExcel($request, 'kendala');
    }

    // ------------------------------------------------------------
    // Isi halaman laporan
    // ------------------------------------------------------------

    // $aktif = laporan yang terlihat saat halaman dibuka
    private function tampil(Request $request, string $aktif)
    {
        $q = $this->kataKunci($request);
        [$dari, $sampai] = $this->periode($request);
        $tahun = now()->year;

        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Parameter yang dibawa ke saklar dan tombol unduh (q hanya ikut kalau ada isinya)
        $query = array_filter([
            'dari'   => $dari->format('Y-m-d'),
            'sampai' => $sampai->format('Y-m-d'),
            'q'      => $q,
        ], fn ($nilai) => $nilai !== '');

        // Dua laporan sekaligus dihitung, supaya saklar bisa berpindah tanpa memuat ulang halaman
        $panel = [];
        foreach (self::JENIS as $jenis => $nama) {
            $panel[$jenis] = $this->ringkasan($jenis, $nama, $q, $dari, $sampai, $tahun);
        }

        return view('laporan.tampil', compact(
            'aktif', 'panel', 'q', 'dari', 'sampai', 'tahun', 'namaBulan', 'query'
        ));
    }

    // Isi satu laporan: kartu angka, diagram batang, dan diagram lingkaran
    private function ringkasan(string $jenis, string $nama, string $q, Carbon $dari, Carbon $sampai, int $tahun): array
    {
        // Semua data pada periode terpilih (untuk kartu angka dan diagram lingkaran)
        $data = $this->dataPeriode($jenis, $dari, $sampai, $q)->get();

        $stat = [
            'total'   => $data->count(),
            'selesai' => $data->where('status', 'selesai')->count(),
            'proses'  => $data->where('status', 'proses')->count(),
        ];

        // ----- Diagram batang: Januari-Desember TAHUN BERJALAN -----
        // Tidak terpengaruh Periode. Otomatis mulai dari nol setiap tahun baru.
        $perBulan = $this->dasar($jenis, $q)
            ->whereYear('tanggal', $tahun)
            ->selectRaw('MONTH(tanggal) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan'); // hasil: [nomor bulan => jumlah]

        $bulan = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulan[$i] = (int) ($perBulan[$i] ?? 0);
        }

        // ----- Diagram lingkaran: per Kategori Utama pada periode terpilih -----
        [$gradient, $legenda] = $this->diagramLingkaran($data, $jenis);

        return [
            'jenis'    => $jenis,
            'nama'     => $nama,
            'satuan'   => strtolower($nama),
            'warna'    => $jenis === 'kendala' ? '#f97316' : '#14b8a6',
            'stat'     => $stat,
            'bulan'    => $bulan,
            'maks'     => max($bulan),
            'gradient' => $gradient,
            'legenda'  => $legenda,
        ];
    }

    // Unduh PDF (tabel pada periode terpilih)
    private function unduhPdf(Request $request, string $jenis)
    {
        $nama = self::JENIS[$jenis];
        [$dari, $sampai] = $this->periode($request);

        $data = $this->dataPeriode($jenis, $dari, $sampai, $this->kataKunci($request))->get();

        // Landscape karena kolomnya banyak
        // A4 tegak, sama seperti halaman baru di Microsoft Word
        $pdf = Pdf::loadView('laporan.pdf', compact('jenis', 'nama', 'data', 'dari', 'sampai'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($this->namaFile($jenis, $dari, $sampai, 'pdf'));
    }

    // Unduh Excel (.xlsx): tabel langsung rapi, lengkap dengan judul, lebar kolom, dan garis
    private function unduhExcel(Request $request, string $jenis)
    {
        $nama = self::JENIS[$jenis];
        [$dari, $sampai] = $this->periode($request);

        $data = $this->dataPeriode($jenis, $dari, $sampai, $this->kataKunci($request))->get();

        // Judul kolom => lebar kolom (satuan: jumlah karakter)
        $kolom = $jenis === 'kendala'
            ? ['No' => 5, 'Tanggal' => 13, 'Nama Pelapor' => 20, 'Area' => 18, 'Kategori Utama' => 18, 'Sub Kategori' => 18, 'Kendala' => 45, 'Gambar' => 14, 'Status' => 14, 'Tanggal Selesai' => 16, 'Petugas' => 14, 'Solusi' => 45]
            : ['No' => 5, 'Tanggal' => 13, 'Petugas' => 16, 'Area' => 18, 'Kategori Utama' => 18, 'Sub Kategori' => 18, 'Deskripsi' => 45, 'Gambar' => 14, 'Status' => 14, 'Tanggal Selesai' => 16];

        $hurufAkhir = Coordinate::stringFromColumnIndex(count($kolom));
        $barisJudul = 4;

        $buku = new Spreadsheet();
        $s = $buku->getActiveSheet();
        $s->setTitle('Laporan ' . $nama);

        // ----- Judul laporan di baris 1 dan 2 -----
        $s->setCellValue('A1', 'LAPORAN ' . mb_strtoupper($nama));
        $s->mergeCells("A1:{$hurufAkhir}1");
        $s->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $s->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $s->setCellValue('A2', 'Periode ' . $dari->format('d/m/Y') . ' - ' . $sampai->format('d/m/Y'));
        $s->mergeCells("A2:{$hurufAkhir}2");
        $s->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ----- Judul kolom (baris 4): tebal, putih di atas hijau toska -----
        $k = 1;
        foreach ($kolom as $judul => $lebar) {
            $huruf = Coordinate::stringFromColumnIndex($k++);
            $s->setCellValue($huruf . $barisJudul, $judul);
            $s->getColumnDimension($huruf)->setWidth($lebar);
        }
        $s->getStyle("A{$barisJudul}:{$hurufAkhir}{$barisJudul}")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F766E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $s->getRowDimension($barisJudul)->setRowHeight(26);

        // ----- Isi tabel -----
        $baris = $barisJudul;
        foreach ($data as $i => $d) {
            $baris++;

            $nilai = $jenis === 'kendala'
                ? [$i + 1, $d->tanggal, $d->nama_pelapor, $d->area ?: '-', $d->kategori_utama, $d->subkategori, $d->kendala, $d->gambar_url, $d->status_label, $d->tanggal_selesai, $d->petugas->username ?? '-', $d->solusi ?: '-']
                : [$i + 1, $d->tanggal, $d->user->username ?? '-', $d->area ?: '-', $d->kategori_utama, $d->subkategori, $d->deskripsi, $d->gambar_url, $d->status_label, $d->tanggal_selesai];

            foreach ($nilai as $idx => $v) {
                $sel = Coordinate::stringFromColumnIndex($idx + 1) . $baris;

                if ($v instanceof \DateTimeInterface) {
                    // Tanggal asli (bisa diurutkan di Excel), tampil sebagai 27/11/2026
                    $s->setCellValue($sel, Date::PHPToExcel($v));
                    $s->getStyle($sel)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                } elseif ($idx === 7 && $v) {
                    // Kolom Gambar: tautan "Lihat gambar"
                    $s->setCellValue($sel, 'Lihat gambar');
                    $s->getCell($sel)->getHyperlink()->setUrl($v);
                    $s->getStyle($sel)->getFont()->getColor()->setRGB('2563EB');
                    $s->getStyle($sel)->getFont()->setUnderline(Font::UNDERLINE_SINGLE);
                } elseif (is_int($v)) {
                    $s->setCellValue($sel, $v);
                } else {
                    // Selalu sebagai teks, jadi isi yang diawali "=" tidak dianggap rumus
                    $s->setCellValueExplicit($sel, (string) ($v ?? '-'), DataType::TYPE_STRING);
                }
            }
        }

        // ----- Tampilan tabel: garis, rata teks, dan baris selang-seling -----
        if ($baris > $barisJudul) {
            $awal = $barisJudul + 1;

            $s->getStyle("A{$awal}:{$hurufAkhir}{$baris}")->getAlignment()
                ->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);

            // Kolom pendek diratakan ke tengah
            foreach (['No', 'Tanggal', 'Gambar', 'Status', 'Tanggal Selesai'] as $nm) {
                $pos = array_search($nm, array_keys($kolom), true);
                if ($pos !== false) {
                    $huruf = Coordinate::stringFromColumnIndex($pos + 1);
                    $s->getStyle("{$huruf}{$awal}:{$huruf}{$baris}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
            }

            // Baris genap diberi warna muda supaya mudah dibaca
            for ($r = $awal + 1; $r <= $baris; $r += 2) {
                $s->getStyle("A{$r}:{$hurufAkhir}{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F2FBF9');
            }
        }

        $s->getStyle("A{$barisJudul}:{$hurufAkhir}{$baris}")->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('B7D3CE');

        $s->freezePane('A' . ($barisJudul + 1));                // judul kolom tetap terlihat saat digulir
        $s->setAutoFilter("A{$barisJudul}:{$hurufAkhir}{$baris}"); // panah penyaring di tiap judul kolom

        $s->setCellValue('A' . ($baris + 2), 'Dicetak oleh ' . auth()->user()->name . ' pada ' . now()->format('d/m/Y H:i'));
        $s->getStyle('A' . ($baris + 2))->getFont()->setItalic(true)->getColor()->setRGB('6B7280');

        // Kertas A4 mendatar saat dicetak dari Excel
        $s->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)->setPaperSize(PageSetup::PAPERSIZE_A4);

        return response()->streamDownload(function () use ($buku) {
            (new Xlsx($buku))->save('php://output');
        }, $this->namaFile($jenis, $dari, $sampai, 'xlsx'), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
    // ------------------------------------------------------------
    // Fungsi bantu
    // ------------------------------------------------------------

    // Kata kunci pencarian dari kolom cari
    private function kataKunci(Request $request): string
    {
        return trim((string) $request->query('q', ''));
    }

    // Semua data satu jenis, dengan penyaring pencarian (kalau ada kata kunci)
    private function dasar(string $jenis, string $q)
    {
        $query = $jenis === 'kendala' ? Kendala::query() : Aktivitas::query();

        return $query->when($q !== '', function ($query) use ($q, $jenis) {
            // Dikelompokkan dalam satu kurung supaya OR tidak merusak syarat lain
            $query->where(function ($w) use ($q, $jenis) {
                $w->where('area', 'like', "%{$q}%")
                  ->orWhere('kategori_utama', 'like', "%{$q}%")
                  ->orWhere('subkategori', 'like', "%{$q}%")
                  ->orWhere('status', 'like', "%{$q}%");

                if ($jenis === 'kendala') {
                    $w->orWhere('nama_pelapor', 'like', "%{$q}%")
                      ->orWhere('kendala', 'like', "%{$q}%")
                      ->orWhere('solusi', 'like', "%{$q}%")
                      ->orWhereHas('petugas', fn ($u) => $u->where('username', 'like', "%{$q}%"));
                } else {
                    $w->orWhere('deskripsi', 'like', "%{$q}%")
                      ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%{$q}%"));
                }
            });
        });
    }

    // Data pada rentang tanggal, urut dari yang paling lama (enak dibaca sebagai laporan)
    private function dataPeriode(string $jenis, Carbon $dari, Carbon $sampai, string $q)
    {
        return $this->dasar($jenis, $q)
            ->with($jenis === 'kendala' ? 'petugas' : 'user')
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal')
            ->orderBy('id');
    }

    // Membaca Periode dari alamat (?dari=2026-10-01&sampai=2026-10-31).
    // Kalau kosong atau tidak valid: bulan berjalan. Kalau terbalik: ditukar.
    private function periode(Request $request): array
    {
        $dari   = $this->bacaTanggal($request->query('dari'), now()->startOfMonth());
        $sampai = $this->bacaTanggal($request->query('sampai'), now()->endOfMonth());

        if ($dari->gt($sampai)) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [$dari, $sampai];
    }

    private function bacaTanggal(mixed $nilai, Carbon $cadangan): Carbon
    {
        if (is_string($nilai) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) {
            try {
                return Carbon::createFromFormat('Y-m-d', $nilai)->startOfDay();
            } catch (\Throwable $e) {
                // tanggal mustahil (misalnya 2026-02-31): pakai cadangan di bawah
            }
        }

        return $cadangan->copy()->startOfDay();
    }

    // Menghitung irisan diagram lingkaran.
    // Mengembalikan [teks gradasi untuk CSS conic-gradient, daftar legenda].
    private function diagramLingkaran(Collection $data, string $jenis): array
    {
        // Aktivitas: warna sejuk (toska, biru, ungu). Kendala: warna hangat (oranye, merah, kuning).
        $palet = $jenis === 'kendala'
            ? ['#f97316', '#e53935', '#f59a23', '#f0436b', '#ff7043', '#c2410c', '#d97706', '#8d6e63']
            : ['#14b8a6', '#1e88e5', '#2e9e4f', '#8e5bd8', '#00acc1', '#5c6bc0', '#26a69a', '#7f8c8d'];

        $perKategori = $data->groupBy('kategori_utama')
            ->map(fn ($grup) => $grup->count())
            ->sortDesc();

        $total = $perKategori->sum();
        if ($total === 0) {
            return ['', []];
        }

        $potongan  = [];
        $legenda   = [];
        $kumulatif = 0;
        $awal      = 0;
        $i         = 0;

        foreach ($perKategori as $nama => $jumlah) {
            $warna = $palet[$i % count($palet)]; // warna diulang kalau kategori lebih dari 8
            $kumulatif += $jumlah;
            $akhir = round($kumulatif / $total * 100, 2); // irisan terakhir tepat 100%

            $potongan[] = "{$warna} {$awal}% {$akhir}%";
            $legenda[]  = ['nama' => $nama, 'jumlah' => $jumlah, 'warna' => $warna];

            $awal = $akhir;
            $i++;
        }

        return [implode(', ', $potongan), $legenda];
    }

    // Nama file unduhan, misalnya: laporan-kendala-20261101-20261130.pdf
    private function namaFile(string $jenis, Carbon $dari, Carbon $sampai, string $ekstensi): string
    {
        return 'laporan-' . $jenis
            . '-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd')
            . '.' . $ekstensi;
    }

    // Mencegah "CSV injection": sel yang diawali = + - @ bisa dibaca Excel sebagai rumus,
    // jadi diberi tanda petik di depannya.
    private function aman(string $nilai): string
    {
        return preg_match('/^[=+\-@\t\r]/', $nilai) ? "'" . $nilai : $nilai;
    }
}