<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT id, title, author, description, content, category_id, isbn, publisher, publication_year, pages_count, cover_image FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;
$title = $book['title'];
$author = $book['author'];
$description = $book['description'] ?? '';
$content = $book['content'] ?? '';
$category_id = $book['category_id'] ?? '';
$isbn = $book['isbn'] ?? '';
$publisher = $book['publisher'] ?? '';
$publication_year = $book['publication_year'] ?? '';
$pages_count = $book['pages_count'] ?? '';
$cover_image = $book['cover_image'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rTitle = validateTitle($_POST['title'] ?? '');
    $rAuthor = validateAuthor($_POST['author'] ?? '');
    $rDesc = validateDescription($_POST['description'] ?? '');
    $rContent = validateContent($_POST['content'] ?? '');
    $category_id = trim($_POST['category_id'] ?? '') !== '' ? (int)$_POST['category_id'] : null;
    $isbn = trim($_POST['isbn'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $publication_year = trim($_POST['publication_year'] ?? '') !== '' ? (int)$_POST['publication_year'] : null;
    $pages_count = trim($_POST['pages_count'] ?? '') !== '' ? (int)$_POST['pages_count'] : null;
    $cover_image = trim($_POST['cover_image'] ?? '');

    if (!$rTitle['ok']) $error = $rTitle['msg'];
    elseif (!$rAuthor['ok']) $error = $rAuthor['msg'];
    elseif (!$rContent['ok']) $error = $rContent['msg'];
    else {
        $up = $pdo->prepare('UPDATE books SET title = ?, author = ?, description = ?, content = ?, category_id = ?, isbn = ?, publisher = ?, publication_year = ?, pages_count = ?, cover_image = ? WHERE id = ?');
        $up->execute([
            $rTitle['value'], $rAuthor['value'], $rDesc['value'], $rContent['value'],
            $category_id, $isbn ?: null, $publisher ?: null, $publication_year, $pages_count, $cover_image ?: null, $id
        ]);
        $success = true;
        $title = $rTitle['value'];
        $author = $rAuthor['value'];
        $description = $rDesc['value'];
        $content = $rContent['value'];
    }

    if (!$success && $error === '') {
        $title = $_POST['title'] ?? '';
        $author = $_POST['author'] ?? '';
        $description = $_POST['description'] ?? '';
        $content = $_POST['content'] ?? '';
        $isbn = $_POST['isbn'] ?? '';
        $publisher = $_POST['publisher'] ?? '';
        $cover_image = $_POST['cover_image'] ?? '';
        $publication_year = $_POST['publication_year'] ?? '';
        $pages_count = $_POST['pages_count'] ?? '';
    }
}

$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le livre - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container container-narrow">
            <h2>Modifier le livre</h2>
            <?php if ($success): ?>
                <p class="message message-success">Le livre a été mis à jour. <a href="book.php?id=<?= $id ?>">Voir le livre</a> · <a href="admin_books.php">Gérer les livres</a>.</p>
            <?php else: ?>
                <?php if ($error): ?>
                    <p class="message message-error"><?= e($error) ?></p>
                <?php endif; ?>
                <form method="post" action="edit_book.php?id=<?= $id ?>" class="form-book">
                    <label for="title">Titre *</label>
                    <input type="text" id="title" name="title" required maxlength="255" value="<?= e($title) ?>">
                    <label for="author">Auteur *</label>
                    <input type="text" id="author" name="author" required maxlength="255" value="<?= e($author) ?>">
                    <label for="category_id">Catégorie</label>
                    <select id="category_id" name="category_id">
                        <option value="">— Choisir —</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= (string)$category_id === (string)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="description">Description courte</label>
                    <textarea id="description" name="description" rows="3"><?= e($description) ?></textarea>
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn" maxlength="20" value="<?= e($isbn) ?>">
                    <label for="publisher">Éditeur</label>
                    <input type="text" id="publisher" name="publisher" maxlength="255" value="<?= e($publisher) ?>">
                    <label for="publication_year">Année de publication</label>
                    <input type="number" id="publication_year" name="publication_year" min="1000" max="2100" value="<?= e($publication_year) ?>">
                    <label for="pages_count">Nombre de pages</label>
                    <input type="number" id="pages_count" name="pages_count" min="1" value="<?= e($pages_count) ?>">
                    <label for="cover_image">Image du livre (URL de la couverture)</label>
                    <input type="url" id="cover_image" name="cover_image" value="<?= e($cover_image) ?>" placeholder="https://covers.openlibrary.org/b/isbn/ISBN-M.jpg">
                    <span class="form-hint">Chaque livre s'affiche avec une image. Laissez vide pour l’image par défaut.</span>
                    <label for="content">Contenu complet du livre *</label>
                    <textarea id="content" name="content" rows="15" required><?= e($content) ?></textarea>
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    <a href="admin_books.php" class="btn btn-secondary">Annuler</a>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
