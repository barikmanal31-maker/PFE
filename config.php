<?php
/**
 * Configuration et fonctions communes - Bibliothèque en ligne
 * Sécurité : échappement XSS, requêtes préparées, authentification admin
 */

session_start();

// Configuration base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'livres_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Image par défaut quand un livre n'a pas de couverture (SVG léger)
define('PLACEHOLDER_COVER', 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="300" viewBox="0 0 200 300"%3E%3Crect fill="%23e0dcd4" width="200" height="300"/%3E%3Ctext fill="%236b6560" font-family="Georgia,serif" font-size="48" x="50%25" y="50%25" text-anchor="middle" dy=".3em"%3ELivre%3C/text%3E%3C/svg%3E');

// Connexion PDO avec requêtes préparées (protection injection SQL)
function getDb(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Erreur de connexion à la base de données. Vérifiez config.php et que MySQL est démarré.');
        }
    }
    return $pdo;
}

// Échappement HTML pour éviter XSS
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Vérifier si l'utilisateur est connecté en tant qu'admin
function isAdmin(): bool {
    return !empty($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true;
}

// Rediriger vers la page de login si non admin
function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

// Validation côté serveur : titre livre
function validateTitle(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => 'Le titre est requis.'];
    if (mb_strlen($v) > 255) return ['ok' => false, 'msg' => 'Le titre est trop long.'];
    return ['ok' => true, 'value' => $v];
}

// Validation : auteur
function validateAuthor(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => "L'auteur est requis."];
    if (mb_strlen($v) > 255) return ['ok' => false, 'msg' => "L'auteur est trop long."];
    return ['ok' => true, 'value' => $v];
}

// Validation : description (optionnelle)
function validateDescription(string $v): array {
    return ['ok' => true, 'value' => trim($v)];
}

// Validation : contenu
function validateContent(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => 'Le contenu du livre est requis.'];
    return ['ok' => true, 'value' => $v];
}

// Validation : username commentaire
function validateCommentUsername(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => 'Le nom est requis.'];
    if (mb_strlen($v) > 100) return ['ok' => false, 'msg' => 'Le nom est trop long.'];
    return ['ok' => true, 'value' => $v];
}

// Validation : texte commentaire
function validateCommentText(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => 'Le commentaire ne peut pas être vide.'];
    return ['ok' => true, 'value' => $v];
}

// --------------------------------------------
// Catégories
// --------------------------------------------
function getCategories(): array {
    $pdo = getDb();
    $stmt = $pdo->query('SELECT id, name, slug, description FROM categories ORDER BY name');
    return $stmt->fetchAll();
}

function getCategoryBySlug(string $slug): ?array {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, name, slug, description FROM categories WHERE slug = ?');
    $stmt->execute([$slug]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getCategoryById(int $id): ?array {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, name, slug, description FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

// --------------------------------------------
// Utilisateur (lecteur) connecté
// --------------------------------------------
function isUser(): bool {
    return !empty($_SESSION['user_id']);
}

function getCurrentUser(): ?array {
    if (!isUser()) return null;
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, email, username, full_name, avatar FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function requireUser(): void {
    if (!isUser()) {
        header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

// --------------------------------------------
// Notes (ratings)
// --------------------------------------------
function getBookAverageRating(int $bookId): ?float {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT COALESCE(AVG(rating), 0) FROM ratings WHERE book_id = ?');
    $stmt->execute([$bookId]);
    $avg = $stmt->fetchColumn();
    return $avg !== null ? (float) round($avg, 1) : null;
}

function getBookRatingCount(int $bookId): int {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM ratings WHERE book_id = ?');
    $stmt->execute([$bookId]);
    return (int) $stmt->fetchColumn();
}

function getUserRating(int $bookId, int $userId): ?int {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT rating FROM ratings WHERE book_id = ? AND user_id = ?');
    $stmt->execute([$bookId, $userId]);
    $r = $stmt->fetchColumn();
    return $r !== false ? (int) $r : null;
}

// --------------------------------------------
// Favoris
// --------------------------------------------
function isFavorite(int $userId, int $bookId): bool {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND book_id = ?');
    $stmt->execute([$userId, $bookId]);
    return (bool) $stmt->fetch();
}

// --------------------------------------------
// Langues et traductions
// --------------------------------------------
function getReadingLanguages(): array {
    return [
        'fr' => 'Français',
        'en' => 'English',
        'ar' => 'العربية',
        'es' => 'Español',
        'de' => 'Deutsch',
    ];
}

/** Langues proposées pour la lecture (FR + EN uniquement sur le sélecteur livre si souhaité) */
function getReadingLanguagesFrEn(): array {
    return ['fr' => 'Français', 'en' => 'English'];
}

/** URL de couverture à afficher (livre ou placeholder) */
function bookCoverUrl(?string $coverImage, string $title = ''): string {
    if ($coverImage !== null && trim($coverImage) !== '') return $coverImage;
    return PLACEHOLDER_COVER;
}

function getBookTranslation(int $bookId, string $languageCode): ?array {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, book_id, language_code, title, description, content FROM book_translations WHERE book_id = ? AND language_code = ?');
    $stmt->execute([$bookId, $languageCode]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getBookAvailableTranslations(int $bookId): array {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT language_code FROM book_translations WHERE book_id = ? ORDER BY language_code');
    $stmt->execute([$bookId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// --------------------------------------------
// Validation email / inscription
// --------------------------------------------
function validateEmail(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => 'L\'email est requis.'];
    if (!filter_var($v, FILTER_VALIDATE_EMAIL)) return ['ok' => false, 'msg' => 'Email invalide.'];
    if (mb_strlen($v) > 255) return ['ok' => false, 'msg' => 'Email trop long.'];
    return ['ok' => true, 'value' => $v];
}

function validateUsername(string $v): array {
    $v = trim($v);
    if ($v === '') return ['ok' => false, 'msg' => 'Le pseudo est requis.'];
    if (mb_strlen($v) < 3) return ['ok' => false, 'msg' => 'Le pseudo doit faire au moins 3 caractères.'];
    if (mb_strlen($v) > 100) return ['ok' => false, 'msg' => 'Le pseudo est trop long.'];
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $v)) return ['ok' => false, 'msg' => 'Le pseudo ne peut contenir que lettres, chiffres, _ et -.'];
    return ['ok' => true, 'value' => $v];
}

function validatePassword(string $v): array {
    if (strlen($v) < 6) return ['ok' => false, 'msg' => 'Le mot de passe doit faire au moins 6 caractères.'];
    return ['ok' => true, 'value' => $v];
}
