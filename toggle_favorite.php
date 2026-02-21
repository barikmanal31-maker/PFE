<?php
require_once __DIR__ . '/config.php';
requireUser();

$bookId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($bookId <= 0) {
    header('Location: index.php');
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
if (isFavorite($userId, $bookId)) {
    $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND book_id = ?')->execute([$userId, $bookId]);
} else {
    $pdo->prepare('INSERT INTO favorites (user_id, book_id) VALUES (?, ?)')->execute([$userId, $bookId]);
}

$redirect = $_GET['redirect'] ?? 'book.php?id=' . $bookId;
if (!preg_match('#^[a-z0-9_\.\?=&/-]+$#i', $redirect)) $redirect = 'index.php';
header('Location: ' . $redirect);
exit;
