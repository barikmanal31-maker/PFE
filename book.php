<?php
require_once __DIR__ . '/config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('
    SELECT b.id, b.title, b.author, b.description, b.content, b.cover_image, b.isbn, b.publisher, b.publication_year, b.pages_count, b.created_at, b.category_id,
    c.name AS category_name, c.slug AS category_slug
    FROM books b
    LEFT JOIN categories c ON c.id = b.category_id
    WHERE b.id = ?
');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    header('Location: index.php');
    exit;
}

// Langue de lecture : Français et English uniquement
$readingLanguages = getReadingLanguagesFrEn();
$requestedLang = trim($_GET['lang'] ?? $_SESSION['reading_lang'] ?? 'fr');
if (!isset($readingLanguages[$requestedLang])) $requestedLang = 'fr';
$_SESSION['reading_lang'] = $requestedLang;

$translation = getBookTranslation($id, $requestedLang);
$availableTranslations = getBookAvailableTranslations($id);
// Pour l'affichage : traduction si disponible et langue demandée, sinon livre original (fr)
$displayTitle = $book['title'];
$displayDescription = (string) ($book['description'] ?? '');
$displayContent = (string) ($book['content'] ?? '');
if ($translation) {
    $displayTitle = $translation['title'];
    if (isset($translation['description']) && $translation['description'] !== '') $displayDescription = $translation['description'];
    if (isset($translation['content']) && $translation['content'] !== '') $displayContent = $translation['content'];
}

$avgRating = getBookAverageRating($id);
$ratingCount = getBookRatingCount($id);
$userRating = isUser() ? getUserRating($id, (int)$_SESSION['user_id']) : null;
$isFav = isUser() && isFavorite((int)$_SESSION['user_id'], $id);

// Soumission d'un commentaire
$commentError = '';
$commentSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $currentUser = getCurrentUser();
    $username = isUser() && $currentUser ? $currentUser['username'] : trim($_POST['username'] ?? '');
    $rUsername = isUser() ? ['ok' => true, 'value' => $username] : validateCommentUsername($_POST['username'] ?? '');
    $rComment = validateCommentText($_POST['comment'] ?? '');
    if ($rUsername['ok'] && $rComment['ok']) {
        $userId = isUser() ? (int)$_SESSION['user_id'] : null;
        $ins = $pdo->prepare('INSERT INTO comments (book_id, user_id, username, comment) VALUES (?, ?, ?, ?)');
        $ins->execute([$id, $userId, $rUsername['value'], $rComment['value']]);
        $commentSuccess = true;
        $_POST['username'] = '';
        $_POST['comment'] = '';
    } else {
        $commentError = $rUsername['msg'] ?? $rComment['msg'];
    }
}

// Suppression d'un commentaire (admin)
if (isAdmin() && isset($_POST['delete_comment'])) {
    $cid = (int)($_POST['delete_comment'] ?? 0);
    if ($cid > 0) {
        $del = $pdo->prepare('DELETE FROM comments WHERE id = ? AND book_id = ?');
        $del->execute([$cid, $id]);
    }
    header('Location: book.php?id=' . $id);
    exit;
}

