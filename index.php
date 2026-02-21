<?php
require_once __DIR__ . '/config.php';

$pdo = getDb();
$search = trim($_GET['q'] ?? '');
$catFilter = trim($_GET['cat'] ?? '');
$sort = trim($_GET['sort'] ?? 'recent');

$sql = 'SELECT b.id, b.title, b.author, b.description, b.cover_image, b.created_at, b.category_id,
        c.name AS category_name, c.slug AS category_slug,
        (SELECT COALESCE(AVG(r.rating), 0) FROM ratings r WHERE r.book_id = b.id) AS avg_rating,
        (SELECT COUNT(*) FROM ratings r WHERE r.book_id = b.id) AS rating_count
        FROM books b
        LEFT JOIN categories c ON c.id = b.category_id
        WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (b.title LIKE ? OR b.author LIKE ?)';
    $term = '%' . $search . '%';
    $params[] = $term;
    $params[] = $term;
}
if ($catFilter !== '') {
    $sql .= ' AND c.slug = ?';
    $params[] = $catFilter;
}

switch ($sort) {
    case 'title':
        $sql .= ' ORDER BY b.title ASC';
        break;
    case 'rating':
        $sql .= ' ORDER BY avg_rating DESC, b.created_at DESC';
        break;
    case 'recent':
    default:
        $sql .= ' ORDER BY b.created_at DESC';
        break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque en ligne - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container">
            <section class="search-section">
                <form method="get" action="index.php" class="form-search">
                    <input type="search" name="q" placeholder="Rechercher par titre ou auteur…" value="<?= e($search) ?>" class="input-search">
                    <?php if ($catFilter): ?>
                        <input type="hidden" name="cat" value="<?= e($catFilter) ?>">
                    <?php endif; ?>
                    <select name="sort" class="input-sort">
                        <option value="recent" <?= $sort === 'recent' ? 'selected' : '' ?>>Plus récents</option>
                        <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>Par titre</option>
                        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Mieux notés</option>
                    </select>
                    <button type="submit" class="btn btn-search">Rechercher</button>
                </form>
            </section>

            <div class="filters-bar">
                <span class="filter-label">Catégorie :</span>
                <a href="index.php<?= $search ? '?q=' . urlencode($search) . '&' : '?' ?>sort=<?= e($sort) ?>" class="filter-chip <?= $catFilter === '' ? 'active' : '' ?>">Toutes</a>
                <?php foreach ($categories as $c): ?>
                    <a href="index.php?cat=<?= e($c['slug']) ?><?= $search ? '&q=' . urlencode($search) : '' ?>&sort=<?= e($sort) ?>" class="filter-chip <?= $catFilter === $c['slug'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
                <?php endforeach; ?>
            </div>

            <?php if ($search !== ''): ?>
                <p class="search-result-info">Résultats pour « <?= e($search) ?> » : <?= count($books) ?> livre(s).</p>
            <?php endif; ?>

            <section class="book-grid">
                <?php if (empty($books)): ?>
                    <p class="no-books">Aucun livre pour le moment.<?= isAdmin() ? ' <a href="add_book.php">Ajouter le premier livre</a>.' : '' ?></p>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <article class="book-card">
                            <div class="book-card-cover">
                                <img src="<?= e(bookCoverUrl($book['cover_image'] ?? null, $book['title'])) ?>" alt="<?= e($book['title']) ?>"
                                     onerror="this.src='<?= e(PLACEHOLDER_COVER) ?>'; this.onerror=null;">
                            </div>
                            <?php if (!empty($book['category_name'])): ?>
                                <a href="categories.php?cat=<?= e($book['category_slug']) ?>" class="book-card-category"><?= e($book['category_name']) ?></a>
                            <?php endif; ?>
                            <h2 class="book-card-title"><?= e($book['title']) ?></h2>
                            <p class="book-card-author"><?= e($book['author']) ?></p>
                            <?php if (!empty($book['rating_count']) && (int)$book['rating_count'] > 0): ?>
                                <p class="book-card-rating">
                                    <span class="rating-stars"><?= str_repeat('★', (int)round((float)$book['avg_rating'])) ?><?= str_repeat('☆', 5 - (int)round((float)$book['avg_rating'])) ?></span>
                                    <span class="rating-avg"><?= number_format((float)$book['avg_rating'], 1) ?></span>
                                    <span class="rating-count">(<?= (int)$book['rating_count'] ?> avis)</span>
                                </p>
                            <?php endif; ?>
                            <p class="book-card-desc"><?= e(mb_substr($book['description'] ?? '', 0, 200)) ?><?= mb_strlen($book['description'] ?? '') > 200 ? '…' : '' ?></p>
                            <a href="book.php?id=<?= (int)$book['id'] ?>" class="btn btn-read">Lire</a>
                            <?php if (isAdmin()): ?>
                                <div class="book-card-actions">
                                    <a href="edit_book.php?id=<?= (int)$book['id'] ?>" class="btn btn-small">Modifier</a>
                                    <a href="delete_book.php?id=<?= (int)$book['id'] ?>" class="btn btn-small btn-danger" onclick="return confirm('Supprimer ce livre ?');">Supprimer</a>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
