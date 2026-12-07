// Saklar jenis data (Data Aktivitas | Data Kendala): berpindah tanpa memuat ulang halaman.
// onGanti(jenis, tombol) dipanggil saat halaman dibuka dan setiap kali saklar berpindah.
export function pasangSaklar(onGanti) {
    const nav = document.querySelector('[data-saklar]');
    if (!nav) return;

    const tombol = [...nav.querySelectorAll('[data-jenis]')];
    const panel  = [...document.querySelectorAll('[data-panel]')];

    function tampilkan(jenis) {
        // Tandai tombol yang aktif
        tombol.forEach((t) => {
            const aktif = t.dataset.jenis === jenis;
            t.classList.toggle('is-aktif', aktif);
            if (aktif) t.setAttribute('aria-current', 'page');
            else t.removeAttribute('aria-current');
        });

        // Tampilkan hanya panel jenis ini
        panel.forEach((p) => { p.hidden = p.dataset.panel !== jenis; });

        onGanti(jenis, tombol.find((t) => t.dataset.jenis === jenis));
    }

    tombol.forEach((t) => {
        t.addEventListener('click', (e) => {
            // Ctrl, Shift, atau klik tengah: biarkan membuka tab baru seperti link biasa
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0) return;

            e.preventDefault();
            if (t.classList.contains('is-aktif')) return;

            // Alamat di browser ikut berganti, tanpa memuat ulang halaman
            history.pushState({ jenis: t.dataset.jenis }, '', t.href);
            tampilkan(t.dataset.jenis);
        });
    });

    // Tombol Back atau Forward di browser
    window.addEventListener('popstate', () => {
        const cocok = tombol.find((t) => new URL(t.href).pathname === location.pathname);
        if (cocok) tampilkan(cocok.dataset.jenis);
    });

    // Keadaan awal: sesuai halaman yang dibuka
    const awal = tombol.find((t) => t.classList.contains('is-aktif'));
    if (awal) onGanti(awal.dataset.jenis, awal);
}