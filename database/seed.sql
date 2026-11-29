
-- =====================================================
-- DONNEES INITIALES
-- Projet : TOUCHE PAS AU KLAXON
-- =====================================================

-- =====================================================
-- EMPLOYES
-- Mot de passe commun : Klaxon2026!
-- =====================================================

INSERT INTO users (nom, prenom, telephone, email, password_hash, role) VALUES
('Martin', 'Alexandre', '0612345678', 'alexandre.martin@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Dubois', 'Sophie', '0698765432', 'sophie.dubois@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Bernard', 'Julien', '0622446688', 'julien.bernard@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Moreau', 'Camille', '0611223344', 'camille.moreau@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Lefèvre', 'Lucie', '0777889900', 'lucie.lefevre@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Leroy', 'Thomas', '0655443322', 'thomas.leroy@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Roux', 'Chloé', '0633221199', 'chloe.roux@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Petit', 'Maxime', '0766778899', 'maxime.petit@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Garnier', 'Laura', '0688776655', 'laura.garnier@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Dupuis', 'Antoine', '0744556677', 'antoine.dupuis@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Lefebvre', 'Emma', '0699887766', 'emma.lefebvre@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Fontaine', 'Louis', '0655667788', 'louis.fontaine@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Chevalier', 'Clara', '0788990011', 'clara.chevalier@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Robin', 'Nicolas', '0644332211', 'nicolas.robin@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Gauthier', 'Marine', '0677889922', 'marine.gauthier@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Fournier', 'Pierre', '0722334455', 'pierre.fournier@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Girard', 'Sarah', '0688665544', 'sarah.girard@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Lambert', 'Hugo', '0611223366', 'hugo.lambert@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Masson', 'Julie', '0733445566', 'julie.masson@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee'),
('Henry', 'Arthur', '0666554433', 'arthur.henry@email.fr', '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O', 'employee');

-- =====================================================
-- COMPTE ADMINISTRATEUR
-- Mot de passe : Klaxon2026!
-- =====================================================

INSERT INTO users (nom, prenom, telephone, email, password_hash, role)
VALUES (
    'Administrateur',
    'Admin',
    '0600000000',
    'admin@touchepasauklaxon.fr',
    '$2y$10$k7W97Co7wt86PV1TLQTL5OLmBPOcLJd7snQzwO9Q2XqacbNlH5u/O',
    'admin'
);

-- =====================================================
-- AGENCES DE L'ENTREPRISE
-- =====================================================

INSERT INTO agences (ville) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

-- =====================================================
-- TRAJETS DE DEMONSTRATION
-- Les départs sont prévus dans 3 et 4 jours.
-- =====================================================

-- Trajet d'Alexandre Martin : Paris vers Lyon

INSERT INTO trajets (
    user_id,
    agence_depart_id,
    agence_arrivee_id,
    date_heure_depart,
    date_heure_arrivee,
    nombre_places_total,
    nombre_places_disponibles
)
SELECT
    u.id,
    depart.id,
    arrivee.id,
    DATE_ADD(NOW(), INTERVAL 3 DAY),
    DATE_ADD(NOW(), INTERVAL 3 DAY) + INTERVAL 4 HOUR,
    3,
    3
FROM users AS u
JOIN agences AS depart ON depart.ville = 'Paris'
JOIN agences AS arrivee ON arrivee.ville = 'Lyon'
WHERE u.email = 'alexandre.martin@email.fr';

-- Trajet de Sophie Dubois : Paris vers Marseille

INSERT INTO trajets (
    user_id,
    agence_depart_id,
    agence_arrivee_id,
    date_heure_depart,
    date_heure_arrivee,
    nombre_places_total,
    nombre_places_disponibles
)
SELECT
    u.id,
    depart.id,
    arrivee.id,
    DATE_ADD(NOW(), INTERVAL 4 DAY),
    DATE_ADD(NOW(), INTERVAL 4 DAY) + INTERVAL 5 HOUR,
    2,
    2
FROM users AS u
JOIN agences AS depart ON depart.ville = 'Paris'
JOIN agences AS arrivee ON arrivee.ville = 'Marseille'
WHERE u.email = 'sophie.dubois@email.fr';
