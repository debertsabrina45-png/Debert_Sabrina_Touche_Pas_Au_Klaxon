# MODÈLE LOGIQUE DE DONNÉES (MLD)

**Projet : TOUCHE PAS AU KLAXON**

La base de données `touche_pas_au_klaxon` est composée de trois tables relationnelles : `users`, `agences` et `trajets`.

## 1. Table USERS

| Champ | Type SQL | Contraintes |
|---|---|---|
| id | INT UNSIGNED | Clé primaire, AUTO_INCREMENT |
| nom | VARCHAR(100) | NOT NULL |
| prenom | VARCHAR(100) | NOT NULL |
| telephone | VARCHAR(20) | NOT NULL |
| email | VARCHAR(190) | NOT NULL, UNIQUE |
| password_hash | VARCHAR(255) | NOT NULL |
| role | ENUM('employee', 'admin') | NOT NULL, DEFAULT 'employee' |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

Cette table contient les comptes des employés et des administrateurs.

## 2. Table AGENCES

| Champ | Type SQL | Contraintes |
|---|---|---|
| id | INT UNSIGNED | Clé primaire, AUTO_INCREMENT |
| ville | VARCHAR(100) | NOT NULL, UNIQUE |

Cette table contient les agences de l'entreprise.

## 3. Table TRAJETS

| Champ | Type SQL | Contraintes |
|---|---|---|
| id | INT UNSIGNED | Clé primaire, AUTO_INCREMENT |
| user_id | INT UNSIGNED | NOT NULL, clé étrangère |
| agence_depart_id | INT UNSIGNED | NOT NULL, clé étrangère |
| agence_arrivee_id | INT UNSIGNED | NOT NULL, clé étrangère |
| date_heure_depart | DATETIME | NOT NULL |
| date_heure_arrivee | DATETIME | NOT NULL |
| nombre_places_total | INT UNSIGNED | NOT NULL |
| nombre_places_disponibles | INT UNSIGNED | NOT NULL |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP |

Cette table contient les trajets proposés par les utilisateurs.

## 4. Relations entre les tables

- Un utilisateur peut proposer zéro ou plusieurs trajets.
- Chaque trajet est associé à un seul utilisateur.
- Une agence peut être utilisée pour zéro ou plusieurs départs.
- Une agence peut être utilisée pour zéro ou plusieurs arrivées.
- Chaque trajet possède une seule agence de départ et une seule agence d'arrivée.

## 5. Clés étrangères

La table `trajets` contient trois clés étrangères :

- `user_id` référence `users(id)`.
- `agence_depart_id` référence `agences(id)`.
- `agence_arrivee_id` référence `agences(id)`.

Les relations garantissent la cohérence des données entre les utilisateurs, les agences et les trajets.

## 6. Index

Deux index facilitent les recherches dans la table `trajets` :

- `idx_trajets_depart` sur `date_heure_depart`.
- `idx_trajets_disponibilite` sur `nombre_places_disponibles`.

**Moteur de stockage :** InnoDB.

**Encodage :** utf8mb4.
