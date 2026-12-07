import { createRoot } from 'react-dom/client';
import DiagramBatang from './komponen/DiagramBatang';
import DiagramLingkaran from './komponen/DiagramLingkaran';

console.log('[laporan.jsx] dimuat');
console.log('[laporan.jsx] wadah:', document.getElementById('laporan-diagram'));

// Tempat React dipasang: <section id="laporan-diagram"> di halaman-laporan.blade.php
const wadah = document.getElementById('laporan-diagram');

if (wadah) {
    // Data dikirim dari Blade lewat atribut data-props (berbentuk JSON)
    const data = JSON.parse(wadah.dataset.props);

    // render() mengganti isi lama (diagram versi Blade) dengan komponen React
    createRoot(wadah).render(
        <>
            <DiagramBatang bulan={data.bulan} namaBulan={data.namaBulan} tahun={data.tahun} />
            <DiagramLingkaran legenda={data.legenda} total={data.total} />
        </>
    );
}