// Liste des commentaires
$stmtComments = $pdo->prepare('SELECT id, user_id, username, comment, created_at FROM comments WHERE book_id = ? ORDER BY created_at DESC');
$stmtComments->execute([$id]);
$comments = $stmtComments->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($displayTitle) ?> - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content page-book">
        <div class="container">
            <p class="back-link"><a href="index.php">&larr; Retour à la liste</a></p>

            <article class="book-read">
                <div class="book-read-cover">
                    <img src="<?= e(bookCoverUrl($book['cover_image'] ?? null, $book['title'])) ?>" alt="<?= e($displayTitle) ?>"
                         onerror="this.src='<?= e(PLACEHOLDER_COVER) ?>'; this.onerror=null;">
                </div>
                <header class="book-read-header">
                    <div class="book-lang-selector">
                        <label for="book-lang">Langue de lecture :</label>
                        <select id="book-lang" onchange="window.location.href='book.php?id=<?= $id ?>&lang='+this.value">
                            <option value="fr" <?= $requestedLang === 'fr' ? 'selected' : '' ?>>Français</option>
                            <?php foreach ($availableTranslations as $tCode): if ($tCode === 'fr') continue; ?>
                                <option value="<?= e($tCode) ?>" <?= $requestedLang === $tCode ? 'selected' : '' ?>><?= e($readingLanguages[$tCode] ?? $tCode) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (!empty($book['category_name'])): ?>
                        <a href="categories.php?cat=<?= e($book['category_slug']) ?>" class="book-read-category"><?= e($book['category_name']) ?></a>
                    <?php endif; ?>
                    <h1 class="book-read-title"><?= e($displayTitle) ?></h1>
                    <p class="book-read-author"><?= e($book['author']) ?></p>
                    <?php if (!empty($book['publisher']) || !empty($book['publication_year'])): ?>
                        <p class="book-read-meta text-muted">
                            <?= e($book['publisher'] ?? '') ?><?= $book['publisher'] && $book['publication_year'] ? ' · ' : '' ?><?= $book['publication_year'] ? (int)$book['publication_year'] : '' ?>
                            <?= !empty($book['pages_count']) ? ' · ' . (int)$book['pages_count'] . ' pages' : '' ?>
                        </p>
                    <?php endif; ?>
                    <div class="book-read-actions">
                        <?php if (isUser()): ?>
                            <a href="toggle_favorite.php?id=<?= $id ?>&redirect=<?= urlencode('book.php?id=' . $id) ?>" class="btn btn-small <?= $isFav ? 'btn-fav-active' : '' ?>"><?= $isFav ? '♥ Favori' : '♡ Ajouter aux favoris' ?></a>
                        <?php endif; ?>
                        <?php if (isAdmin()): ?>
                            <a href="add_translation.php?book_id=<?= $id ?>" class="btn btn-small">+ Ajouter une traduction</a>
                        <?php endif; ?>
                    </div>
                </header>

                <div id="rating" class="book-rating-block">
                    <h3>Note</h3>
                    <?php if ($ratingCount > 0): ?>
                        <p class="rating-summary">
                            <span class="rating-stars rating-stars-lg"><?= str_repeat('★', (int)round($avgRating)) ?><?= str_repeat('☆', 5 - (int)round($avgRating)) ?></span>
                            <strong><?= number_format($avgRating, 1) ?></strong> (<?= $ratingCount ?> avis)
                        </p>
                    <?php endif; ?>
                    <?php if (isUser()): ?>
                        <form method="post" action="rate_book.php" class="form-rating">
                            <input type="hidden" name="book_id" value="<?= $id ?>">
                            <label>Votre note :</label>
                            <select name="rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?= $i ?>" <?= $userRating === $i ? 'selected' : '' ?>><?= $i ?> ★</option>
                                <?php endfor; ?>
                            </select>
                            <button type="submit" class="btn btn-small">Noter</button>
                        </form>
                    <?php else: ?>
                        <p class="text-muted"><a href="login.php?redirect=<?= urlencode('book.php?id=' . $id) ?>">Connectez-vous</a> pour noter ce livre.</p>
                    <?php endif; ?>
                </div>

                <div class="book-read-content">
                    <?= nl2br(e($displayContent)) ?>
                </div>
            </article>

            <section class="comments-section" id="comments">
                <h2>Commentaires et avis</h2>
                <?php if ($commentSuccess): ?>
                    <p class="message message-success">Votre commentaire a été publié.</p>
                <?php endif; ?>
                <?php if ($commentError): ?>
                    <p class="message message-error"><?= e($commentError) ?></p>
                <?php endif; ?>

                <form method="post" action="book.php?id=<?= $id ?>#comments" class="form-comment">
                    <input type="hidden" name="add_comment" value="1">
                    <?php if (!isUser()): ?>
                        <label for="username">Votre nom</label>
                        <input type="text" id="username" name="username" required maxlength="100" value="<?= e($_POST['username'] ?? '') ?>">
                    <?php endif; ?>
                    <label for="comment">Votre avis ou commentaire</label>
                    <textarea id="comment" name="comment" rows="4" required></textarea>
                    <button type="submit" class="btn btn-primary">Publier</button>
                </form>

                <div class="comments-list">
                    <?php if (empty($comments)): ?>
                        <p class="no-comments">Aucun commentaire pour l'instant. Soyez le premier à donner votre avis.</p>
                    <?php else: ?>
                        <?php foreach ($comments as $c): ?>
                            <div class="comment-item">
                                <p class="comment-meta"><strong><?= e($c['username']) ?></strong> · <?= date('d/m/Y à H:i', strtotime($c['created_at'])) ?></p>
                                <p class="comment-text"><?= nl2br(e($c['comment'])) ?></p>
                                <?php if (isAdmin()): ?>
                                    <form method="post" action="book.php?id=<?= $id ?>#comments" class="comment-delete-form" onsubmit="return confirm('Supprimer ce commentaire ?');">
                                        <input type="hidden" name="delete_comment" value="<?= (int)$c['id'] ?>">
                                        <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
