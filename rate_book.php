<?php
require_once __DIR__ . '/config.php';
requireUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$bookId = (int)($_POST['book_id'] ?? 0);
$rating = (int)($_POST['rating'] ?? 0);
if ($bookId <= 0 || $rating < 1 || $rating > 5) {
    header('Location: book.php?id=' . $bookId);
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT id FROM books WHERE id = ?');
$stmt->execute([$bookId]);
if (!$stmt->fetch()) {
    header('Location: index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$ins = $pdo->prepare('INSERT INTO ratings (book_id, user_id, rating) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating)');
$ins->execute([$bookId, $userId, $rating]);

header('Location: book.php?id=' . $bookId . '#rating');
exit;
