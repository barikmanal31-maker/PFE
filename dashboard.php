<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$pdo = getDb();

$stats = [
    'books' => (int) $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn(),
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'comments' => (int) $pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
    'ratings' => (int) $pdo->query('SELECT COUNT(*) FROM ratings')->fetchColumn(),
];

$recentComments = $pdo->query('
    SELECT c.id, c.username, c.comment, c.created_at, b.id AS book_id, b.title
    FROM comments c
    JOIN books b ON b.id = c.book_id
    ORDER BY c.created_at DESC
    LIMIT 10
')->fetchAll();

$recentBooks = $pdo->query('
    SELECT id, title, author, created_at FROM books ORDER BY created_at DESC LIMIT 5
')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <h1>Tableau de bord</h1>

            <div class="dashboard-stats">
                <div class="stat-card card">
                    <span class="stat-value"><?= $stats['books'] ?></span>
                    <span class="stat-label">Livres</span>
                </div>
                <div class="stat-card card">
                    <span class="stat-value"><?= $stats['users'] ?></span>
                    <span class="stat-label">Utilisateurs</span>
                </div>
                <div class="stat-card card">
                    <span class="stat-value"><?= $stats['comments'] ?></span>
                    <span class="stat-label">Commentaires</span>
                </div>
                <div class="stat-card card">
                    <span class="stat-value"><?= $stats['ratings'] ?></span>
                    <span class="stat-label">Notes</span>
                </div>
            </div>

            <div class="dashboard-grid">
                <section class="card">
                    <h2>Derniers commentaires</h2>
                    <?php if (empty($recentComments)): ?>
                        <p class="text-muted">Aucun commentaire.</p>
                    <?php else: ?>
                        <ul class="dashboard-list">
                            <?php foreach ($recentComments as $c): ?>
                                <li>
                                    <a href="book.php?id=<?= (int)$c['book_id'] ?>#comments"><?= e($c['title']) ?></a>
                                    — <strong><?= e($c['username']) ?></strong> : <?= e(mb_substr($c['comment'], 0, 60)) ?><?= mb_strlen($c['comment']) > 60 ? '…' : '' ?>
                                    <span class="text-muted"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>

                <section class="card">
                    <h2>Derniers livres ajoutés</h2>
                    <?php if (empty($recentBooks)): ?>
                        <p class="text-muted">Aucun livre. <a href="add_book.php">Ajouter un livre</a></p>
                    <?php else: ?>
                        <ul class="dashboard-list">
                            <?php foreach ($recentBooks as $b): ?>
                                <li>
                                    <a href="book.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a>
                                    <span class="text-muted"> — <?= e($b['author']) ?></span>
                                    <a href="edit_book.php?id=<?= (int)$b['id'] ?>" class="btn btn-small">Modifier</a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            </div>

            <p><a href="add_book.php" class="btn btn-primary">Ajouter un livre</a> <a href="admin_books.php" class="btn btn-secondary">Gérer tous les livres</a> <a href="index.php" class="btn btn-secondary">Voir le site</a></p>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
