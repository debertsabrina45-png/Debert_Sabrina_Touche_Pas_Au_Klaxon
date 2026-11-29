
<?php

/**
 * Contrôleur de la page d'accueil.
 *
 * @package App\Controllers
 */

require_once __DIR__ . '/../Models/Trip.php';

class HomeController
{
    /**
     * Affiche la page d'accueil publique avec les trajets disponibles.
     *
     * @return void
     */
    public function index(): void
    {
        $tripModel = new Trip();
        $trips = $tripModel->getAvailableTrips();

        $pageTitle = 'Accueil - Touche pas au klaxon';

        ob_start();
        require __DIR__ . '/../Views/trips/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}
