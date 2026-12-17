{{-- Dijalankan sebelum CSS dimuat supaya tema tersimpan langsung berlaku dan halaman tidak berkedip. Default: gelap. --}}
<script>
    (function () {
        var root = document.documentElement;
        root.setAttribute('data-js', '');
        try {
            if (localStorage.getItem('theme') === 'light') {
                root.classList.remove('dark');
            }
        } catch (e) {}
    })();
</script>
