<?php
require_once __DIR__ . '/config.php';

$categories = getCategories();
$slug = trim($_GET['cat'] ?? '');
$category = null;
$books = [];

if ($slug !== '') {
    $category = getCategoryBySlug($slug);
    if ($category) {
        $pdo = getDb();
        $stmt = $pdo->prepare('
            SELECT b.id, b.title, b.author, b.description, b.cover_image, b.created_at
            FROM books b
            WHERE b.category_id = ?
            ORDER BY b.created_at DESC
        ');
        $stmt->execute([$category['id']]);
        $books = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $category ? e($category['name']) . ' - ' : '' ?>Catégories - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <h1>Catégories</h1>

            <?php if (!$category): ?>
                <div class="categories-grid">
                    <?php foreach ($categories as $cat): ?>
                        <a href="categories.php?cat=<?= e($cat['slug']) ?>" class="category-card card">
                            <h2 class="category-name"><?= e($cat['name']) ?></h2>
                            <?php if (!empty($cat['description'])): ?>
                                <p class="category-desc"><?= e(mb_substr($cat['description'], 0, 120)) ?><?= mb_strlen($cat['description']) > 120 ? '…' : '' ?></p>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="back-link"><a href="categories.php">&larr; Toutes les catégories</a></p>
                <h2><?= e($category['name']) ?></h2>
                <?php if (!empty($category['description'])): ?>
                    <p class="category-desc text-muted"><?= e($category['description']) ?></p>
                <?php endif; ?>

                <?php if (empty($books)): ?>
                    <p class="no-books">Aucun livre dans cette catégorie.</p>
                <?php else: ?>
                    <section class="book-grid">
                        <?php foreach ($books as $book): ?>
                            <?php
                            $avgRating = getBookAverageRating((int)$book['id']);
                            $ratingCount = getBookRatingCount((int)$book['id']);
                            ?>
                            <article class="book-card">
                                <div class="book-card-cover">
                                    <img src="<?= e(bookCoverUrl($book['cover_image'] ?? null, $book['title'])) ?>" alt="<?= e($book['title']) ?>"
                                         onerror="this.src='<?= e(PLACEHOLDER_COVER) ?>'; this.onerror=null;">
                                </div>
                                <h2 class="book-card-title"><?= e($book['title']) ?></h2>
                                <p class="book-card-author"><?= e($book['author']) ?></p>
                                <?php if ($avgRating !== null): ?>
                                    <p class="book-card-rating">
                                        <span class="rating-stars"><?= str_repeat('★', (int)round($avgRating)) ?><?= str_repeat('☆', 5 - (int)round($avgRating)) ?></span>
                                        <span class="rating-avg"><?= number_format($avgRating, 1) ?></span>
                                        <span class="rating-count">(<?= $ratingCount ?> avis)</span>
                                    </p>
                                <?php endif; ?>
                                <p class="book-card-desc"><?= e(mb_substr($book['description'] ?? '', 0, 150)) ?><?= mb_strlen($book['description'] ?? '') > 150 ? '…' : '' ?></p>
                                <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn btn-read">Lire</a>
                            </article>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
