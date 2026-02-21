<?php
require_once __DIR__ . '/config.php';

// Déjà connecté (admin ou utilisateur) -> redirection
if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}
if (isUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
$redirect = trim($_GET['redirect'] ?? 'index.php');
if (!preg_match('#^[a-z0-9_\.\?=&/-]+$#i', $redirect)) $redirect = 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $pdo = getDb();

        // 1) Essai connexion administrateur (identifiant = username admin)
        $stmt = $pdo->prepare('SELECT id, password_hash FROM admin_users WHERE username = ?');
        $stmt->execute([$login]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_id'] = (int) $admin['id'];
            header('Location: dashboard.php');
            exit;
        }

        // 2) Essai connexion utilisateur (identifiant = email ou pseudo)
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE email = ? OR username = ?');
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['username'];
            header('Location: ' . $redirect);
            exit;
        }

        $error = 'Identifiants incorrects. Vérifiez votre identifiant et mot de passe.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Bibliothèque en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="page-auth">
    <div class="auth-box">
        <h1>Connexion</h1>
        <p class="auth-subtitle">Espace unique : connectez-vous en tant qu’<strong>administrateur</strong> (identifiant admin) ou <strong>lecteur</strong> (email ou pseudo).</p>
        <?php if ($error): ?>
            <p class="message message-error"><?= e($error) ?></p>
        <?php endif; ?>
        <form method="post" action="login.php<?= $redirect !== 'index.php' ? '?redirect=' . e($redirect) : '' ?>" class="form-auth">
            <label for="login">Identifiant (admin : pseudo / lecteur : email ou pseudo)</label>
            <input type="text" id="login" name="login" required autofocus
                   placeholder="admin ou demo@bibliotheque.fr ou demo"
                   value="<?= e($_POST['login'] ?? '') ?>">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <p class="auth-footer">
            <a href="register.php">Créer un compte lecteur</a> · <a href="index.php">Accueil</a>
        </p>
    </div>
</body>
</html>
