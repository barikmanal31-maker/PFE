<?php
require_once __DIR__ . '/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
$stmt->execute([$id]);
// Redirection : si l'admin vient de la gestion des livres, retour là
$from = trim($_GET['from'] ?? '');
if ($from === 'admin') {
    header('Location: admin_books.php');
} else {
    header('Location: index.php');
}
exit;
