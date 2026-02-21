<?php
require_once __DIR__ . '/config.php';

if (isUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = false;
$email = $username = $full_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rEmail = validateEmail($_POST['email'] ?? '');
    $rUsername = validateUsername($_POST['username'] ?? '');
    $rPassword = validatePassword($_POST['password'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');

    if (!$rEmail['ok']) {
        $error = $rEmail['msg'];
    } elseif (!$rUsername['ok']) {
        $error = $rUsername['msg'];
    } elseif (!$rPassword['ok']) {
        $error = $rPassword['msg'];
    } else {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
        $stmt->execute([$rEmail['value'], $rUsername['value']]);
        if ($stmt->fetch()) {
            $error = 'Un compte existe déjà avec cet email ou ce pseudo.';
        } else {
            $hash = password_hash($rPassword['value'], PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (email, username, password_hash, full_name) VALUES (?, ?, ?, ?)');
            $ins->execute([$rEmail['value'], $rUsername['value'], $hash, $full_name ?: null]);
            $success = true;
        }
    }

    if (!$success && $error === '') {
        $email = $_POST['email'] ?? '';
        $username = $_POST['username'] ?? '';
        $full_name = $_POST['full_name'] ?? '';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-auth">
    <div class="auth-box">
        <h1>Créer un compte</h1>
        <p class="auth-subtitle">Rejoignez la bibliothèque pour noter les livres, commenter et sauvegarder vos favoris.</p>
        <?php if ($success): ?>
            <p class="message message-success">Compte créé. <a href="login.php">Se connecter</a></p>
        <?php else: ?>
            <?php if ($error): ?>
                <p class="message message-error"><?= e($error) ?></p>
            <?php endif; ?>
            <form method="post" action="register.php" class="form-auth">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required value="<?= e($email) ?>">
                <label for="username">Pseudo *</label>
                <input type="text" id="username" name="username" required minlength="3" maxlength="100" value="<?= e($username) ?>" placeholder="Lettres, chiffres, _ et -">
                <label for="full_name">Nom complet (optionnel)</label>
                <input type="text" id="full_name" name="full_name" value="<?= e($full_name) ?>">
                <label for="password">Mot de passe * (min. 6 caractères)</label>
                <input type="password" id="password" name="password" required minlength="6">
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>
        <?php endif; ?>
        <p class="auth-footer"><a href="login.php">Déjà un compte ? Se connecter</a> · <a href="index.php">Accueil</a></p>
    </div>
</body>
</html>
