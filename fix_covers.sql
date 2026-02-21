-- ============================================
-- Correction des images : chaque livre a sa propre couverture
-- Exécuter ce script dans phpMyAdmin si vous aviez des livres avec la mauvaise image
-- ============================================

USE livres_db;

-- 1984 (éviter la même couverture que L'Étranger)
UPDATE books SET cover_image = 'https://covers.openlibrary.org/b/isbn/9782070379179-M.jpg' WHERE title = '1984' AND author = 'George Orwell';

-- Charlie et la Chocolaterie (pas la couverture du Petit Prince)
UPDATE books SET cover_image = 'https://covers.openlibrary.org/b/isbn/9782070601578-M.jpg', isbn = '9782070601578' WHERE title = 'Charlie et la Chocolaterie' AND author = 'Roald Dahl';

-- Matilda (sa propre couverture)
UPDATE books SET cover_image = 'https://covers.openlibrary.org/b/isbn/9782070601585-M.jpg', isbn = '9782070601585' WHERE title = 'Matilda' AND author = 'Roald Dahl';

-- Le Lion - Joseph Kessel
UPDATE books SET cover_image = 'https://covers.openlibrary.org/b/isbn/9782070360536-M.jpg', isbn = '9782070360536' WHERE title = 'Le Lion' AND author = 'Joseph Kessel';

-- Alcools - Apollinaire
UPDATE books SET cover_image = 'https://covers.openlibrary.org/b/isbn/9782070118735-M.jpg', isbn = '9782070118735' WHERE title = 'Alcools' AND author = 'Guillaume Apollinaire';

-- Capitale de la douleur - Éluard
UPDATE books SET cover_image = 'https://covers.openlibrary.org/b/isbn/9782070324942-M.jpg', isbn = '9782070324942' WHERE title = 'Capitale de la douleur' AND author = 'Paul Éluard';
