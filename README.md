# TOUCHE PAS AU KLAXON

## 1. Présentation du projet

**TOUCHE PAS AU KLAXON** est une application web interne de covoiturage destinée aux employés d'une entreprise possédant plusieurs agences.

Elle permet aux employés de proposer des trajets entre les différentes agences et de consulter les trajets disponibles.

## 2. Technologies utilisées

- PHP 8.3
- MySQL
- HTML5
- CSS3
- Bootstrap 5
- Sass
- JavaScript
- Composer
- PHPUnit
- PHPStan

## 3. Fonctionnalités

### Visiteur

- Consulter les trajets à venir disposant de places disponibles.
- Accéder à la page de connexion.

### Employé connecté

- Consulter les trajets disponibles.
- Voir les coordonnées de la personne qui propose un trajet.
- Proposer un trajet.
- Modifier ses propres trajets.
- Supprimer ses propres trajets.
- Se déconnecter.

### Administrateur

- Consulter la liste des utilisateurs.
- Consulter les agences.
- Ajouter, modifier et supprimer des agences.
- Consulter tous les trajets.
- Ajouter, modifier et supprimer des trajets.

## 4. Installation

### Prérequis

- XAMPP avec Apache et MySQL.
- PHP 8.3 ou une version compatible.
- Composer.
- Node.js et npm.

### Étapes d'installation

1. Copier le dossier du projet dans `C:\xampp\htdocs`.
2. Démarrer Apache et MySQL depuis XAMPP.
3. Ouvrir phpMyAdmin.
4. Créer une base de données nommée `touche_pas_au_klaxon`.
5. Importer `database/schema.sql` pour créer les tables.
6. Importer `database/seed.sql` pour ajouter les données de démonstration (une seule fois).
7. Vérifier la configuration dans `config/database.php` :
   - Hôte : `localhost`
   - Port : `3306`
   - Base de données : `touche_pas_au_klaxon`
   - Utilisateur : `root`
   - Mot de passe : vide (configuration XAMPP par défaut).
8. Installer les dépendances PHP avec `composer install`.
9. Installer les dépendances JavaScript avec `npm install`.
10. Générer le fichier CSS avec `npm run build:css`.

### Accès à l'application

Ouvrir cette adresse dans le navigateur :

`http://localhost/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/`

## 5. Tests et qualité du code

### Analyse statique avec PHPStan

```bash
composer analyse
```

### Tests automatisés avec PHPUnit

```bash
composer test
```

### Compilation Sass

```bash
npm run build:css
```

## 6. Structure du projet

- `app/` : contrôleurs, modèles, vues et composants principaux.
- `config/` : configuration de l'application et de la base de données.
- `database/` : scripts SQL de création et de données de démonstration.
- `docs/` : documentation, conception et installation.
- `public/` : point d'entrée de l'application, CSS, JavaScript et images.
- `tests/` : tests automatisés.
- `ressources/` : ressources fournies pour le projet.

## 7. Sécurité

L'application utilise notamment :

- Des requêtes SQL préparées avec PDO.
- Le hachage des mots de passe.
- La protection des formulaires contre les attaques CSRF.
- La gestion sécurisée des sessions.
- La vérification des rôles et des autorisations.
- La limitation des actions des employés à leurs propres trajets.

## 8. Comptes de démonstration

### Administrateur

- Adresse e-mail : `admin@touchepasauklaxon.fr`
- Mot de passe : `Klaxon2026!`

### Employé

- Adresse e-mail : `alexandre.martin@email.fr`
- Mot de passe : `Klaxon2026!`

Les comptes sont fournis pour les tests de démonstration. Ne pas utiliser ces identifiants en production.

## 9. Documentation complémentaire

Les documents de conception et d'installation sont disponibles dans le dossier `docs/` :

- `docs/conception/MCD.pdf` : modèle conceptuel de données.
- `docs/conception/MCD.mmd` : fichier source du MCD.
- `docs/conception/MLD.md` : modèle logique de données.
- `docs/guide_utilisation/INSTALLATION.md` : procédure d'installation et de lancement.

## 10. Auteur

Projet réalisé par **Sabrina Debert**.