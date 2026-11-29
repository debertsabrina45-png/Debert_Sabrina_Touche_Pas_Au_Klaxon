
<?php

/**
 * Modèle de gestion des utilisateurs.
 *
 * @package App\Models
 */

require_once __DIR__ . '/../Core/Database.php';

class User
{
    /**
     * Recherche un utilisateur à partir de son adresse e-mail.
     *
     * @param string $email Adresse e-mail de l'utilisateur.
     *
     * @return array<string, mixed>|false
     */
    public function findByEmail(string $email): array|false
    {
        $connection = Database::getConnection();

        $sql = '
            SELECT id, nom, prenom, telephone, email, password_hash, role
            FROM users
            WHERE email = :email
            LIMIT 1
        ';

        $statement = $connection->prepare($sql);
        $statement->execute([
            'email' => $email,
        ]);

        return $statement->fetch();
    }

    /**
     * Récupère tous les utilisateurs sans leurs mots de passe.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $connection = Database::getConnection();

        $sql = '
            SELECT id, nom, prenom, telephone, email, role
            FROM users
            ORDER BY nom ASC, prenom ASC
        ';

        $statement = $connection->query($sql);

        return $statement->fetchAll();
    }

    /**
     * Récupère uniquement les utilisateurs ayant le rôle employé.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEmployees(): array
    {
        $connection = Database::getConnection();

        $sql = '
            SELECT id, nom, prenom, telephone, email
            FROM users
            WHERE role = :role
            ORDER BY nom ASC, prenom ASC
        ';

        $statement = $connection->prepare($sql);
        $statement->execute([
            'role' => 'employee',
        ]);

        return $statement->fetchAll();
    }
}
