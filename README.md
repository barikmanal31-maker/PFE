# Bibliothèque en ligne

Site web complet de lecture de livres en ligne : catalogue par catégories, notes et avis, favoris, espace lecteur et administration (PHP, MySQL, HTML, CSS).

## Prérequis

- PHP 7.4 ou 8.x
- MySQL ou MariaDB
- Serveur web (Apache/Nginx) ou **XAMPP** / WAMP

## Installation

1. **Copier** les fichiers du projet dans le répertoire de votre serveur web (ex. `htdocs/PFE` sous XAMPP).

2. **Créer la base de données**
   - Ouvrir **phpMyAdmin** (http://localhost/phpmyadmin) ou la ligne de commande MySQL.
   - **Important :** pour une installation propre, supprimez la base `livres_db` si elle existe, puis exécutez tout le script **`database.sql`**.  
   - Le script crée les tables : `categories`, `books`, `users`, `comments`, `ratings`, `favorites`, `admin_users`, et insère des données de démonstration (catégories, livres, un utilisateur et un admin).

3. **Configurer la connexion** dans **`config.php`** :
   - `DB_HOST` : souvent `localhost`
   - `DB_NAME` : `livres_db`
   - `DB_USER` : votre utilisateur MySQL (souvent `root` sous XAMPP)
   - `DB_PASS` : mot de passe MySQL (souvent vide sous XAMPP)

4. **Plus de livres (optionnel)**  
   Exécutez **`data_books.sql`** après `database.sql` pour ajouter une trentaine de livres réels avec couvertures (Open Library), répartis dans toutes les catégories.

5. **Comptes par défaut**
   - **Admin** : `login.php` → identifiant **admin**, mot de passe **password** (à changer en production).
   - **Lecteur démo** : `user_login.php` → email **demo@bibliotheque.fr**, mot de passe **password**.

## Utilisation

### Côté public

- **Accueil** (`index.php`) : liste des livres avec recherche, filtre par catégorie, tri (récent, titre, mieux notés), notes et couvertures.
- **Catégories** (`categories.php`) : parcourir les genres (Roman, Science-fiction, Histoire, etc.).
- **Fiche livre** (`book.php`) : **choix de la langue de lecture** (Français, English, etc. si une traduction existe), catégorie, éditeur/année, note moyenne, formulaire pour noter (si connecté), ajout aux favoris (si connecté), commentaires.
- **Thème** : bouton **clair / sombre** dans la barre de navigation (préférence enregistrée dans le navigateur).
- **Inscription** (`register.php`) et **Connexion** (`user_login.php`) : compte lecteur pour noter, commenter et gérer les favoris.
- **Mon profil** (`profile.php`) : favoris, notes et commentaires de l’utilisateur connecté.

### Côté administration

- **Connexion admin** (`login.php`) → redirection vers le **Tableau de bord** (`dashboard.php`) : statistiques (livres, utilisateurs, commentaires, notes), derniers commentaires et derniers livres.
- **Ajouter un livre** (`add_book.php`) : titre, auteur, catégorie, description, ISBN, éditeur, année, pages, URL couverture, contenu.
- **Modifier / Supprimer** : depuis la liste ou la fiche livre, ou via `edit_book.php?id=XX` et `delete_book.php?id=XX`.
- **Traductions** : depuis la fiche livre (admin), lien « + Ajouter une traduction » → `add_translation.php?book_id=XX` pour ajouter le titre, la description et le contenu dans une autre langue (EN, AR, ES, DE). Les lecteurs peuvent ensuite choisir la langue de lecture sur la page du livre.
- **Commentaires** : suppression possible depuis la fiche livre (admin).

## Base de données (structure riche)

| Table         | Rôle |
|---------------|------|
| `categories`  | Genres (Roman, SF, Histoire, etc.) |
| `books`       | Livres (titre, auteur, catégorie, ISBN, éditeur, année, pages, couverture, contenu) |
| `users`       | Lecteurs (email, pseudo, mot de passe, nom) |
| `comments`    | Commentaires (livre, utilisateur ou anonyme, texte) |
| `ratings`     | Notes de 1 à 5 (livre, utilisateur) |
| `favorites`  | Favoris (utilisateur, livre) |
| `book_translations` | Traductions (book_id, language_code, title, description, content) |
| `admin_users`| Comptes administrateurs |

## Fichiers principaux

| Fichier            | Rôle |
|--------------------|------|
| `config.php`       | Connexion BDD, fonctions (catégories, utilisateurs, notes, favoris), sécurité |
| `index.php`        | Accueil, liste livres, recherche, filtres, tri |
| `categories.php`   | Liste des catégories et livres par catégorie |
| `book.php`         | Lecture, note, favoris, commentaires |
| `register.php`     | Inscription lecteur |
| `user_login.php`   | Connexion lecteur |
| `user_logout.php`  | Déconnexion lecteur |
| `profile.php`      | Profil : favoris, notes, commentaires |
| `toggle_favorite.php` | Ajout / retrait favori |
| `rate_book.php`    | Enregistrement d’une note |
| `add_translation.php` | Ajout d'une traduction (admin) |
| `data_books.sql`   | Livres supplémentaires avec couvertures (optionnel) |
| `login.php`        | Connexion administrateur |
| `logout.php`       | Déconnexion admin |
| `dashboard.php`    | Tableau de bord admin |
| `add_book.php`     | Ajout d’un livre (admin) |
| `edit_book.php`    | Modification d’un livre (admin) |
| `delete_book.php`  | Suppression d’un livre (admin) |
| `style.css`        | Styles du site |
| `database.sql`     | Script de création et données initiales |
| `includes/header.php` / `footer.php` | En-tête et pied de page communs |

## Sécurité

- Requêtes SQL avec **requêtes préparées PDO**.
- Affichage avec **htmlspecialchars** (limitation XSS).
- Mots de passe hashés avec **password_hash** (PHP).
- Pages admin protégées par **session** ; pages profil/favoris/notes par **session utilisateur**.

## Licence

Projet à usage éducatif / PFE.
