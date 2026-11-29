# Procédure d'installation – TOUCHE PAS AU KLAXON

## 1. Prérequis

Avant d'installer l'application, les logiciels suivants doivent être disponibles :

- Windows 10 ou version supérieure.
- XAMPP avec PHP 8.3 et MySQL.
- Composer.
- Node.js et npm.
- Un navigateur Internet récent.

## 2. Installation du projet

1. Copier ou cloner le dossier du projet dans le répertoire `C:\xampp\htdocs`.
2. Vérifier que le dossier du projet s'appelle `Debert_Sabrina_Touche_Pas_Au_Klaxon`.
3. Ouvrir le terminal dans le dossier du projet.

## 3. Démarrage des services

1. Ouvrir le panneau de contrôle XAMPP.
2. Démarrer le service Apache.
3. Démarrer le service MySQL.
4. Vérifier que les deux services sont actifs.

## 4. Création de la base de données

1. Ouvrir phpMyAdmin à l'adresse :

   `http://localhost/phpmyadmin`

2. Créer une base de données nommée :

   `touche_pas_au_klaxon`

3. Sélectionner cette base de données.
4. Importer le fichier `database/schema.sql`.
5. Importer ensuite le fichier `database/seed.sql` pour ajouter les comptes utilisateurs et les agences de démonstration.

**Important :** importer `seed.sql` une seule fois dans une base de données neuve.

## 5. Configuration de la connexion

Vérifier le fichier `config/database.php`.

La configuration locale par défaut est :

- Hôte : `localhost`
- Port : `3306`
- Base de données : `touche_pas_au_klaxon`
- Utilisateur : `root`
- Mot de passe : vide

Adapter ces paramètres si l'installation utilise une autre configuration MySQL.

## 6. Installation des dépendances PHP

Dans le terminal, à la racine du projet, exécuter :

```bash
composer install
```

## 7. Installation des dépendances front-end

Exécuter :

```bash
npm install
```

Puis compiler les fichiers Sass :

```bash
npm run build:css
```

Cette commande génère le fichier CSS utilisé par l'application.

## 8. Accès à l'application

Ouvrir un navigateur et accéder à :

`http://localhost/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/`

## 9. Comptes de démonstration

**Administrateur**

- Adresse e-mail : `admin@touchepasauklaxon.fr`
- Mot de passe : `Klaxon2026!`

**Employé**

- Adresse e-mail : `alexandre.martin@email.fr`
- Mot de passe : `Klaxon2026!`

Les comptes employés de démonstration utilisent le même mot de passe.

## 10. Vérification du projet

Depuis la racine du projet, les commandes suivantes permettent de vérifier le code :

Analyse statique PHP :

```bash
composer analyse
```

Tests unitaires :

```bash
composer test
```

Compilation Sass :

