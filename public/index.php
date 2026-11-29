
<?php

/**
 * Point d'entrée principal de l'application.
 *
 * @package App
 */

// Configuration de la session avant son démarrage.
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

session_start();

// Chargement des contrôleurs.
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/TripController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';

// Détermination de la page demandée.
$page = $_GET['page'] ?? 'home';

if (!is_string($page)) {
    http_response_code(400);
    exit('Requête invalide.');
}

// Gestion des pages.
switch ($page) {

    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'trips':
        $controller = new TripController();
        $controller->index();
        break;

    case 'trip-create':
        $controller = new TripController();
        $controller->create();
        break;

    case 'trip-edit':
        $controller = new TripController();
        $controller->edit();
        break;

    case 'trip-delete':
        $controller = new TripController();
        $controller->delete();
        break;

    case 'admin':
        $controller = new AdminController();
        $controller->index();
        break;

    case 'agency-create':
        $controller = new AdminController();
        $controller->createAgency();
        break;

    case 'agency-update':
        $controller = new AdminController();
        $controller->updateAgency();
        break;

    case 'agency-delete':
        $controller = new AdminController();
        $controller->deleteAgency();
        break;

    case 'admin-trip-create':
        $controller = new AdminController();
        $controller->createTrip();
        break;

    case 'admin-trip-update':
        $controller = new AdminController();
        $controller->updateTrip();
        break;

    case 'admin-trip-delete':
        $controller = new AdminController();
        $controller->deleteTrip();
        break;

    case 'home':
        $controller = new HomeController();
        $controller->index();
        break;

    default:
        http_response_code(404);
        echo 'Page introuvable.';
        break;
}

