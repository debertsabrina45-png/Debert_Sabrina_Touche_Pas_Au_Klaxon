
<?php

/**
 * Contrôleur de gestion de l'authentification.
 *
 * @package App\Controllers
 */

require_once __DIR__ . '/../Models/User.php';

class AuthController
{
    /**
     * Affiche et traite le formulaire de connexion.
     *
     * @return void
     */
    public function login(): void
    {
        $error = null;

        // Génération du jeton CSRF.
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        // Traitement du formulaire.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrfToken = $_POST['csrf_token'] ?? '';

            // Vérification du jeton CSRF.
            if (
                !is_string($csrfToken)
                || !hash_equals($_SESSION['csrf_token'], $csrfToken)
            ) {
                $error = 'Votre session a expiré. Veuillez réessayer.';
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } else {
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';

                if (!is_string($email) || !is_string($password)) {
                    $error = 'Les informations saisies sont invalides.';
                } else {
                    $email = trim($email);

                    if (
                        !filter_var($email, FILTER_VALIDATE_EMAIL)
                        || $password === ''
                    ) {
                        $error = 'Veuillez saisir une adresse e-mail et un mot de passe valides.';
                    } else {
                        $userModel = new User();
                        $user = $userModel->findByEmail($email);

                        if (
                            $user !== false
                            && password_verify($password, $user['password_hash'])
                        ) {
                            // Renouvellement de l'identifiant de session.
                            session_regenerate_id(true);

                            // Renouvellement du jeton CSRF.
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                            // Enregistrement des informations de l'utilisateur.
                            $_SESSION['user'] = [
                                'id' => (int) $user['id'],
                                'nom' => $user['nom'],
                                'prenom' => $user['prenom'],
                                'telephone' => $user['telephone'],
                                'email' => $user['email'],
                                'role' => $user['role'],
                            ];

                            header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/');
                            exit;
                        }

                        $error = 'Adresse e-mail ou mot de passe incorrect.';
                    }
                }
            }
        }

        // Affichage de la page de connexion.
        $pageTitle = 'Connexion - Touche pas au klaxon';

        ob_start();
        require __DIR__ . '/../Views/auth/login.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Déconnecte l'utilisateur de manière sécurisée.
     *
     * @return void
     */
    public function logout(): void
    {
        // La déconnexion doit obligatoirement utiliser POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        // Vérification du jeton CSRF.
        $csrfToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($csrfToken)
            || empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            http_response_code(403);
            exit('Requête refusée : jeton de sécurité invalide.');
        }

        // Suppression des données de session.
        $_SESSION = [];

        // Suppression du cookie de session.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'],
                ]
            );
        }

        // Destruction de la session.
        session_destroy();

        // Retour à la page de connexion.
        header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=login');
        exit;
    }
}

