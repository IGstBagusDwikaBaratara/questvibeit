import { useEffect, useState } from 'react';

const KUNCI = 'tema'; // nama kunci di localStorage

// Tema awal dibaca dari <html data-theme="...">, yang sudah diisi skrip kecil di <head>
function ambilTemaAwal() {
    return document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
}

function IkonMatahari() {
    return (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="4.2" />
            <path d="M12 2.5v2.3M12 19.2v2.3M2.5 12h2.3M19.2 12h2.3M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M18.7 5.3l-1.6 1.6M6.9 17.1l-1.6 1.6" />
        </svg>
    );
}

function IkonBulan() {
    return (
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.5 13.2A8.5 8.5 0 1 1 10.8 3.5a6.6 6.6 0 0 0 9.7 9.7z" />
            <path d="M17.5 3.8v3M16 5.3h3M21 8.2v1.6M20.2 9h1.6" />
        </svg>
    );
}

export default function ToggleTema() {
    const [tema, setTema] = useState(ambilTemaAwal);
    const gelap = tema === 'dark';

    // Setiap tema berubah: pasang ke <html> dan simpan supaya diingat saat halaman dibuka lagi
    useEffect(() => {
        document.documentElement.dataset.theme = tema;
        try {
            localStorage.setItem(KUNCI, tema);
        } catch {
            // penyimpanan diblokir browser: tema tetap berubah, hanya tidak diingat
        }
    }, [tema]);

    return (
        <div className="tema-toggle">
            <button
                type="button"
                className="tema-toggle__ikon"
                aria-label="Mode terang"
                aria-pressed={!gelap}
                onClick={() => setTema('light')}
            >
                <IkonMatahari />
            </button>

            <button
                type="button"
                role="switch"
                className="tema-toggle__track"
                aria-label="Mode gelap"
                aria-checked={gelap}
                onClick={() => setTema(gelap ? 'light' : 'dark')}
            >
                <span className="tema-toggle__knob" />
            </button>

            <button
                type="button"
                className="tema-toggle__ikon"
                aria-label="Mode gelap"
                aria-pressed={gelap}
                onClick={() => setTema('dark')}
            >
                <IkonBulan />
            </button>
        </div>
    );
}