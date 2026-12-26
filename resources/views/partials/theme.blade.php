<script>
(function () {
    var root = document.documentElement, key = 'tema';
    var bawaan = '{{ $bawaan ?? 'light' }}'; // tampilan asli halaman ini
    function pasang(t) {
        if (t !== 'light' && t !== 'dark') return;
        root.setAttribute('data-theme', t);
        root.setAttribute('data-bs-theme', t);
    }
    function label() {
        var gelap = (root.getAttribute('data-theme') || bawaan) === 'dark';
        document.querySelectorAll('.theme-toggle').forEach(function (b) {
            b.textContent = gelap ? '☀️ Terang' : '🌙 Gelap';
        });
    }
    try { pasang(localStorage.getItem(key)); } catch (e) {}
    document.addEventListener('DOMContentLoaded', label);
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.theme-toggle')) return;
        var baru = (root.getAttribute('data-theme') || bawaan) === 'dark' ? 'light' : 'dark';
        pasang(baru); label();
        try { localStorage.setItem(key, baru); } catch (e) {}
    });
    window.addEventListener('storage', function (e) { if (e.key === key) { pasang(e.newValue); label(); } });
})();
</script>
