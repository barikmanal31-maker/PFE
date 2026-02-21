<?php
require_once __DIR__ . '/config.php';
requireUser();

$user = getCurrentUser();
if (!$user) {
    header('Location: login.php');
    exit;
}

$pdo = getDb();

// Favoris
$stmtFav = $pdo->prepare('
    SELECT b.id, b.title, b.author, b.description
    FROM favorites f
    JOIN books b ON b.id = f.book_id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
');
$stmtFav->execute([$user['id']]);
$favorites = $stmtFav->fetchAll();

// Notes données
$stmtRat = $pdo->prepare('
    SELECT b.id, b.title, b.author, r.rating, r.created_at
    FROM ratings r
    JOIN books b ON b.id = r.book_id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
');
$stmtRat->execute([$user['id']]);
$ratings = $stmtRat->fetchAll();

// Commentaires
$stmtCom = $pdo->prepare('
    SELECT c.id, c.comment, c.created_at, b.id as book_id, b.title
    FROM comments c
    JOIN books b ON b.id = c.book_id
    WHERE c.user_id = ?
    ORDER BY c.created_at DESC
');
$stmtCom->execute([$user['id']]);
$comments = $stmtCom->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <h1>Mon profil</h1>
            <div class="profile-header card">
                <p><strong><?= e($user['full_name'] ?: $user['username']) ?></strong> (<?= e($user['username']) ?>)</p>
                <p class="text-muted"><?= e($user['email']) ?></p>
            </div>

            <section class="profile-section card">
                <h2>Mes favoris (<?= count($favorites) ?>)</h2>
                <?php if (empty($favorites)): ?>
                    <p class="text-muted">Aucun livre en favori. <a href="index.php">Parcourir les livres</a></p>
                <?php else: ?>
                    <ul class="profile-list">
                        <?php foreach ($favorites as $b): ?>
                            <li>
                                <a href="book.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a>
                                <span class="text-muted"> — <?= e($b['author']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="profile-section card">
                <h2>Mes notes (<?= count($ratings) ?>)</h2>
                <?php if (empty($ratings)): ?>
                    <p class="text-muted">Vous n'avez pas encore noté de livre.</p>
                <?php else: ?>
                    <ul class="profile-list">
                        <?php foreach ($ratings as $r): ?>
                            <li>
                                <span class="rating-stars rating-stars-inline"><?= str_repeat('★', (int)$r['rating']) ?><?= str_repeat('☆', 5 - (int)$r['rating']) ?></span>
                                <a href="book.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a>
                                <span class="text-muted"> — <?= e($r['author']) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="profile-section card">
                <h2>Mes commentaires (<?= count($comments) ?>)</h2>
                <?php if (empty($comments)): ?>
                    <p class="text-muted">Vous n'avez pas encore commenté.</p>
                <?php else: ?>
                    <ul class="profile-list comments-list">
                        <?php foreach ($comments as $c): ?>
                            <li>
                                <a href="book.php?id=<?= (int)$c['book_id'] ?>#comments"><?= e($c['title']) ?></a>
                                <p class="comment-preview"><?= e(mb_substr($c['comment'], 0, 120)) ?><?= mb_strlen($c['comment']) > 120 ? '…' : '' ?></p>
                                <span class="text-muted"><?= date('d/m/Y', strtotime($c['created_at'])) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
