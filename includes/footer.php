<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> Bibliothèque en ligne. Tous droits réservés.</p>
    </div>
</footer>
<script>
(function(){
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', function() {
        var isDark = document.body.classList.toggle('theme-dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });
})();
</script>
