{{-- Layar konfirmasi Logout (latar abu-abu).
     CSS-nya sengaja ditulis di sini, bukan di file CSS Vite, supaya tampilan abu-abu
     tetap muncul walaupun CSS dari Vite terlambat dimuat atau tidak termuat.
     Dipicu oleh form yang punya atribut data-logout. --}}
<style>
    .logout-dlg {
        width: 100%;
        height: 100%;
        max-width: none;
        max-height: none;
        padding: 0;
        border: 0;
        background: #0a0b0b;
        color: #fff;
    }
    /* display: grid hanya saat terbuka ([open]), kalau tidak dialog tertutup ikut tampil */
    .logout-dlg[open] { display: grid; place-items: center; }
    .logout-dlg::backdrop { background: #5e6262; }

    .logout-dlg__box { width: min(560px, 92vw); padding: 24px; text-align: center; }
    .logout-dlg__tanya { margin: 0; font-size: 1.6rem; font-weight: 400; line-height: 1.4; }

    /* Yes di kiri, No di kanan */
    .logout-dlg__aksi { display: flex; justify-content: space-around; margin-top: 48px; }
    .logout-dlg__btn {
        padding: 10px 28px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        font: inherit;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
    }
    .logout-dlg__btn:hover { background: rgba(255, 255, 255, .12); }
    .logout-dlg__btn:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
    .logout-dlg__btn--ya    { color: #b6f2c4; }  /* hijau */
    .logout-dlg__btn--tidak { color: #ffc4c4; }  /* merah */
</style>

<dialog id="logoutDlg" class="logout-dlg" aria-labelledby="logoutTanya">
    <div class="logout-dlg__box">
        <p class="logout-dlg__tanya" id="logoutTanya">Do You Want To Logout</p>

        <div class="logout-dlg__aksi">
            <button type="button" class="logout-dlg__btn logout-dlg__btn--ya" id="logoutYa">Yes</button>
            <button type="button" class="logout-dlg__btn logout-dlg__btn--tidak" id="logoutTidak">No</button>
        </div>
    </div>
</dialog>

<script>
    (function () {
        const dlg    = document.getElementById('logoutDlg');
        const btnYa  = document.getElementById('logoutYa');
        const btnTdk = document.getElementById('logoutTidak');
        let formTarget = null; // form logout yang sedang menunggu jawaban

        // Form logout (yang punya data-logout) ditahan dulu, lalu layar abu-abu tampil
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-logout')) return;

            e.preventDefault();
            formTarget = form;

            dlg.showModal();
            btnTdk.focus(); // fokus awal di No supaya Enter karena refleks tidak langsung logout
        });

        // Yes: tutup layar, lalu kirim form logout
        btnYa.addEventListener('click', function () {
            const form = formTarget;
            dlg.close();
            if (form) form.submit();
        });

        // No: tutup layar saja
        btnTdk.addEventListener('click', function () { dlg.close(); });

        // Klik di area abu-abu (di luar tulisan) juga membatalkan
        dlg.addEventListener('click', function (e) {
            if (e.target === dlg) dlg.close();
        });

        dlg.addEventListener('close', function () { formTarget = null; });
    })();
</script>