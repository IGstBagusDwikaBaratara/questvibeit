import { useState } from 'react';

const PUSAT = 100; // titik tengah lingkaran (kanvas 200 x 200)
const JARI  = 80;  // jari-jari lingkaran

// Mengubah sudut (derajat, 0 = arah jam 12) menjadi koordinat titik di tepi lingkaran
function titik(sudut) {
    const rad = ((sudut - 90) * Math.PI) / 180;
    return [PUSAT + JARI * Math.cos(rad), PUSAT + JARI * Math.sin(rad)];
}

// Bentuk satu irisan, dari sudut awal ke sudut akhir
function bentukIrisan(awal, akhir) {
    const [x1, y1] = titik(awal);
    const [x2, y2] = titik(akhir);
    const besar = akhir - awal > 180 ? 1 : 0; // irisan lebih dari setengah lingkaran
    return `M ${PUSAT} ${PUSAT} L ${x1} ${y1} A ${JARI} ${JARI} 0 ${besar} 1 ${x2} ${y2} Z`;
}

// Diagram lingkaran: data per Kategori Utama pada periode terpilih.
export default function DiagramLingkaran({ legenda, total, judul, satuan }) {
    // aktif = nomor irisan yang sedang ditunjuk (null = tidak ada)
    const [aktif, setAktif] = useState(null);

    // Belum ada data: tampilkan pesan kosong
    if (total === 0) {
        return (
            <article className="panel">
                <header className="panel__head">
                    <h2 className="panel__title">{judul}</h2>
                </header>
                <p className="panel__empty">There are no {units} in this period yet.</p>
            </article>
        );
    }

    // Hitung sudut awal dan akhir tiap irisan
    let sudut = 0;
    const irisan = legenda.map((item, i) => {
        const besar = (item.jumlah / total) * 360;
        const awal = sudut;
        sudut += besar;
        return { ...item, i, awal, akhir: sudut, besar };
    });

    const info = aktif === null
        ? `Total: ${total} ${satuan}`
        : `${legenda[aktif].nama}: ${legenda[aktif].jumlah} ${satuan} (${Math.round((legenda[aktif].jumlah / total) * 100)}%)`;

    return (
        <article className="panel">
            <header className="panel__head">
                <h2 className="panel__title">{judul}</h2>
            </header>

            <div className="pie-wrap">
                {/* pie-svg--fokus: saat ada irisan yang ditunjuk, irisan lain dipudarkan (diatur CSS) */}
                <svg
                    className={'pie-svg' + (aktif !== null ? ' pie-svg--fokus' : '')}
                    viewBox="0 0 200 200"
                    role="img"
                    aria-label={`Diagram lingkaran ${satuan} per kategori`}
                >
                    {irisan.map((s) => {
                        const sifat = {
                            fill: s.warna,
                            className: 'pie-svg__irisan' + (aktif === s.i ? ' pie-svg__irisan--aktif' : ''),
                            onMouseEnter: () => setAktif(s.i),
                            onMouseLeave: () => setAktif(null),
                        };

                        // Satu kategori saja = lingkaran penuh (irisan 360 derajat tidak bisa digambar sebagai jalur)
                        return s.besar >= 359.99
                            ? <circle key={s.i} cx={PUSAT} cy={PUSAT} r={JARI} {...sifat} />
                            : <path key={s.i} d={bentukIrisan(s.awal, s.akhir)} {...sifat} />;
                    })}
                </svg>

                <ul className="legend">
                    {legenda.map((item, i) => (
                        <li
                            key={i}
                            className={aktif === i ? 'legend__item--aktif' : ''}
                            onMouseEnter={() => setAktif(i)}
                            onMouseLeave={() => setAktif(null)}
                        >
                            <span className="legend__dot" style={{ background: item.warna }} />
                            {item.nama}
                            <span className="legend__num">{item.jumlah}</span>
                        </li>
                    ))}
                </ul>
            </div>

            <p className="pie-info" aria-live="polite">{info}</p>
        </article>
    );
}