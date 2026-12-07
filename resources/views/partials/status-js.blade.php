<script>
    // Status: pilih "Selesai", isi tanggal selesai, lalu tekan Simpan.
    // Memilih "Dalam Proses" langsung tersimpan.
    document.querySelectorAll('.status-form').forEach((form) => {
        const pilih  = form.querySelector('.status-select');
        const wrap   = form.querySelector('.status-tgl-wrap');
        const tgl    = form.querySelector('.status-tgl');
        const simpan = form.querySelector('.status-ok');

        pilih.addEventListener('change', () => {
            if (pilih.value === 'selesai') {
                wrap.hidden = false;
                if (!tgl.value) tgl.value = tgl.max; // isi otomatis dengan hari ini
                simpan.hidden = false;
                tgl.focus();
            } else {
                form.submit();
            }
        });

        // Tanggal diubah: tombol Simpan muncul
        tgl.addEventListener('input', () => { simpan.hidden = false; });
    });
</script>