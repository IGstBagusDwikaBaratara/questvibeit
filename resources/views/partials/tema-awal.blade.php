<script>
    (function () {
        try {
            var t = localStorage.getItem('tema');
            document.documentElement.dataset.theme = t === 'dark' ? 'dark' : 'light';
        } catch (e) {}
    })();
</script>

<script>
    (function () {
        var bar;

        // Bilah tipis di atas layar, mulai jalan saat pindah halaman atau kirim form
        function mulai() {
            if (!document.body) return;
            if (!bar) {
                bar = document.createElement('div');
                bar.className = 'loading-bar';
                document.body.appendChild(bar);
            }
            bar.classList.add('is-jalan');
        }

        // Klik link ke halaman lain di situs yang sama
        document.addEventListener('click', function (e) {
            var a = e.target.closest && e.target.closest('a[href]');
            if (!a || e.defaultPrevented || e.button !== 0) return;
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (a.target === '_blank' || a.hasAttribute('download')) return;
            var u = new URL(a.href, location.href);
            if (u.origin !== location.origin) return;
            if (u.pathname === location.pathname && u.search === location.search) return;
            mulai();
        });

        // Kirim form: tombol berputar. Ditunda sebentar supaya kotak konfirmasi
        // (yang membatalkan pengiriman) sempat jalan dulu.
        document.addEventListener('submit', function (e) {
            var form = e.target;
            setTimeout(function () {
                if (e.defaultPrevented) return;
                mulai();
                var tombol = e.submitter || form.querySelector('[type="submit"]');
                if (tombol) tombol.classList.add('is-loading');
            }, 0);
        });

        // Tombol Back di browser: bersihkan keadaan loading yang tersisa
        window.addEventListener('pageshow', function () {
            if (bar) bar.classList.remove('is-jalan');
            document.querySelectorAll('.is-loading').forEach(function (el) {
                el.classList.remove('is-loading');
            });
        });
    })();
</script>