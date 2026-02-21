<script>
(function(){
    var t = localStorage.getItem('theme');
    if (t === 'dark') document.body.classList.add('theme-dark');
    else if (t === 'light' || !t) document.body.classList.remove('theme-dark');
})();
</script>
<header class="site-header">
    <div class="container header-inner">
        <h1 class="site-title"><a href="index.php">Bibliothèque en ligne</a></h1>
        <nav class="nav-main">
            <button type="button" id="theme-toggle" class="btn-theme-toggle" title="Changer le thème (clair / sombre)" aria-label="Thème">
                <span class="theme-icon-light">☀️</span>
                <span class="theme-icon-dark">🌙</span>
            </button>
            <a href="index.php">Accueil</a>
            <a href="categories.php">Catégories</a>
            <?php if (isAdmin()): ?>
                <a href="dashboard.php" class="nav-admin">Tableau de bord</a>
                <a href="admin_books.php" class="nav-admin">Gérer les livres</a>
                <a href="add_book.php" class="nav-admin">+ Livre</a>
                <a href="logout.php">Déconnexion</a>
            <?php elseif (isUser()): ?>
                <a href="profile.php">Mon profil</a>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php">Inscription</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
