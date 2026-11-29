
<?php

/**
 * Modèle de gestion des trajets.
 *
 * @package App\Models
 */

require_once __DIR__ . '/../Core/Database.php';

class Trip
{
    /**
     * Récupère les trajets futurs ayant des places disponibles.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAvailableTrips(): array
    {
        $connection = Database::getConnection();

        $sql = "
            SELECT
                trajets.id,
                trajets.user_id AS auteur_id,
                depart.ville AS ville_depart,
                arrivee.ville AS ville_arrivee,
                trajets.date_heure_depart,
                trajets.date_heure_arrivee,
                trajets.nombre_places_total,
                trajets.nombre_places_disponibles,
                users.nom AS auteur_nom,
                users.prenom AS auteur_prenom,
                users.telephone AS auteur_telephone,
                users.email AS auteur_email
            FROM trajets
            INNER JOIN agences AS depart
                ON trajets.agence_depart_id = depart.id
            INNER JOIN agences AS arrivee
                ON trajets.agence_arrivee_id = arrivee.id
            INNER JOIN users
                ON trajets.user_id = users.id
            WHERE trajets.date_heure_depart >= NOW()
                AND trajets.nombre_places_disponibles > 0
            ORDER BY trajets.date_heure_depart ASC
        ";

        return $connection->query($sql)->fetchAll();
    }

    /**
     * Récupère tous les trajets pour l'administration.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $connection = Database::getConnection();

        $sql = "
            SELECT
                trajets.id,
                trajets.user_id AS auteur_id,
                trajets.agence_depart_id,
                trajets.agence_arrivee_id,
                depart.ville AS ville_depart,
                arrivee.ville AS ville_arrivee,
                trajets.date_heure_depart,
                trajets.date_heure_arrivee,
                trajets.nombre_places_total,
                trajets.nombre_places_disponibles,
                users.nom AS auteur_nom,
                users.prenom AS auteur_prenom
            FROM trajets
            INNER JOIN agences AS depart
                ON trajets.agence_depart_id = depart.id
            INNER JOIN agences AS arrivee
                ON trajets.agence_arrivee_id = arrivee.id
            INNER JOIN users
                ON trajets.user_id = users.id
            ORDER BY trajets.date_heure_depart DESC
        ";

        return $connection->query($sql)->fetchAll();
    }

    /**
     * Récupère un trajet appartenant à un employé précis.
     *
     * @param int $tripId Identifiant du trajet.
     * @param int $userId Identifiant de son auteur.
     *
     * @return array<string, mixed>|false
     */
    public function getByIdForUser(int $tripId, int $userId): array|false
    {
        $connection = Database::getConnection();

        $sql = "
            SELECT
                trajets.*,
                depart.ville AS ville_depart,
                arrivee.ville AS ville_arrivee
            FROM trajets
            INNER JOIN agences AS depart
                ON trajets.agence_depart_id = depart.id
            INNER JOIN agences AS arrivee
                ON trajets.agence_arrivee_id = arrivee.id
            WHERE trajets.id = :trip_id
                AND trajets.user_id = :user_id
            LIMIT 1
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'trip_id' => $tripId,
            'user_id' => $userId,
        ]);

        return $statement->fetch();
    }

    /**
     * Récupère un trajet pour l'administration.
     *
     * @param int $tripId Identifiant du trajet.
     *
     * @return array<string, mixed>|false
     */
    public function getById(int $tripId): array|false
    {
        $connection = Database::getConnection();

        $sql = "
            SELECT *
            FROM trajets
            WHERE id = :trip_id
            LIMIT 1
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'trip_id' => $tripId,
        ]);

        return $statement->fetch();
    }

    /**
     * Vérifie les données communes à la création et à la modification.
     *
     * @param int $departureAgencyId Agence de départ.
     * @param int $arrivalAgencyId Agence d'arrivée.
     * @param string $departureDateTime Date de départ.
     * @param string $arrivalDateTime Date d'arrivée.
     * @param int $totalSeats Nombre total de places.
     *
     * @return array{departure: DateTimeImmutable, arrival: DateTimeImmutable}
     *
     * @throws InvalidArgumentException Si les données sont invalides.
     */
    private function validateTripData(
        int $departureAgencyId,
        int $arrivalAgencyId,
        string $departureDateTime,
        string $arrivalDateTime,
        int $totalSeats
    ): array {
        if ($departureAgencyId <= 0 || $arrivalAgencyId <= 0) {
            throw new InvalidArgumentException(
                "Les agences sélectionnées sont invalides."
            );
        }

        if ($departureAgencyId === $arrivalAgencyId) {
            throw new InvalidArgumentException(
                "Les agences de départ et d'arrivée doivent être différentes."
            );
        }

        if ($totalSeats <= 0) {
            throw new InvalidArgumentException(
                "Le nombre de places doit être supérieur à zéro."
            );
        }

        if ($departureDateTime === '' || $arrivalDateTime === '') {
            throw new InvalidArgumentException(
                "Les dates du trajet sont obligatoires."
            );
        }

        try {
            $departure = new DateTimeImmutable($departureDateTime);
            $arrival = new DateTimeImmutable($arrivalDateTime);
        } catch (Exception $exception) {
            throw new InvalidArgumentException(
                "Les dates du trajet sont invalides."
            );
        }

        if ($arrival < $departure) {
            throw new InvalidArgumentException(
                "La date d'arrivée ne peut pas être antérieure à la date de départ."
            );
        }

        return [
            'departure' => $departure,
            'arrival' => $arrival,
        ];
    }

    /**
     * Vérifie que les agences existent.
     *
     * @param int $departureAgencyId Agence de départ.
     * @param int $arrivalAgencyId Agence d'arrivée.
     *
     * @return void
     *
     * @throws InvalidArgumentException Si une agence n'existe pas.
     */
    private function validateAgencies(
        int $departureAgencyId,
        int $arrivalAgencyId
    ): void {
        $connection = Database::getConnection();

        $statement = $connection->prepare("
            SELECT COUNT(*)
            FROM agences
            WHERE id IN (:departure_id, :arrival_id)
        ");

        $statement->execute([
            'departure_id' => $departureAgencyId,
            'arrival_id' => $arrivalAgencyId,
        ]);

        if ((int) $statement->fetchColumn() !== 2) {
            throw new InvalidArgumentException(
                "Une des agences sélectionnées n'existe pas."
            );
        }
    }

    /**
     * Crée un trajet.
     *
     * @param int $userId Identifiant de l'auteur.
     * @param int $departureAgencyId Agence de départ.
     * @param int $arrivalAgencyId Agence d'arrivée.
     * @param string $departureDateTime Date de départ.
     * @param string $arrivalDateTime Date d'arrivée.
     * @param int $totalSeats Nombre de places.
     *
     * @return int Identifiant du trajet créé.
     */
    public function create(
        int $userId,
        int $departureAgencyId,
        int $arrivalAgencyId,
        string $departureDateTime,
        string $arrivalDateTime,
        int $totalSeats
    ): int {
        if ($userId <= 0) {
            throw new InvalidArgumentException(
                "L'auteur du trajet est invalide."
            );
        }

        $dates = $this->validateTripData(
            $departureAgencyId,
            $arrivalAgencyId,
            $departureDateTime,
            $arrivalDateTime,
            $totalSeats
        );

        $this->validateAgencies(
            $departureAgencyId,
            $arrivalAgencyId
        );

        $connection = Database::getConnection();

        $sql = "
            INSERT INTO trajets (
                user_id,
                agence_depart_id,
                agence_arrivee_id,
                date_heure_depart,
                date_heure_arrivee,
                nombre_places_total,
                nombre_places_disponibles
            ) VALUES (
                :user_id,
                :departure_id,
                :arrival_id,
                :departure_date,
                :arrival_date,
                :total_seats,
                :available_seats
            )
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'user_id' => $userId,
            'departure_id' => $departureAgencyId,
            'arrival_id' => $arrivalAgencyId,
            'departure_date' => $dates['departure']->format('Y-m-d H:i:s'),
            'arrival_date' => $dates['arrival']->format('Y-m-d H:i:s'),
            'total_seats' => $totalSeats,
            'available_seats' => $totalSeats,
        ]);

        return (int) $connection->lastInsertId();
    }

    /**
     * Modifie un trajet appartenant à un employé.
     *
     * @param int $tripId Identifiant du trajet.
     * @param int $userId Identifiant de l'auteur.
     * @param int $departureAgencyId Agence de départ.
     * @param int $arrivalAgencyId Agence d'arrivée.
     * @param string $departureDateTime Date de départ.
     * @param string $arrivalDateTime Date d'arrivée.
     * @param int $totalSeats Nombre total de places.
     *
     * @return bool
     */
    public function updateForUser(
        int $tripId,
        int $userId,
        int $departureAgencyId,
        int $arrivalAgencyId,
        string $departureDateTime,
        string $arrivalDateTime,
        int $totalSeats
    ): bool {
        return $this->updateTrip(
            $tripId,
            $userId,
            $departureAgencyId,
            $arrivalAgencyId,
            $departureDateTime,
            $arrivalDateTime,
            $totalSeats
        );
    }

    /**
     * Modifie un trajet pour l'administrateur.
     *
     * @param int $tripId Identifiant du trajet.
     * @param int $userId Identifiant de l'auteur.
     * @param int $departureAgencyId Agence de départ.
     * @param int $arrivalAgencyId Agence d'arrivée.
     * @param string $departureDateTime Date de départ.
     * @param string $arrivalDateTime Date d'arrivée.
     * @param int $totalSeats Nombre total de places.
     *
     * @return bool
     */
    public function updateForAdmin(
        int $tripId,
        int $userId,
        int $departureAgencyId,
        int $arrivalAgencyId,
        string $departureDateTime,
        string $arrivalDateTime,
        int $totalSeats
    ): bool {
        return $this->updateTrip(
            $tripId,
            $userId,
            $departureAgencyId,
            $arrivalAgencyId,
            $departureDateTime,
            $arrivalDateTime,
            $totalSeats
        );
    }

    /**
     * Effectue la modification d'un trajet.
     *
     * @param int $tripId Identifiant du trajet.
     * @param int $userId Identifiant de l'auteur.
     * @param int $departureAgencyId Agence de départ.
     * @param int $arrivalAgencyId Agence d'arrivée.
     * @param string $departureDateTime Date de départ.
     * @param string $arrivalDateTime Date d'arrivée.
     * @param int $totalSeats Nombre de places.
     *
     * @return bool
     */
    private function updateTrip(
        int $tripId,
        int $userId,
        int $departureAgencyId,
        int $arrivalAgencyId,
        string $departureDateTime,
        string $arrivalDateTime,
        int $totalSeats
    ): bool {
        if ($tripId <= 0 || $userId <= 0) {
            throw new InvalidArgumentException(
                "Les identifiants sont invalides."
            );
        }

        $dates = $this->validateTripData(
            $departureAgencyId,
            $arrivalAgencyId,
            $departureDateTime,
            $arrivalDateTime,
            $totalSeats
        );

        $this->validateAgencies(
            $departureAgencyId,
            $arrivalAgencyId
        );

        $connection = Database::getConnection();

        $connection->beginTransaction();

        try {
            $statement = $connection->prepare("
                SELECT nombre_places_total, nombre_places_disponibles
                FROM trajets
                WHERE id = :trip_id AND user_id = :user_id
                FOR UPDATE
            ");

            $statement->execute([
                'trip_id' => $tripId,
                'user_id' => $userId,
            ]);

            $trip = $statement->fetch();

            if ($trip === false) {
                throw new InvalidArgumentException(
                    "Le trajet demandé est introuvable."
                );
            }

            $occupiedSeats =
                (int) $trip['nombre_places_total']
                - (int) $trip['nombre_places_disponibles'];

            if ($totalSeats < $occupiedSeats) {
                throw new InvalidArgumentException(
                    "Le nombre total de places ne peut pas être inférieur au nombre de places déjà occupées."
                );
            }

            $sql = "
                UPDATE trajets
                SET
                    agence_depart_id = :departure_id,
                    agence_arrivee_id = :arrival_id,
                    date_heure_depart = :departure_date,
                    date_heure_arrivee = :arrival_date,
                    nombre_places_total = :total_seats,
                    nombre_places_disponibles = :available_seats
                WHERE id = :trip_id
            ";

            $statement = $connection->prepare($sql);

            $statement->execute([
                'departure_id' => $departureAgencyId,
                'arrival_id' => $arrivalAgencyId,
                'departure_date' => $dates['departure']->format('Y-m-d H:i:s'),
                'arrival_date' => $dates['arrival']->format('Y-m-d H:i:s'),
                'total_seats' => $totalSeats,
                'available_seats' => $totalSeats - $occupiedSeats,
                'trip_id' => $tripId,
            ]);

            $connection->commit();

            return true;
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }

            throw $exception;
        }
    }

    /**
     * Supprime un trajet appartenant à un employé.
     *
     * @param int $tripId Identifiant du trajet.
     * @param int $userId Identifiant de l'auteur.
     *
     * @return bool
     */
    public function deleteForUser(int $tripId, int $userId): bool
    {
        return $this->deleteTrip($tripId, $userId);
    }

    /**
     * Supprime un trajet pour l'administrateur.
     *
     * @param int $tripId Identifiant du trajet.
     *
     * @return bool
     */
    public function deleteForAdmin(int $tripId): bool
    {
        if ($tripId <= 0) {
            throw new InvalidArgumentException(
                "L'identifiant du trajet est invalide."
            );
        }

        $connection = Database::getConnection();

        $statement = $connection->prepare("
            DELETE FROM trajets
            WHERE id = :trip_id
        ");

        $statement->execute([
            'trip_id' => $tripId,
        ]);

        return $statement->rowCount() === 1;
    }

    /**
     * Supprime un trajet appartenant à un utilisateur précis.
     *
     * @param int $tripId Identifiant du trajet.
     * @param int $userId Identifiant de l'auteur.
     *
     * @return bool
     */
    private function deleteTrip(int $tripId, int $userId): bool
    {
        if ($tripId <= 0 || $userId <= 0) {
            throw new InvalidArgumentException(
                "Les identifiants sont invalides."
            );
        }

        $connection = Database::getConnection();

        $statement = $connection->prepare("
            DELETE FROM trajets
            WHERE id = :trip_id AND user_id = :user_id
        ");

        $statement->execute([
            'trip_id' => $tripId,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }
}


