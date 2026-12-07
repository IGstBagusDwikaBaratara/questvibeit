import { useLayoutEffect, useRef, useState } from 'react';

const NAMA = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

// Tinggi grafik tetap, lebarnya mengikuti kotak
const TINGGI_SVG = 240;
const ATAS = 14;
const DASAR = 208;            // garis dasar (nilai 0)
const TINGGI = DASAR - ATAS;  // tinggi area grafik
const KIRI = 34;
const MARGIN_KANAN = 14;

// Grafik garis: jumlah data per bulan, Januari-Desember tahun berjalan.
// Datanya dikirim dari Blade lewat atribut data-props (lihat dashboard.blade.php).
// warna = warna garis (toska untuk aktivitas, oranye untuk kendala).
export default function GrafikBulanan({ bulan, tahun, judul, kosong, warna, satuan }) {
    const wadah = useRef(null);
    const [lebar, setLebar] = useState(600);

    // aktif = nomor bulan yang sedang ditunjuk kursor atau jari (null = tidak ada)
    const [aktif, setAktif] = useState(null);

    // Ukur lebar kotak, dan ukur ulang setiap lebarnya berubah
    useLayoutEffect(() => {
        const el = wadah.current;
        if (!el) return;

        const ukur = () => setLebar(Math.max(280, Math.floor(el.clientWidth)));
        ukur();

        const pengamat = new ResizeObserver(ukur);
        pengamat.observe(el);
        return () => pengamat.disconnect();
    }, []);

    const total = bulan.reduce((a, b) => a + b, 0);

    // Batas atas sumbu: kelipatan 4 supaya angka di sumbu bulat
    const maks = Math.max(4, Math.ceil(Math.max(...bulan) / 4) * 4);

    const kanan = lebar - MARGIN_KANAN;
    const jarak = (kanan - KIRI) / 11; // jarak antar bulan

    // Koordinat tiap titik
    const titik = bulan.map((v, i) => ({
        x: +(KIRI + i * jarak).toFixed(1),
        y: +(DASAR - (v / maks) * TINGGI).toFixed(1),
        v,
    }));

    const garis = titik.map((t) => `${t.x},${t.y}`).join(' ');
    const area = `M${titik[0].x},${DASAR} L${titik.map((t) => `${t.x},${t.y}`).join(' L')} L${titik[11].x},${DASAR} Z`;

    // Layar sempit: nama bulan ditampilkan selang-seling supaya tidak bertumpuk
    const selang = jarak < 30 ? 2 : 1;

    // Tooltip: tidak boleh keluar dari kanvas
    const p = aktif !== null ? titik[aktif] : null;
    const tipX = p ? Math.min(Math.max(p.x - 46, 4), lebar - 96) : 0;
    const tipY = p ? (p.y - 46 < 2 ? p.y + 12 : p.y - 46) : 0;

    // id gradasi dibuat berbeda per warna supaya tidak bentrok
    const idGradasi = 'grad-' + warna.replace('#', '');

    return (
        <>
            <header className="panel__head">
                <h2 className="panel__title">{judul}</h2>
                <span className="panel__note">Jan – Des {tahun}</span>
            </header>

            <div ref={wadah}>
                {total === 0 ? (
                    <p className="panel__empty">{kosong}</p>
                ) : (
                    <svg
                        className="grafik"
                        viewBox={`0 0 ${lebar} ${TINGGI_SVG}`}
                        role="img"
                        aria-label={`Grafik jumlah ${satuan} per bulan tahun ${tahun}`}
                    >
                        <defs>
                            <linearGradient id={idGradasi} x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stopColor={warna} stopOpacity=".35" />
                                <stop offset="1" stopColor={warna} stopOpacity="0" />
                            </linearGradient>
                        </defs>

                        {/* Garis bantu dan angka di sumbu kiri */}
                        {[0, 1, 2, 3, 4].map((k) => {
                            const y = DASAR - (k * TINGGI) / 4;
                            return (
                                <g key={k}>
                                    <line x1={KIRI} x2={kanan} y1={y} y2={y} className="grafik__grid" />
                                    <text x={KIRI - 8} y={y + 4} textAnchor="end" className="grafik__teks">
                                        {(k * maks) / 4}
                                    </text>
                                </g>
                            );
                        })}

                        <path d={area} fill={`url(#${idGradasi})`} className="grafik__area" />
                        <polyline points={garis} className="grafik__garis" pathLength="1" style={{ stroke: warna }} />

                        {/* Garis tegak penanda bulan yang ditunjuk */}
                        {p && <line x1={p.x} x2={p.x} y1={ATAS} y2={DASAR} className="grafik__pandu" style={{ stroke: warna }} />}

                        {/* Titik dan nama bulan */}
                        {titik.map((t, i) => (
                            <g key={i}>
                                <circle
                                    cx={t.x}
                                    cy={t.y}
                                    r={aktif === i ? 6.5 : 4.5}
                                    className="grafik__titik"
                                    style={{
                                        stroke: warna,
                                        fill: aktif === i ? warna : undefined,
                                        animationDelay: `${0.5 + i * 0.06}s`,
                                    }}
                                />
                                {i % selang === 0 && (
                                    <text x={t.x} y={TINGGI_SVG - 8} textAnchor="middle" className="grafik__teks">
                                        {NAMA[i]}
                                    </text>
                                )}
                            </g>
                        ))}

                        {/* Tooltip */}
                        {p && (
                            <g className="grafik__tip" transform={`translate(${tipX} ${tipY})`}>
                                <rect width="92" height="40" rx="7" />
                                <text x="46" y="16" textAnchor="middle">{NAMA[aktif]} {tahun}</text>
                                <text x="46" y="32" textAnchor="middle" className="grafik__tip-angka">{p.v} {satuan}</text>
                            </g>
                        )}

                        {/* Area sentuh tak terlihat: satu kolom per bulan, supaya mudah ditunjuk */}
                        {titik.map((t, i) => (
                            <rect
                                key={i}
                                x={t.x - jarak / 2}
                                y={ATAS}
                                width={jarak}
                                height={TINGGI + 24}
                                className="grafik__hit"
                                onPointerEnter={() => setAktif(i)}
                                onPointerLeave={() => setAktif(null)}
                            />
                        ))}
                    </svg>
                )}
            </div>
        </>
    );
}