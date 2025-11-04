-- seed.sql (dev)
-- Jeu de données de démonstration
-- ATTENTION : ce fichier est destiné aux environnements de développement uniquement.

-- On désactive les foreign keys pour éviter l'erreur de truncatement
SET FOREIGN_KEY_CHECKS = 0;

-- On vide les tables
TRUNCATE TABLE commentaires;
TRUNCATE TABLE articles;
TRUNCATE TABLE utilisateurs;

-- On réactive les foreign keys
SET FOREIGN_KEY_CHECKS = 1;


-- Fake utilisateurs (avec leurs mots de passe hachés bcrypt : password)
INSERT INTO utilisateurs (email, nom, mot_de_passe, role, date_inscription) VALUES
('admin@example.com', 'Admin Principal', '$2y$10$dqgq/V0VIKocvmfr2G4G2.zveF8Cm49MfjwhbEDPlxbw7fJZaTagu', 'admin', NOW()),
('auteur1@example.com', 'Jean Dupont', '$2y$10$dqgq/V0VIKocvmfr2G4G2.zveF8Cm49MfjwhbEDPlxbw7fJZaTagu', 'auteur', NOW()),
('auteur2@example.com', 'Marie Martin', '$2y$10$dqgq/V0VIKocvmfr2G4G2.zveF8Cm49MfjwhbEDPlxbw7fJZaTagu', 'auteur', NOW()),
('lecteur1@example.com', 'Paul Lecteur', '$2y$10$dqgq/V0VIKocvmfr2G4G2.zveF8Cm49MfjwhbEDPlxbw7fJZaTagu', 'lecteur', NOW()),
('lecteur2@example.com', 'Lucie Test', '$2y$10$dqgq/V0VIKocvmfr2G4G2.zveF8Cm49MfjwhbEDPlxbw7fJZaTagu', 'lecteur', NOW());

-- Fake articles
INSERT INTO articles (titre, contenu, auteur_id, statut, date_creation) VALUES
('Bienvenue sur notre blog', 'Ceci est le premier article de démonstration. Tu peux le modifier.', 1, 'publie', NOW()),
('Les bases de PHP', 'Exemple d’article pour introduire PHP.', 2, 'publie', NOW()),
('Apprendre MySQL', 'Exemple d’article pour MySQL.', 2, 'publie', NOW()),
('Article en brouillon', 'Cet article est en brouillon.', 3, 'brouillon', NOW());

-- Fake commentaires
INSERT INTO commentaires (article_id, auteur, email, contenu, date_commentaire) VALUES
(1, 'Sophie', 'sophie@example.com', 'Super article, merci !', NOW()),
(1, 'Thomas', 'thomas@example.com', 'Très intéressant', NOW()),
(2, 'Julie', 'julie@example.com', 'Excellente explication sur PHP', NOW());
