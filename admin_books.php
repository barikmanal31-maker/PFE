<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$pdo = getDb();
$stmt = $pdo->query('
    SELECT b.id, b.title, b.author, b.description, b.cover_image, b.created_at,
           c.name AS category_name, c.slug AS category_slug
    FROM books b
    LEFT JOIN categories c ON c.id = b.category_id
    ORDER BY b.title ASC
');
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les livres - Administration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <h1>Gérer les livres</h1>
            <p class="admin-actions-top">
                <a href="add_book.php" class="btn btn-primary">+ Ajouter un livre</a>
                <a href="dashboard.php" class="btn btn-secondary">Tableau de bord</a>
            </p>

            <?php if (empty($books)): ?>
                <p class="no-books">Aucun livre. <a href="add_book.php">Ajouter le premier livre</a>.</p>
            <?php else: ?>
                <p class="text-muted"><?= count($books) ?> livre(s) au total. Chaque livre est affiché avec son image (ou une image par défaut si non renseignée).</p>
                <div class="admin-books-grid">
                    <?php foreach ($books as $book): ?>
                        <article class="admin-book-card card">
                            <div class="admin-book-cover">
                                <img src="<?= e(bookCoverUrl($book['cover_image'] ?? null, $book['title'])) ?>" alt="<?= e($book['title']) ?>"
                                     onerror="this.src='<?= e(PLACEHOLDER_COVER) ?>'; this.onerror=null;">
                            </div>
                            <div class="admin-book-info">
                                <h2 class="admin-book-title"><?= e($book['title']) ?></h2>
                                <p class="admin-book-author"><?= e($book['author']) ?></p>
                                <?php if (!empty($book['category_name'])): ?>
                                    <p class="admin-book-category"><span class="badge"><?= e($book['category_name']) ?></span></p>
                                <?php endif; ?>
                                <p class="admin-book-desc"><?= e(mb_substr($book['description'] ?? '', 0, 120)) ?><?= mb_strlen($book['description'] ?? '') > 120 ? '…' : '' ?></p>
                                <div class="admin-book-actions">
                                    <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn btn-small">Voir</a>
                                    <a href="edit_book.php?id=<?= (int)$book['id'] ?>" class="btn btn-small">Modifier</a>
                                    <a href="delete_book.php?id=<?= (int)$book['id'] ?>&from=admin" class="btn btn-small btn-danger" onclick="return confirm('Supprimer ce livre ?');">Supprimer</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
