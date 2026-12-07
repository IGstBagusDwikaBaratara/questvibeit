import { useEffect, useState } from 'react';

// Diagram batang: jumlah data per bulan, Januari-Desember tahun berjalan.
// Datanya dikirim dari Blade (lihat atribut data-props di laporan/tampil.blade.php).
// warna = warna batang (toska untuk aktivitas, oranye untuk kendala).
export default function DiagramBatang({ bulan, namaBulan, tahun, judul, satuan, warna }) {
    // tampil = false saat pertama digambar, lalu true sesaat kemudian.
    // Perubahan itu memicu batang "tumbuh" dari 0 (gerakannya diatur CSS).
    const [tampil, setTampil] = useState(false);

    // aktif = nomor bulan yang sedang ditunjuk kursor (null = tidak ada)
    const [aktif, setAktif] = useState(null);

    useEffect(() => {
        const id = requestAnimationFrame(() => setTampil(true));
        return () => cancelAnimationFrame(id);
    }, []);

    const maks  = Math.max(...bulan, 0);          // bulan terbanyak, patokan panjang batang
    const total = bulan.reduce((a, b) => a + b, 0);

    // Teks di bawah diagram: detail bulan yang ditunjuk, atau total setahun
    const info = aktif === null
        ? `Total ${tahun}: ${total} ${satuan}`
        : `${namaBulan[aktif]} ${tahun}: ${bulan[aktif]} ${satuan}`;

    return (
        <article className="panel">
            <header className="panel__head">
                <h2 className="panel__title">{judul}</h2>
                <span className="panel__note">Jan – Dec {tahun}</span>
            </header>

            <ul className="bars" aria-label={`Jumlah ${satuan} per bulan, tahun ${tahun}`}>
                {bulan.map((jumlah, i) => {
                    // Panjang batang = persen dari bulan terbanyak. Minimal 3% supaya angka kecil tetap terlihat.
                    const persen = jumlah && maks ? Math.max(3, Math.round((jumlah / maks) * 100)) : 0;

                    return (
                        <li
                            key={i}
                            className={'bars__row' + (aktif === i ? ' bars__row--aktif' : '')}
                            onMouseEnter={() => setAktif(i)}
                            onMouseLeave={() => setAktif(null)}
                        >
                            <span className="bars__label">{namaBulan[i]}</span>
                            <span className="bars__track">
                                <span
                                    className="bars__fill"
                                    style={{ width: tampil ? `${persen}%` : '0%', background: warna }}
                                />
                            </span>
                            <span className="bars__num">{jumlah}</span>
                        </li>
                    );
                })}
            </ul>

            <p className="bars__info" aria-live="polite">{info}</p>
        </article>
    );
}