
<?php

/**
 * Contrôleur de l'espace administrateur.
 *
 * @package App\Controllers
 */

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Agency.php';
require_once __DIR__ . '/../Models/Trip.php';

class AdminController
{
    /**
     * Vérifie que l'utilisateur connecté est administrateur.
     *
     * @return void
     */
    private function checkAdmin(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=login');
            exit;
        }

        if (
            !isset($_SESSION['user']['role'])
            || $_SESSION['user']['role'] !== 'admin'
        ) {
            header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips');
            exit;
        }
    }

    /**
     * Vérifie la validité du jeton CSRF.
     *
     * @return bool
     */
    private function verifyCsrfToken(): bool
    {
        $submittedToken = $_POST['csrf_token'] ?? null;
        $sessionToken = $_SESSION['csrf_token'] ?? null;

        return is_string($submittedToken)
            && is_string($sessionToken)
            && $sessionToken !== ''
            && hash_equals($sessionToken, $submittedToken);
    }

    /**
     * Vérifie le jeton CSRF et redirige si nécessaire.
     *
     * @return void
     */
    private function checkCsrfToken(): void
    {
        if (!$this->verifyCsrfToken()) {
            $_SESSION['admin_error'] =
                'Votre session a expiré ou votre formulaire est invalide. Veuillez réessayer.';
            $this->redirectAdmin();
        }
    }

    /**
     * Redirige vers le tableau de bord administrateur.
     *
     * @return void
     */
    private function redirectAdmin(): void
    {
        header('Location: /Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin');
        exit;
    }

    /**
     * Affiche le tableau de bord administrateur.
     *
     * @return void
     */
    public function index(): void
    {
        $this->checkAdmin();

        if (
            !isset($_SESSION['csrf_token'])
            || !is_string($_SESSION['csrf_token'])
            || $_SESSION['csrf_token'] === ''
        ) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $userModel = new User();
        $agencyModel = new Agency();
        $tripModel = new Trip();

        $users = $userModel->getAll();
        $employees = $userModel->getEmployees();
        $agencies = $agencyModel->getAll();
        $trips = $tripModel->getAll();

        $error = $_SESSION['admin_error'] ?? null;
        $success = $_SESSION['admin_success'] ?? null;

        unset($_SESSION['admin_error'], $_SESSION['admin_success']);

        $pageTitle = 'Administration - Touche pas au klaxon';

        ob_start();

        require __DIR__ . '/../Views/admin/index.php';

        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    /**
     * Ajoute une agence.
     *
     * @return void
     */
    public function createAgency(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectAdmin();
        }

        $this->checkCsrfToken();

        $city = trim($_POST['ville'] ?? '');

        try {
            $agencyModel = new Agency();
            $agencyModel->create($city);

            $_SESSION['admin_success'] = 'L’agence a été ajoutée avec succès.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_error'] = $exception->getMessage();
        }

        $this->redirectAdmin();
    }

    /**
     * Modifie une agence.
     *
     * @return void
     */
    public function updateAgency(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectAdmin();
        }

        $this->checkCsrfToken();

        $agencyId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $city = trim($_POST['ville'] ?? '');

        try {
            if ($agencyId === false || $agencyId === null || $agencyId <= 0) {
                throw new InvalidArgumentException(
                    "L'identifiant de l'agence est invalide."
                );
            }

            $agencyModel = new Agency();
            $agencyModel->update($agencyId, $city);

            $_SESSION['admin_success'] = 'L’agence a été modifiée avec succès.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_error'] = $exception->getMessage();
        }

        $this->redirectAdmin();
    }

    /**
     * Supprime une agence.
     *
     * @return void
     */
    public function deleteAgency(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectAdmin();
        }

        $this->checkCsrfToken();

        $agencyId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        try {
            if ($agencyId === false || $agencyId === null || $agencyId <= 0) {
                throw new InvalidArgumentException(
                    "L'identifiant de l'agence est invalide."
                );
            }

            $agencyModel = new Agency();

            if (!$agencyModel->delete($agencyId)) {
                throw new InvalidArgumentException(
                    "Cette agence n'existe pas ou a déjà été supprimée."
                );
            }

            $_SESSION['admin_success'] = 'L’agence a été supprimée avec succès.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_error'] = $exception->getMessage();
        }

        $this->redirectAdmin();
    }

    /**
     * Crée un trajet depuis l'administration.
     *
     * @return void
     */
    public function createTrip(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectAdmin();
        }

        $this->checkCsrfToken();

        $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        $departureAgencyId = filter_input(INPUT_POST, 'agence_depart_id', FILTER_VALIDATE_INT);
        $arrivalAgencyId = filter_input(INPUT_POST, 'agence_arrivee_id', FILTER_VALIDATE_INT);
        $departureDateTime = $_POST['date_heure_depart'] ?? '';
        $arrivalDateTime = $_POST['date_heure_arrivee'] ?? '';
        $totalSeats = filter_input(INPUT_POST, 'nombre_places_total', FILTER_VALIDATE_INT);

        try {
            if (
                $userId === false || $userId === null || $userId <= 0
                || $departureAgencyId === false || $departureAgencyId === null
                || $arrivalAgencyId === false || $arrivalAgencyId === null
                || $totalSeats === false || $totalSeats === null
            ) {
                throw new InvalidArgumentException(
                    'Veuillez vérifier les informations saisies.'
                );
            }

            $userModel = new User();
            $employees = $userModel->getEmployees();

            $employeeExists = false;

            foreach ($employees as $employee) {
                if ((int) $employee['id'] === $userId) {
                    $employeeExists = true;
                    break;
                }
            }

            if (!$employeeExists) {
                throw new InvalidArgumentException(
                    'Veuillez sélectionner un employé valide.'
                );
            }

            $tripModel = new Trip();

            $tripModel->create(
                $userId,
                $departureAgencyId,
                $arrivalAgencyId,
                $departureDateTime,
                $arrivalDateTime,
                $totalSeats
            );

            $_SESSION['admin_success'] = 'Le trajet a été créé avec succès.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_error'] = $exception->getMessage();
        }

        $this->redirectAdmin();
    }

    /**
     * Modifie un trajet depuis l'administration.
     *
     * @return void
     */
    public function updateTrip(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectAdmin();
        }

        $this->checkCsrfToken();

        $tripId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $departureAgencyId = filter_input(INPUT_POST, 'agence_depart_id', FILTER_VALIDATE_INT);
        $arrivalAgencyId = filter_input(INPUT_POST, 'agence_arrivee_id', FILTER_VALIDATE_INT);
        $departureDateTime = $_POST['date_heure_depart'] ?? '';
        $arrivalDateTime = $_POST['date_heure_arrivee'] ?? '';
        $totalSeats = filter_input(INPUT_POST, 'nombre_places_total', FILTER_VALIDATE_INT);

        try {
            if (
                $tripId === false || $tripId === null || $tripId <= 0
                || $departureAgencyId === false || $departureAgencyId === null
                || $arrivalAgencyId === false || $arrivalAgencyId === null
                || $totalSeats === false || $totalSeats === null
            ) {
                throw new InvalidArgumentException(
                    'Veuillez vérifier les informations saisies.'
                );
            }

            $tripModel = new Trip();
            $trip = $tripModel->getById($tripId);

            if ($trip === false) {
                throw new InvalidArgumentException('Ce trajet est introuvable.');
            }

            $tripModel->updateForAdmin(
                $tripId,
                (int) $trip['user_id'],
                $departureAgencyId,
                $arrivalAgencyId,
                $departureDateTime,
                $arrivalDateTime,
                $totalSeats
            );

            $_SESSION['admin_success'] = 'Le trajet a été modifié avec succès.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_error'] = $exception->getMessage();
        }

        $this->redirectAdmin();
    }

    /**
     * Supprime un trajet depuis l'administration.
     *
     * @return void
     */
    public function deleteTrip(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectAdmin();
        }

        $this->checkCsrfToken();

        $tripId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        try {
            if ($tripId === false || $tripId === null || $tripId <= 0) {
                throw new InvalidArgumentException(
                    "L'identifiant du trajet est invalide."
                );
            }

            $tripModel = new Trip();

            if (!$tripModel->deleteForAdmin($tripId)) {
                throw new InvalidArgumentException(
                    "Ce trajet n'existe pas ou a déjà été supprimé."
                );
            }

            $_SESSION['admin_success'] = 'Le trajet a été supprimé avec succès.';
        } catch (InvalidArgumentException $exception) {
            $_SESSION['admin_error'] = $exception->getMessage();
        }

        $this->redirectAdmin();
    }
}
