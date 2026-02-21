-- ============================================
-- Bibliothèque en ligne - Base de données riche
-- Exécuter ce script dans MySQL (phpMyAdmin ou ligne de commande)
-- Pour installation propre : supprimez la base livres_db puis exécutez tout le script.
-- ============================================

CREATE DATABASE IF NOT EXISTS livres_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livres_db;

-- Suppression des anciennes tables (ordre selon clés étrangères) pour recréer avec la structure enrichie
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS ratings;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS book_translations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- --------------------------------------------
-- Catégories / Genres
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Livres (enrichi)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    description TEXT,
    content LONGTEXT,
    category_id INT NULL,
    isbn VARCHAR(20) NULL,
    publisher VARCHAR(255) NULL,
    publication_year INT NULL,
    pages_count INT NULL,
    language VARCHAR(10) DEFAULT 'fr',
    cover_image VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_category (category_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Traductions des livres (multi-langue)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS book_translations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    language_code VARCHAR(10) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    content LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_book_lang (book_id, language_code),
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_book_lang (book_id, language_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Utilisateurs (lecteurs)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(200) NULL,
    avatar VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Commentaires (avec user_id optionnel)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NULL,
    username VARCHAR(100) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_book_id (book_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Notes / Évaluations (1 à 5 étoiles)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_book_user (book_id, user_id),
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_book_id (book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Favoris (liste de lecture)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_book (user_id, book_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Administrateurs
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Données initiales : Catégories
-- --------------------------------------------
INSERT INTO categories (name, slug, description) VALUES
('Roman', 'roman', 'Romans classiques et contemporains'),
('Science-fiction', 'science-fiction', 'Science-fiction et fantasy'),
('Histoire', 'histoire', 'Ouvrages historiques et biographies'),
('Développement personnel', 'developpement-personnel', 'Motivation et bien-être'),
('Polar / Thriller', 'polar-thriller', 'Suspense et enquêtes'),
('Jeunesse', 'jeunesse', 'Livres pour enfants et adolescents'),
('Poésie', 'poesie', 'Recueils de poésie')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- --------------------------------------------
-- Données initiales : Admin (admin / password)
-- --------------------------------------------
INSERT INTO admin_users (username, password_hash) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username = username;

-- --------------------------------------------
-- Livres : exécutez data_books.sql après ce script pour insérer
-- les livres réels avec couvertures et une traduction exemple.
-- (Les 6 lignes suivantes sont des livres minimaux si vous n'exécutez pas data_books.sql)
-- --------------------------------------------
INSERT INTO books (title, author, description, content, category_id, publisher, publication_year, pages_count, language, cover_image) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un aviateur rencontre un petit prince venu d''une autre planète. Conte poétique et philosophique pour tous les âges.', 'Chapitre I\nLorsque j’avais six ans j’ai vu, une fois, une magnifique image dans un livre sur la forêt vierge qui s’appelait « Histoires vécues ». Ça représentait un serpent boa qui avalait un fauve. Voilà la copie du dessin.\n\nOn disait dans le livre : « Le serpent boa avale sa proie tout entière, sans la mâcher. Ensuite il ne peut plus bouger et il dort pendant les six mois de sa digestion. »\n\nJ’ai alors beaucoup réfléchi sur les aventures de la jungle et, à mon tour, j’ai réussi, avec un crayon de couleur, à tracer mon premier dessin. C’était mon dessin numéro 1. Il était comme ça.\n\nJ’ai montré mon chef-d’œuvre aux grandes personnes et je leur ai demandé si mon dessin leur faisait peur.\n\nElles m’ont répondu : « Pourquoi un chapeau ferait-il peur ? »\n\nMon dessin ne représentait pas un chapeau. Il représentait un serpent boa qui digérait un éléphant. J’ai alors dessiné l’intérieur du serpent boa afin que les grandes personnes puissent comprendre. Elles ont toujours besoin d’explications.', 1, 'Gallimard', 1943, 96, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070612758-M.jpg'),
('1984', 'George Orwell', 'Dans un monde totalitaire, Winston Smith tente de résister à Big Brother. Dystopie fondatrice.', 'C’était une journée d’avril froide et lumineuse. Les horloges sonnaient treize heures. Winston Smith, le menton rentré dans la poitrine pour échapper au vent mauvais, se glissa rapidement par la porte vitrée des Immeubles de la Victoire, mais pas assez vite pour empêcher un tourbillon de poussière et de sable d’entrer avec lui.\n\nLe vestibule sentait le chou bouilli et le vieux tapis. À une extrémité, un poster trop grand pour l’affichage intérieur était cloué au mur. Il représentait simplement un visage de plus d’un mètre de large : le visage d’un homme d’environ quarante-cinq ans, à la moustache noire, aux traits grossiers mais beaux. Winston se dirigea vers l’escalier. Il était inutile d’essayer l’ascenseur. Les bons jours, il ne fonctionnait pas et, actuellement, le courant était coupé en prévision de la Semaine de la Haine. L’appartement était au septième étage et Winston, qui avait trente-neuf ans et un varice à la cheville droite, avançait lentement en s’arrêtant plusieurs fois pour reprendre son souffle.', 2, 'Gallimard', 1949, 328, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070379179-M.jpg'),
('Sapiens', 'Yuval Noah Harari', 'Une brève histoire de l''humanité, de la révolution cognitive à nos jours.', 'Il y a environ 13,5 milliards d’années, la matière, l’énergie, le temps et l’espace firent leur apparition lors du big bang. L’histoire de ces traits fondamentaux de notre univers s’appelle la physique.\n\nEnviron 300 000 ans après leur apparition, la matière et l’énergie commencèrent à se condenser en structures complexes, les atomes, qui se combinèrent ensuite en molécules. L’histoire des atomes, des molécules et de leurs interactions est la chimie.\n\nIl y a environ 3,8 milliards d’années, sur la planète Terre, certaines molécules se combinèrent pour former des organismes particulièrement grands et élaborés. L’histoire des organismes est la biologie.', 3, 'Albin Michel', 2011, 500, 'fr', 'https://covers.openlibrary.org/b/isbn/9782226257017-M.jpg'),
('L’Étranger', 'Albert Camus', 'Meursault, indifférent à tout, commet un meurtre sous le soleil d''Alger. Roman existentialiste.', 'Aujourd’hui, maman est morte. Ou peut-être hier, je ne sais pas. J’ai reçu un télégramme de l’asile : « Mère décédée. Enterrement demain. Sentiments distingués. » Cela ne veut rien dire. C’était peut-être hier.\n\nL’asile de vieillards est à Marengo, à quatre-vingts kilomètres d’Alger. Je prendrai l’autobus à deux heures et j’arriverai dans l’après-midi. Ainsi, je pourrai veiller et je rentrerai demain soir. J’ai demandé deux jours de congé à mon patron et il ne pouvait pas me les refuser avec une excuse pareille. Mais il n’avait pas l’air content. Je lui ai même dit : « Ce n’est pas de ma faute. » Il n’a pas répondu. J’ai pensé alors que je n’aurais pas dû lui dire cela. En somme, je n’avais pas à m’excuser. C’était plutôt à lui de me présenter ses condoléances.', 1, 'Gallimard', 1942, 184, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070360024-M.jpg'),
('Harry Potter à l''école des sorciers', 'J.K. Rowling', 'Un jeune sorcier découvre son destin à Poudlard. Premier tome de la saga.', 'Mr et Mrs Dursley, qui habitaient au 4, Privet Drive, avaient toujours affirmé avec la plus grande fierté qu’ils étaient parfaitement normaux, merci pour eux. Jamais quiconque n’aurait imaginé qu’ils puissent se trouver mêlés à des choses étranges ou mystérieuses, car ils n’avaient aucune patience pour ce genre de sottises.\n\nMr Dursley était le directeur d’une firme appelée Grunnings, qui fabriquait des perceuses. C’était un homme grand et massif, qui n’avait presque pas de cou, mais un nez et une moustache démesurés. Mrs Dursley était mince et blonde et possédait un cou deux fois plus long que la moyenne, ce qui lui était fort utile pour espionner ses voisins par-dessus les clôtures des jardins.', 6, 'Gallimard', 1997, 320, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070584627-M.jpg'),
('Les Fleurs du mal', 'Charles Baudelaire', 'Recueil de poèmes emblématique du symbolisme et de la modernité.', 'Au lecteur\n\nLa sottise, l’erreur, le péché, la lésine,\nOccupent nos esprits et travaillent nos corps,\nEt nous alimentons nos aimables remords,\nComme les mendiants nourrissent leur vermine.\n\nNos péchés sont têtus, nos repentirs sont lâches;\nNous nous faisons payer grassement nos aveux,\nEt nous rentrons gaiement dans le chemin bourbeux,\nCroyant par de vils pleurs laver toutes nos taches.', 7, 'Poulet-Malassis', 1857, 360, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070324928-M.jpg')
ON DUPLICATE KEY UPDATE title = VALUES(title);

-- Utilisateur de démo (email: demo@bibliotheque.fr, mot de passe: password)
INSERT INTO users (email, username, password_hash, full_name) VALUES
('demo@bibliotheque.fr', 'demo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Utilisateur Démo');

-- Quelques notes de démo (si l'utilisateur demo existe, id=1)
INSERT INTO ratings (book_id, user_id, rating) 
SELECT 1, 1, 5 FROM users WHERE id = 1 LIMIT 1
ON DUPLICATE KEY UPDATE rating = VALUES(rating);
INSERT INTO ratings (book_id, user_id, rating) 
SELECT 2, 1, 4 FROM users WHERE id = 1 LIMIT 1
ON DUPLICATE KEY UPDATE rating = VALUES(rating);

-- Favoris de démo
INSERT IGNORE INTO favorites (user_id, book_id) VALUES (1, 1), (1, 2);

-- Commentaire de démo
INSERT INTO comments (book_id, username, comment) VALUES (1, 'Lecteur anonyme', 'Un classique intemporel à relire à tout âge.');

-- Traductions en anglais (FR + EN)
INSERT INTO book_translations (book_id, language_code, title, description, content) VALUES
(1, 'en', 'The Little Prince', 'A pilot meets a little prince from another planet. Poetic and philosophical tale for all ages.', 'Chapter I\nOnce when I was six years old I saw a magnificent picture in a book about the primeval forest. It was a picture of a boa constrictor swallowing an animal. Here is a copy of the drawing.\n\nIn the book it said: "The boa constrictor swallows its prey whole, without chewing it. After that it can no longer move and sleeps for six months until the food is digested."\n\nI thought a lot about the adventures of the jungle and in turn managed to make my first drawing with a colored pencil. It was my drawing number one.'),
(2, 'en', '1984', 'In a totalitarian world, Winston Smith tries to resist Big Brother. Foundational dystopia.', 'It was a bright cold day in April, and the clocks were striking thirteen. Winston Smith, his chin nuzzled into his breast in an effort to escape the vile wind, slipped quickly through the glass doors of Victory Mansions, though not quickly enough to prevent a swirl of gritty dust from entering along with him.\n\nThe hallway smelt of boiled cabbage and old rag mats. At one end of it a coloured poster, too large for indoor display, had been tacked to the wall. It depicted simply an enormous face, more than a metre wide: the face of a man of about forty-five, with a heavy black moustache and ruggedly handsome features.')
ON DUPLICATE KEY UPDATE title = VALUES(title);
