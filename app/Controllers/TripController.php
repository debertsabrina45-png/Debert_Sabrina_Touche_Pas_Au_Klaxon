
<?php

/**
 * Contrôleur de gestion des trajets.
 *
 * @package App\Controllers
 */

require_once __DIR__ . '/../Models/Trip.php';
require_once __DIR__ . '/../Models/Agency.php';

class TripController
{
    /**
     * Génère un jeton CSRF si nécessaire.
     *
     * @return void
     */
    private function generateCsrfToken(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    /**
     * Vérifie le jeton CSRF envoyé par un formulaire.
     *
     * @return bool
     */
    private function verifyCsrfToken(): bool
    {
        $csrfToken = $_POST['csrf_token'] ?? '';

        return is_string($csrfToken)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $csrfToken);
    }

    /**
     * Affiche la liste des trajets disponibles.
     *
     * @return void
     */
    public function index(): void
    {
        $tripModel = new Trip();
        $trips = $tripModel->getAvailableTrips();

        $pageTitle = 'Trajets - Touche pas au klaxon';

        ob_start();
        require __DIR__ . '/../Views/trips/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Affiche le formulaire et traite la création d'un trajet.
     *
     * @return void
     */
    public function create(): void
    {
        if (
            !isset($_SESSION['user'])
            || $_SESSION['user']['role'] !== 'employee'
        ) {
            header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=login');
            exit;
        }

        $this->generateCsrfToken();

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!$this->verifyCsrfToken()) {
                http_response_code(403);
                exit('Requête refusée : jeton de sécurité invalide.');
            }

            $departureAgencyId = filter_input(
                INPUT_POST,
                'agence_depart_id',
                FILTER_VALIDATE_INT
            );

            $arrivalAgencyId = filter_input(
                INPUT_POST,
                'agence_arrivee_id',
                FILTER_VALIDATE_INT
            );

            $departureDateTime = $_POST['date_heure_depart'] ?? '';
            $arrivalDateTime = $_POST['date_heure_arrivee'] ?? '';

            $totalSeats = filter_input(
                INPUT_POST,
                'nombre_places_total',
                FILTER_VALIDATE_INT
            );

            try {
                if (
                    $departureAgencyId === false || $departureAgencyId === null
                    || $arrivalAgencyId === false || $arrivalAgencyId === null
                    || $totalSeats === false || $totalSeats === null
                    || !is_string($departureDateTime)
                    || !is_string($arrivalDateTime)
                ) {
                    throw new InvalidArgumentException(
                        'Veuillez vérifier les informations saisies.'
                    );
                }

                $tripModel = new Trip();

                $tripModel->create(
                    (int) $_SESSION['user']['id'],
                    $departureAgencyId,
                    $arrivalAgencyId,
                    $departureDateTime,
                    $arrivalDateTime,
                    $totalSeats
                );

                header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips');
                exit;

            } catch (InvalidArgumentException $exception) {
                $error = $exception->getMessage();
            }
        }

        $agencyModel = new Agency();
        $agencies = $agencyModel->getAll();

        $pageTitle = 'Proposer un trajet - Touche pas au klaxon';

        ob_start();
        require __DIR__ . '/../Views/trips/create.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Affiche le formulaire et traite la modification d'un trajet.
     *
     * @return void
     */
    public function edit(): void
    {
        if (
            !isset($_SESSION['user'])
            || $_SESSION['user']['role'] !== 'employee'
        ) {
            header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=login');
            exit;
        }

        $this->generateCsrfToken();

        $tripId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($tripId === false || $tripId === null || $tripId <= 0) {
            http_response_code(404);
            echo 'Trajet introuvable.';
            return;
        }

        $tripModel = new Trip();
        $userId = (int) $_SESSION['user']['id'];

        $trip = $tripModel->getByIdForUser($tripId, $userId);

        if ($trip === false) {
            http_response_code(404);
            echo 'Trajet introuvable ou vous ne possédez pas ce trajet.';
            return;
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!$this->verifyCsrfToken()) {
                http_response_code(403);
                exit('Requête refusée : jeton de sécurité invalide.');
            }

            $departureAgencyId = filter_input(
                INPUT_POST,
                'agence_depart_id',
                FILTER_VALIDATE_INT
            );

            $arrivalAgencyId = filter_input(
                INPUT_POST,
                'agence_arrivee_id',
                FILTER_VALIDATE_INT
            );

            $departureDateTime = $_POST['date_heure_depart'] ?? '';
            $arrivalDateTime = $_POST['date_heure_arrivee'] ?? '';

            $totalSeats = filter_input(
                INPUT_POST,
                'nombre_places_total',
                FILTER_VALIDATE_INT
            );

            try {
                if (
                    $departureAgencyId === false || $departureAgencyId === null
                    || $arrivalAgencyId === false || $arrivalAgencyId === null
                    || $totalSeats === false || $totalSeats === null
                    || !is_string($departureDateTime)
                    || !is_string($arrivalDateTime)
                ) {
                    throw new InvalidArgumentException(
                        'Veuillez vérifier les informations saisies.'
                    );
                }

                $tripModel->updateForUser(
                    $tripId,
                    $userId,
                    $departureAgencyId,
                    $arrivalAgencyId,
                    $departureDateTime,
                    $arrivalDateTime,
                    $totalSeats
                );

                header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips');
                exit;

            } catch (InvalidArgumentException $exception) {
                $error = $exception->getMessage();
            }

            $trip = $tripModel->getByIdForUser($tripId, $userId);

            if ($trip === false) {
                http_response_code(404);
                echo 'Trajet introuvable.';
                return;
            }
        }

        $agencyModel = new Agency();
        $agencies = $agencyModel->getAll();

        $pageTitle = 'Modifier un trajet - Touche pas au klaxon';

        ob_start();
        require __DIR__ . '/../Views/trips/edit.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Supprime un trajet appartenant à l'employé connecté.
     *
     * @return void
     */
    public function delete(): void
    {
        if (
            !isset($_SESSION['user'])
            || $_SESSION['user']['role'] !== 'employee'
        ) {
            header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Méthode non autorisée.';
            return;
        }

        if (!$this->verifyCsrfToken()) {
            http_response_code(403);
            exit('Requête refusée : jeton de sécurité invalide.');
        }

        $tripId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($tripId === false || $tripId === null || $tripId <= 0) {
            http_response_code(404);
            echo 'Trajet introuvable.';
            return;
        }

        $tripModel = new Trip();

        $deleted = $tripModel->deleteForUser(
            $tripId,
            (int) $_SESSION['user']['id']
        );

        if (!$deleted) {
            http_response_code(404);
            echo 'Trajet introuvable ou vous ne possédez pas ce trajet.';
            return;
        }

        header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips');
        exit;
    }
}
