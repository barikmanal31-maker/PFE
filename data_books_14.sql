-- ============================================
-- 14 LIVRES : 2 par catégorie, chaque livre avec SA propre image
-- À exécuter dans phpMyAdmin (base livres_db)
-- Couvertures Open Library : https://covers.openlibrary.org/b/isbn/ISBN-M.jpg
-- ============================================

USE livres_db;

-- Nettoyer les tables dépendantes puis les livres (pour repartir propre)
DELETE FROM book_translations;
DELETE FROM comments;
DELETE FROM ratings;
DELETE FROM favorites;
DELETE FROM books;

-- Réinitialiser l'auto-increment pour que les nouveaux livres aient id 1, 2, 3... (sinon book_id = 1 n'existe pas)
ALTER TABLE books AUTO_INCREMENT = 1;

-- Catégorie 1 = Roman | 2 = Science-fiction | 3 = Histoire | 4 = Développement personnel
-- 5 = Polar/Thriller | 6 = Jeunesse | 7 = Poésie

INSERT INTO books (title, author, description, content, category_id, isbn, publisher, publication_year, pages_count, language, cover_image) VALUES

-- ROMAN (1) - 2 livres
('Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un aviateur rencontre un petit prince venu d''une autre planète. Conte poétique et philosophique.', 'Chapitre I\nLorsque j''avais six ans j''ai vu une magnifique image dans un livre sur la forêt vierge. Ça représentait un serpent boa qui avalait un fauve. J''ai réussi à tracer mon premier dessin. Les grandes personnes ont répondu : Pourquoi un chapeau ferait-il peur ? Mon dessin représentait un serpent boa qui digérait un éléphant.', 1, '9782070612758', 'Gallimard', 1943, 96, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070612758-M.jpg'),
('L''Étranger', 'Albert Camus', 'Meursault commet un meurtre sous le soleil d''Alger. Roman existentialiste.', 'Aujourd''hui, maman est morte. Ou peut-être hier, je ne sais pas. J''ai reçu un télégramme de l''asile. L''asile est à Marengo. Je prendrai l''autobus à deux heures.', 1, '9782070360024', 'Gallimard', 1942, 184, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070360024-M.jpg'),

-- SCIENCE-FICTION (2) - 2 livres
('1984', 'George Orwell', 'Dans un monde totalitaire, Winston Smith tente de résister à Big Brother.', 'C''était une journée d''avril froide et lumineuse. Les horloges sonnaient treize heures. Winston Smith se glissa par la porte vitrée des Immeubles de la Victoire. Le vestibule sentait le chou bouilli et le vieux tapis.', 2, '9782070379179', 'Gallimard', 1949, 328, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070379179-M.jpg'),
('Fahrenheit 451', 'Ray Bradbury', 'Dans une société où les livres sont interdits, les pompiers les brûlent. Guy Montag se révolte.', 'Il faisait un plaisir spécial à brûler. Il faisait un plaisir spécial à voir les choses se consumer, à voir les choses noircir et se transformer.', 2, '9782742735031', 'Gallimard', 1953, 213, 'fr', 'https://covers.openlibrary.org/b/isbn/9782742735031-M.jpg'),

-- HISTOIRE (3) - 2 livres
('Sapiens', 'Yuval Noah Harari', 'Une brève histoire de l''humanité, de la révolution cognitive à nos jours.', 'Il y a environ 13,5 milliards d''années, la matière et l''énergie firent leur apparition lors du big bang. L''histoire de ces traits fondamentaux s''appelle la physique. Les atomes se combinèrent en molécules.', 3, '9782226257017', 'Albin Michel', 2011, 500, 'fr', 'https://covers.openlibrary.org/b/isbn/9782226257017-M.jpg'),
('Les Croisades vues par les Arabes', 'Amin Maalouf', 'Le récit des croisades du point de vue du monde arabe.', 'Quand les Franj débarquèrent pour la première fois sur la côte syrienne, le monde arabe était en pleine déliquescence.', 3, '9782253061640', 'Lattès', 1983, 320, 'fr', 'https://covers.openlibrary.org/b/isbn/9782253061640-M.jpg'),

-- DÉVELOPPEMENT PERSONNEL (4) - 2 livres
('Les Sept Habitudes de ceux qui réalisent tout', 'Stephen Covey', 'Guide de développement personnel fondé sur des principes d''efficacité.', 'Notre caractère est une composition de nos habitudes. Semez une pensée, récoltez une action. Semez une action, récoltez une habitude.', 4, '9782744063760', 'First', 1989, 420, 'fr', 'https://covers.openlibrary.org/b/isbn/9782744063760-M.jpg'),
('Comment se faire des amis', 'Dale Carnegie', 'Classique de la communication et des relations humaines.', 'Si vous voulez récolter du miel, ne renversez pas la ruche. La critique est inutile car elle met les gens sur la défensive.', 4, '9782754030123', 'First', 1936, 288, 'fr', 'https://covers.openlibrary.org/b/isbn/9782754030123-M.jpg'),

-- POLAR / THRILLER (5) - 2 livres
('Le Parfum', 'Patrick Süskind', 'Jean-Baptiste Grenouille naît avec un odorat exceptionnel et devient meurtrier pour capturer les senteurs.', 'Au XVIIIe siècle vécut en France un homme qui comptait parmi les personnages les plus géniaux et les plus abominables de cette époque.', 5, '9782266312452', 'Fayard', 1985, 320, 'fr', 'https://covers.openlibrary.org/b/isbn/9782266312452-M.jpg'),
('Le Da Vinci Code', 'Dan Brown', 'Robert Langdon déchiffre des symboles liés à Léonard de Vinci et au Saint-Graal.', 'Le conservateur du Louvre est retrouvé mort dans la Grande Galerie. À côté de son corps, des symboles énigmatiques. Robert Langdon est convoqué.', 5, '9782266144343', 'Jean-Claude Lattès', 2003, 572, 'fr', 'https://covers.openlibrary.org/b/isbn/9782266144343-M.jpg'),

-- JEUNESSE (6) - 2 livres
('Harry Potter à l''école des sorciers', 'J.K. Rowling', 'Un jeune sorcier découvre son destin à Poudlard. Premier tome de la saga.', 'Mr et Mrs Dursley habitaient au 4, Privet Drive. Ils étaient parfaitement normaux. Mr Dursley était le directeur d''une firme qui fabriquait des perceuses.', 6, '9782070584627', 'Gallimard', 1997, 320, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070584627-M.jpg'),
('Charlie et la Chocolaterie', 'Roald Dahl', 'Charlie gagne un ticket d''or et visite l''étrange usine de M. Wonka.', 'Ces deux très vieilles personnes sont le père et la mère de M. Bucket. Ils s''appellent Grandpa Joe et Grandma Josephine.', 6, '9782070601578', 'Gallimard', 1964, 192, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070601578-M.jpg'),

-- POÉSIE (7) - 2 livres
('Les Fleurs du mal', 'Charles Baudelaire', 'Recueil de poèmes emblématique du symbolisme et de la modernité.', 'Au lecteur\nLa sottise, l''erreur, le péché, la lésine occupent nos esprits et travaillent nos corps. Nous alimentons nos aimables remords.', 7, '9782070324928', 'Gallimard', 1857, 360, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070324928-M.jpg'),
('Alcools', 'Guillaume Apollinaire', 'Recueil de poèmes majeurs du début du XXe siècle.', 'À la fin tu es las de ce monde ancien. Bergère ô tour Eiffel le troupeau des ponts bêle ce matin. Tu en as assez de vivre dans l''antiquité grecque et romaine.', 7, '9782070118735', 'Gallimard', 1913, 220, 'fr', 'https://covers.openlibrary.org/b/isbn/9782070118735-M.jpg');

-- Traduction en anglais du Petit Prince (on récupère l'id du livre par son titre, pas de book_id en dur)
INSERT INTO book_translations (book_id, language_code, title, description, content)
SELECT id, 'en', 'The Little Prince', 'A pilot meets a little prince from another planet. Poetic and philosophical tale.', 'Chapter I\nOnce when I was six years old I saw a magnificent picture in a book about the primeval forest. It was a picture of a boa constrictor swallowing an animal. I managed to make my first drawing with a coloured pencil. The grown-ups said: Why would a hat be frightening? My drawing showed a boa constrictor digesting an elephant.'
FROM books WHERE title = 'Le Petit Prince' AND author = 'Antoine de Saint-Exupéry' LIMIT 1;
