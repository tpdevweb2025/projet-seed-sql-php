# Base de données - savedata

Ce dossier contient les fichiers permettant d'installer et d'initialiser la base de données.

## Contenu

- `schema.sql` : structure des tables (CREATE TABLE)
- `seed.sql` : données de développement (jeux de test)
- `data_production.sql` : données minimales pour la production
- `install.php` : script d'installation (dev / prod)
- `reset.php` : réinitialisation (dev uniquement)

## Installation (développement)

1. Copier `.env.example` en `.env` et configurer.
2. Lancer un serveur avec la commande :
   ```bash
   php -S localhost:8000
   ```
   puis accéder à :
   http://localhost:8000/database/install.php?mode=dev

## Pré-déploiement en production

1. Vérifier `data_production.sql` (ne contient que les comptes minimaux).
2. Lancer :  
   https://localhost:8000/database/install.php?mode=prod&confirm=1
3. Après installation : **supprimer ou protéger le dossier `/database/`**

## Réinitialisation (dev)

Accéder à
`https://localhost:8000/database/reset.php`
en local et confirmer.

## Bonnes pratiques

- Ne pas versionner de données sensibles.
- Protéger `database/` en production (supprimer, renommer, ou .htaccess).
- Utiliser des hash bcrypt pour les mots de passe.
