
<?php

/**
 * Modèle de gestion des agences.
 *
 * @package App\Models
 */

require_once __DIR__ . '/../Core/Database.php';

class Agency
{
    /**
     * Récupère toutes les agences par ordre alphabétique.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $connection = Database::getConnection();

        $sql = "
            SELECT id, ville
            FROM agences
            ORDER BY ville ASC
        ";

        $statement = $connection->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ajoute une nouvelle agence.
     *
     * @param string $city Nom de la ville.
     *
     * @return int Identifiant de l'agence créée.
     *
     * @throws InvalidArgumentException Si le nom est invalide.
     */
    public function create(string $city): int
    {
        $city = trim($city);

        if ($city === '' || mb_strlen($city) > 100) {
            throw new InvalidArgumentException(
                "Le nom de la ville est obligatoire et ne doit pas dépasser 100 caractères."
            );
        }

        $connection = Database::getConnection();

        $sql = "
            INSERT INTO agences (ville)
            VALUES (:ville)
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'ville' => $city,
        ]);

        return (int) $connection->lastInsertId();
    }

    /**
     * Modifie le nom d'une agence.
     *
     * @param int $agencyId Identifiant de l'agence.
     * @param string $city Nouveau nom de la ville.
     *
     * @return bool Indique si une agence a été modifiée.
     *
     * @throws InvalidArgumentException Si les données sont invalides.
     */
    public function update(int $agencyId, string $city): bool
    {
        $city = trim($city);

        if ($agencyId <= 0) {
            throw new InvalidArgumentException(
                "L'identifiant de l'agence est invalide."
            );
        }

        if ($city === '' || mb_strlen($city) > 100) {
            throw new InvalidArgumentException(
                "Le nom de la ville est obligatoire et ne doit pas dépasser 100 caractères."
            );
        }

        $connection = Database::getConnection();

        $sql = "
            UPDATE agences
            SET ville = :ville
            WHERE id = :id
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'ville' => $city,
            'id' => $agencyId,
        ]);

        return $statement->rowCount() === 1;
    }

    /**
     * Supprime une agence.
     *
     * La suppression est refusée par la base de données
     * si des trajets utilisent encore cette agence.
     *
     * @param int $agencyId Identifiant de l'agence.
     *
     * @return bool Indique si une agence a été supprimée.
     *
     * @throws InvalidArgumentException Si l'identifiant est invalide.
     */
    public function delete(int $agencyId): bool
    {
        if ($agencyId <= 0) {
            throw new InvalidArgumentException(
                "L'identifiant de l'agence est invalide."
            );
        }

        $connection = Database::getConnection();

        $sql = "
            DELETE FROM agences
            WHERE id = :id
        ";

        $statement = $connection->prepare($sql);

        $statement->execute([
            'id' => $agencyId,
        ]);

        return $statement->rowCount() === 1;
    }
}
