# Bibliothèque numérique

Application PHP/MySQL de gestion d’une bibliothèque. Elle comprend un espace étudiant et un espace administrateur pour consulter le catalogue et gérer les ouvrages, les étudiants et les emprunts.

## Fonctionnalités

- Connexion administrateur et étudiant, et inscription étudiant
- Catalogue de livres avec recherche et images
- Gestion des auteurs, éditeurs et thèmes
- Gestion des étudiants et des emprunts
- Ajout, modification, suppression et consultation des enregistrements

## Technologies

PHP, MySQL, PDO, HTML et CSS.

## Installation locale avec WAMP

1. Copiez le dossier du projet dans `C:\\wamp64\\www\\`.
2. Dans phpMyAdmin, créez la base `b_s`, puis importez `b_s.sql`.
3. Créez vos fichiers de connexion locaux dans `config/` (`config.php` et `config2.php`) avec les paramètres de votre MySQL. Ce dossier est ignoré par Git.
4. Démarrez WAMP et ouvrez `http://localhost/project.php/pages/acceuil.php` (adaptez `project.php` au nom du dossier).
5. Ajoutez les images de livres que vous souhaitez utiliser dans `pages/uploads/`.

## Comptes de démonstration SQL

Les données SQL utilisent des identifiants fictifs. L’application stocke actuellement les mots de passe en texte simple; utilisez ces comptes uniquement pour une démonstration locale, et ne réutilisez pas ces mots de passe ailleurs.

- Admin : `admin@example.com`, nom d’utilisateur `demo_admin`, mot de passe `demo123` (l’écran admin peut aussi demander l’identifiant `1`).
- Étudiants : `student1@example.com` à `student6@example.com`, mot de passe `demo123`.

## Notes GitHub

`config/` et les images personnelles dans `pages/uploads/` sont exclues par `.gitignore`. La base SQL contient des données de démonstration.
