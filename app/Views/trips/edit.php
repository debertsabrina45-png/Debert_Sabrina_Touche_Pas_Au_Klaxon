
<?php

/**
 * Formulaire de modification d'un trajet.
 *
 * @package App\Views\Trips
 */

// Valeurs par défaut pour éviter les variables non définies.
$trip = $trip ?? [];
$agencies = $agencies ?? [];

// Sécurisation des données du trajet.
$tripId = (int) ($trip['id'] ?? 0);
$agencyDepartureId = (int) ($trip['agence_depart_id'] ?? 0);
$agencyArrivalId = (int) ($trip['agence_arrivee_id'] ?? 0);
$totalSeats = (int) ($trip['nombre_places_total'] ?? 1);

$departureDate = !empty($trip['date_heure_depart'])
    ? date('Y-m-d\TH:i', strtotime((string) $trip['date_heure_depart']))
    : '';

$arrivalDate = !empty($trip['date_heure_arrivee'])
    ? date('Y-m-d\TH:i', strtotime((string) $trip['date_heure_arrivee']))
    : '';

?>

<div class="container py-4">

    <h2 class="mb-4">Modifier un trajet</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($tripId > 0): ?>

        <form
            action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trip-edit&id=<?= $tripId ?>"
            method="POST"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="mb-3">
                <label for="agence_depart" class="form-label">
                    Agence de départ
                </label>

                <select
                    class="form-select"
                    id="agence_depart"
                    name="agence_depart_id"
                    required
                >
                    <option value="">Choisir une agence</option>

                    <?php foreach ($agencies as $agency): ?>
                        <option
                            value="<?= (int) $agency['id'] ?>"
                            <?= $agencyDepartureId === (int) $agency['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars((string) $agency['ville'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label for="agence_arrivee" class="form-label">
                    Agence d'arrivée
                </label>

                <select
                    class="form-select"
                    id="agence_arrivee"
                    name="agence_arrivee_id"
                    required
                >
                    <option value="">Choisir une agence</option>

                    <?php foreach ($agencies as $agency): ?>
                        <option
                            value="<?= (int) $agency['id'] ?>"
                            <?= $agencyArrivalId === (int) $agency['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars((string) $agency['ville'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label for="date_depart" class="form-label">
                    Date et heure de départ
                </label>

                <input
                    type="datetime-local"
                    class="form-control"
                    id="date_depart"
                    name="date_heure_depart"
                    value="<?= htmlspecialchars($departureDate, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="date_arrivee" class="form-label">
                    Date et heure d'arrivée
                </label>

                <input
                    type="datetime-local"
                    class="form-control"
                    id="date_arrivee"
                    name="date_heure_arrivee"
                    value="<?= htmlspecialchars($arrivalDate, ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="places" class="form-label">
                    Nombre total de places
                </label>

                <input
                    type="number"
                    class="form-control"
                    id="places"
                    name="nombre_places_total"
                    min="1"
                    value="<?= $totalSeats ?>"
                    required
                >
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

                <a
                    href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips"
                    class="btn btn-secondary"
                >
                    Annuler
                </a>

            </div>

        </form>

    <?php else: ?>

        <div class="alert alert-danger" role="alert">
            Impossible de charger les informations du trajet.
        </div>

        <a
            href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips"
            class="btn btn-secondary"
        >
            Retour aux trajets
        </a>

    <?php endif; ?>

</div>
