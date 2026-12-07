{{-- Layar konfirmasi hapus (latar gelap). Dipakai oleh semua form yang punya atribut data-confirm.
     <dialog> adalah elemen bawaan browser: sudah otomatis menggelapkan halaman,
     mengunci fokus di dalamnya, dan menutup saat Esc ditekan. --}}
<dialog id="konfirmasiHapus" class="konfirmasi" aria-labelledby="konfirmasiTanya">
    <div class="konfirmasi__box">
        <p class="konfirmasi__tanya" id="konfirmasiTanya">Are You Serious Delete The Data?</p>

        {{-- Baris tambahan, hanya tampil kalau form memberi data-detail --}}
        <p class="konfirmasi__detail" id="konfirmasiDetail" hidden></p>

        <div class="konfirmasi__aksi">
            <button type="button" class="konfirmasi__btn konfirmasi__btn--ya" id="konfirmasiYa">Of Course</button>
            <button type="button" class="konfirmasi__btn konfirmasi__btn--tidak" id="konfirmasiTidak">Nope</button>
        </div>
    </div>
</dialog>

<script>
    (function () {
        const dlg     = document.getElementById('konfirmasiHapus');
        const detail  = document.getElementById('konfirmasiDetail');
        const btnYa   = document.getElementById('konfirmasiYa');
        const btnTdk  = document.getElementById('konfirmasiTidak');
        let formTarget = null; // form yang sedang menunggu jawaban

        // Setiap form yang punya atribut data-confirm: tahan dulu pengirimannya, tampilkan layar gelap
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) return;

            e.preventDefault();
            formTarget = form;

            detail.textContent = form.dataset.detail || '';
            detail.hidden = !form.dataset.detail;

            dlg.showModal();
            btnTdk.focus(); // fokus awal di TIDAK supaya tidak terhapus tanpa sengaja
        });

        // SERIUS: tutup layar, lalu kirim form yang tadi ditahan
        btnYa.addEventListener('click', function () {
            const form = formTarget;
            dlg.close();
            if (form) form.submit();
        });

        // TIDAK: tutup layar saja
        btnTdk.addEventListener('click', function () { dlg.close(); });

        // Klik di area gelap (di luar tulisan) juga membatalkan
        dlg.addEventListener('click', function (e) {
            if (e.target === dlg) dlg.close();
        });

        // Setelah layar tertutup (lewat cara apa pun), lupakan form yang tadi
        dlg.addEventListener('close', function () { formTarget = null; });
    })();
</script>