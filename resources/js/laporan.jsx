import { Component } from 'react';
import { createRoot } from 'react-dom/client';
import DiagramBatang from './komponen/DiagramBatang.jsx';
import DiagramLingkaran from './komponen/DiagramLingkaran.jsx';
import { pasangSaklar } from './saklar.js';

// Pengaman: kalau diagram React gagal digambar, tampilkan lagi diagram cadangan dari Blade
class Penjaga extends Component {
    state = { gagal: false };

    static getDerivedStateFromError() {
        return { gagal: true };
    }

    componentDidCatch(error) {
        console.error('[Laporan] diagram React gagal digambar:', error);
    }

    render() {
        if (this.state.gagal) {
            // display: contents = isi cadangan tetap menjadi kolom di grid .lap-charts
            return <div style={{ display: 'contents' }} dangerouslySetInnerHTML={{ __html: this.props.cadangan }} />;
        }
        return this.props.children;
    }
}

// jenis => akar React, dan diagram cadangan dari Blade (disimpan sebelum React menggantinya)
const akar = {};
const cadangan = {};

function gambar(jenis) {
    const wadah = document.getElementById('laporan-diagram-' + jenis);
    if (!wadah) return;

    if (!akar[jenis]) {
        cadangan[jenis] = wadah.innerHTML;
        akar[jenis] = createRoot(wadah);
    }

    const data = JSON.parse(wadah.dataset.props);

    // key baru = diagram digambar ulang, jadi batang "tumbuh" lagi setiap panel dibuka
    akar[jenis].render(
        <Penjaga key={Date.now()} cadangan={cadangan[jenis]}>
            <DiagramBatang
                bulan={data.bulan}
                namaBulan={data.namaBulan}
                tahun={data.tahun}
                judul={data.judulBatang}
                satuan={data.satuan}
                warna={data.warna}
            />
            <DiagramLingkaran
                legenda={data.legenda}
                total={data.total}
                judul={data.judulLingkaran}
                satuan={data.satuan}
            />
        </Penjaga>
    );
}

pasangSaklar((jenis, tombol) => {
    gambar(jenis);

    // Periode dan pencarian dikirim ke halaman jenis yang sedang dilihat
    document.querySelectorAll('[data-aksi-jenis]').forEach((form) => {
        form.action = tombol.dataset.aksi;
    });

    // Tulisan "Lihat laporan ... IT"
    const teks = document.querySelector('[data-nama-jenis]');
    if (teks) teks.textContent = tombol.dataset.satuan;

    // Tautan "Hapus pencarian" ikut menuju jenis yang sedang dilihat
    const hapus = document.querySelector('[data-hapus-q]');
    if (hapus) {
        const alamat = new URL(hapus.href);
        alamat.pathname = new URL(tombol.href).pathname;
        hapus.href = alamat.toString();
    }
});