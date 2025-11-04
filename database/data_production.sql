-- seed sql (prod) : data_production.sql
-- Données initiales minimales pour la production
-- Contient uniquement ce qui est strictement nécessaire au démarrage

-- NE PAS inclure de données réelles sensibles dans un dépôt public. On pense au .gitignore

INSERT INTO utilisateurs (email, nom, mot_de_passe, role, date_inscription) VALUES
('contact@monsite.fr', 'Administrateur', '$2y$10$dqgq/V0VIKocvmfr2G4G2.zveF8Cm49MfjwhbEDPlxbw7fJZaTagu', 'admin', NOW());

