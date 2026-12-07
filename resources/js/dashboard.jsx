import { createRoot } from 'react-dom/client';
import GrafikBulanan from './komponen/GrafikBulanan.jsx';
import { pasangSaklar } from './saklar.js';

// jenis => akar React milik grafik jenis itu (dibuat saat panelnya pertama dibuka)
const akar = {};

function gambar(jenis) {
    const wadah = document.getElementById('grafik-' + jenis);
    if (!wadah) return;

    if (!akar[jenis]) akar[jenis] = createRoot(wadah);

    // Data dikirim dari Blade lewat atribut data-props (berbentuk JSON)
    const data = JSON.parse(wadah.dataset.props);

    // key baru = grafik digambar ulang, jadi garisnya "tergambar" lagi setiap panel dibuka
    akar[jenis].render(
        <GrafikBulanan
            key={Date.now()}
            bulan={data.bulan}
            tahun={data.tahun}
            judul={data.judul}
            kosong={data.kosong}
            warna={data.warna}
            satuan={data.satuan}
        />
    );
}

pasangSaklar((jenis) => gambar(jenis));