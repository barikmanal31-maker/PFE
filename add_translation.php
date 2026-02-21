<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$bookId = (int)($_GET['book_id'] ?? 0);
if ($bookId <= 0) {
    header('Location: index.php');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT id, title, author FROM books WHERE id = ?');
$stmt->execute([$bookId]);
$book = $stmt->fetch();
if (!$book) {
    header('Location: index.php');
    exit;
}

$readingLanguages = getReadingLanguages();
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lang = trim($_POST['language_code'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if (!isset($readingLanguages[$lang])) {
        $error = 'Langue invalide.';
    } elseif ($title === '') {
        $error = 'Le titre de la traduction est requis.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM book_translations WHERE book_id = ? AND language_code = ?');
        $stmt->execute([$bookId, $lang]);
        if ($stmt->fetch()) {
            $error = 'Une traduction existe déjà pour cette langue. Modifiez-la ou supprimez-la d\'abord.';
        } else {
            $ins = $pdo->prepare('INSERT INTO book_translations (book_id, language_code, title, description, content) VALUES (?, ?, ?, ?, ?)');
            $ins->execute([$bookId, $lang, $title, $description ?: null, $content ?: null]);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une traduction - <?= e($book['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main class="main-content">
        <div class="container container-narrow">
            <p class="back-link"><a href="book.php?id=<?= $bookId ?>">&larr; Retour au livre</a></p>
            <h2>Ajouter une traduction</h2>
            <p class="text-muted">Livre : <strong><?= e($book['title']) ?></strong> — <?= e($book['author']) ?></p>

            <?php if ($success): ?>
                <p class="message message-success">Traduction ajoutée. <a href="book.php?id=<?= $bookId ?>">Voir le livre</a> (changez la langue de lecture pour la voir).</p>
            <?php else: ?>
                <?php if ($error): ?>
                    <p class="message message-error"><?= e($error) ?></p>
                <?php endif; ?>
                <form method="post" action="add_translation.php?book_id=<?= $bookId ?>" class="form-book">
                    <label for="language_code">Langue *</label>
                    <select id="language_code" name="language_code" required>
                        <?php foreach ($readingLanguages as $code => $name): ?>
                            <option value="<?= e($code) ?>"><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label for="title">Titre (dans cette langue) *</label>
                    <input type="text" id="title" name="title" required maxlength="255" value="<?= e($_POST['title'] ?? '') ?>">
                    <label for="description">Description (traduite)</label>
                    <textarea id="description" name="description" rows="3"><?= e($_POST['description'] ?? '') ?></textarea>
                    <label for="content">Contenu (texte traduit)</label>
                    <textarea id="content" name="content" rows="15"><?= e($_POST['content'] ?? '') ?></textarea>
                    <button type="submit" class="btn btn-primary">Ajouter la traduction</button>
                    <a href="book.php?id=<?= $bookId ?>" class="btn btn-secondary">Annuler</a>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
