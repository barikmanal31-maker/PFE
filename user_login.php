<?php
// Redirection vers la page de connexion unique (admin + utilisateur)
require_once __DIR__ . '/config.php';
$redirect = isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '';
header('Location: login.php' . $redirect);
exit;
