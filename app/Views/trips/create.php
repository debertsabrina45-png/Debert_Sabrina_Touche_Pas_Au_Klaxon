
<?php

/**
 * Formulaire de proposition d'un trajet.
 *
 * @package App\Views\Trips
 */

$agencies = $agencies ?? [];

?>

<div class="container py-4">

    <h2 class="mb-4">Proposer un trajet</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        >

        <h3 class="h5 mb-3">Informations de l'employé</h3>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input
                type="text"
                class="form-control"
                id="nom"
                value="<?= htmlspecialchars($_SESSION['user']['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                readonly
            >
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input
                type="text"
                class="form-control"
                id="prenom"
                value="<?= htmlspecialchars($_SESSION['user']['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                readonly
            >
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input
                type="tel"
                class="form-control"
                id="telephone"
                value="<?= htmlspecialchars($_SESSION['user']['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                readonly
            >
        </div>

        <div class="mb-4">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input
                type="email"
                class="form-control"
                id="email"
                value="<?= htmlspecialchars($_SESSION['user']['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                readonly
            >
        </div>

        <hr>

        <h3 class="h5 mb-3">Informations du trajet</h3>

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
                    <option value="<?= (int) $agency['id'] ?>">
                        <?= htmlspecialchars($agency['ville'], ENT_QUOTES, 'UTF-8') ?>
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
                    <option value="<?= (int) $agency['id'] ?>">
                        <?= htmlspecialchars($agency['ville'], ENT_QUOTES, 'UTF-8') ?>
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
                required
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Proposer le trajet
        </button>

    </form>

</div>
