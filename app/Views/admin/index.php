
<?php

/**
 * Tableau de bord administrateur.
 *
 * @package App\Views\Admin
 */

?>

<div class="container py-4" id="haut-administration">

    <h2 class="mb-4">Espace administrateur</h2>

    <div class="alert alert-info" role="status">
        Bienvenue dans l'espace d'administration.
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- LISTE DES UTILISATEURS -->

    <section class="mb-5" id="utilisateurs">

        <h3 class="h4 mb-3">Liste des employés et administrateurs</h3>

        <?php if (empty($users)): ?>

            <p>Aucun utilisateur enregistré.</p>

        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Téléphone</th>
                            <th>Adresse e-mail</th>
                            <th>Rôle</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($user['telephone'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $user['role'] === 'admin' ? 'Administrateur' : 'Employé' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </section>

    <!-- GESTION DES AGENCES -->

    <section class="mb-5" id="agences">

        <h3 class="h4 mb-3">Gestion des agences</h3>

        <div class="card mb-4">
            <div class="card-body">

                <h4 class="h5 mb-3">Ajouter une nouvelle agence</h4>

                <form
                    action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=agency-create"
                    method="POST"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="mb-3">
                        <label for="ville" class="form-label">Nom de la ville</label>

                        <input
                            type="text"
                            class="form-control"
                            id="ville"
                            name="ville"
                            maxlength="100"
                            required
                            placeholder="Exemple : Grenoble"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Ajouter l'agence
                    </button>

                </form>

            </div>
        </div>

        <h4 class="h5 mb-3">Liste des agences</h4>

        <?php if (empty($agencies)): ?>

            <p>Aucune agence enregistrée.</p>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-striped table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>Identifiant</th>
                            <th>Ville</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($agencies as $agency): ?>

                            <tr>
                                <td><?= (int) $agency['id'] ?></td>

                                <td>
                                    <form
                                        action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=agency-update"
                                        method="POST"
                                        class="d-flex flex-wrap gap-2"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $agency['id'] ?>"
                                        >

                                        <input
                                            type="text"
                                            class="form-control"
                                            name="ville"
                                            value="<?= htmlspecialchars($agency['ville'], ENT_QUOTES, 'UTF-8') ?>"
                                            maxlength="100"
                                            required
                                            aria-label="Nom de la ville"
                                        >

                                        <button type="submit" class="btn btn-warning btn-sm">
                                            Modifier
                                        </button>

                                    </form>
                                </td>

                                <td>
                                    <form
                                        action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=agency-delete"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette agence ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $agency['id'] ?>"
                                        >

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Supprimer
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

    <!-- GESTION DES TRAJETS -->

    <section class="mb-5" id="gestion-trajets">

        <h3 class="h4 mb-3">Gestion des trajets</h3>

        <div class="card mb-4">

            <div class="card-body">

                <h4 class="h5 mb-3">Créer un nouveau trajet</h4>

                <?php if (empty($employees) || empty($agencies)): ?>

                    <div class="alert alert-warning">
                        Il faut disposer d'au moins un employé et de deux agences pour créer un trajet.
                    </div>

                <?php else: ?>

                    <form
                        action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin-trip-create"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <div class="mb-3">

                            <label for="user_id" class="form-label">
                                Employé responsable du trajet
                            </label>

                            <select
                                class="form-select"
                                id="user_id"
                                name="user_id"
                                required
                            >

                                <option value="">Choisir un employé</option>

                                <?php foreach ($employees as $employee): ?>

                                    <option value="<?= (int) $employee['id'] ?>">
                                        <?= htmlspecialchars(
                                            $employee['prenom'] . ' ' . $employee['nom'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="create_depart" class="form-label">
                                    Agence de départ
                                </label>

                                <select
                                    class="form-select"
                                    id="create_depart"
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

                            <div class="col-md-6 mb-3">

                                <label for="create_arrivee" class="form-label">
                                    Agence d'arrivée
                                </label>

                                <select
                                    class="form-select"
                                    id="create_arrivee"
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

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="create_depart_date" class="form-label">
                                    Date et heure de départ
                                </label>

                                <input
                                    type="datetime-local"
                                    class="form-control"
                                    id="create_depart_date"
                                    name="date_heure_depart"
                                    required
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label for="create_arrivee_date" class="form-label">
                                    Date et heure d'arrivée
                                </label>

                                <input
                                    type="datetime-local"
                                    class="form-control"
                                    id="create_arrivee_date"
                                    name="date_heure_arrivee"
                                    required
                                >

                            </div>

                        </div>

                        <div class="mb-3">

                            <label for="create_places" class="form-label">
                                Nombre total de places
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="create_places"
                                name="nombre_places_total"
                                min="1"
                                required
                            >

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Créer le trajet
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        </div>

        <!-- LISTE ET MODIFICATION DES TRAJETS -->

        <h4 class="h5 mb-3">Liste de tous les trajets</h4>

        <?php if (empty($trips)): ?>

            <div class="alert alert-secondary" role="status">
                Aucun trajet enregistré pour le moment.
            </div>

        <?php else: ?>

            <?php foreach ($trips as $trip): ?>

                <div class="card mb-4">

                    <div class="card-header">
                        <strong>
                            Trajet n°<?= (int) $trip['id'] ?>
                        </strong>
                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Auteur :</strong>
                            <?= htmlspecialchars(
                                $trip['auteur_prenom'] . ' ' . $trip['auteur_nom'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </p>

                        <form
                            action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin-trip-update"
                            method="POST"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $trip['id'] ?>"
                            >

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Agence de départ
                                    </label>

                                    <select
                                        class="form-select"
                                        name="agence_depart_id"
                                        required
                                    >

                                        <?php foreach ($agencies as $agency): ?>

                                            <option
                                                value="<?= (int) $agency['id'] ?>"
                                                <?= (int) $agency['id'] === (int) $trip['agence_depart_id'] ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars($agency['ville'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Agence d'arrivée
                                    </label>

                                    <select
                                        class="form-select"
                                        name="agence_arrivee_id"
                                        required
                                    >

                                        <?php foreach ($agencies as $agency): ?>

                                            <option
                                                value="<?= (int) $agency['id'] ?>"
                                                <?= (int) $agency['id'] === (int) $trip['agence_arrivee_id'] ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars($agency['ville'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Date et heure de départ
                                    </label>

                                    <input
                                        type="datetime-local"
                                        class="form-control"
                                        name="date_heure_depart"
                                        value="<?= htmlspecialchars(
                                            substr(str_replace(' ', 'T', $trip['date_heure_depart']), 0, 16),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        required
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Date et heure d'arrivée
                                    </label>

                                    <input
                                        type="datetime-local"
                                        class="form-control"
                                        name="date_heure_arrivee"
                                        value="<?= htmlspecialchars(
                                            substr(str_replace(' ', 'T', $trip['date_heure_arrivee']), 0, 16),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>"
                                        required
                                    >

                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Nombre total de places
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        name="nombre_places_total"
                                        min="1"
                                        value="<?= (int) $trip['nombre_places_total'] ?>"
                                        required
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Places actuellement disponibles
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        value="<?= (int) $trip['nombre_places_disponibles'] ?>"
                                        disabled
                                    >

                                </div>

                            </div>

                            <button type="submit" class="btn btn-warning">
                                Enregistrer les modifications
                            </button>

                        </form>

                        <hr>

                        <form
                            action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin-trip-delete"
                            method="POST"
                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?');"
                        >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $trip['id'] ?>"
                            >

                            <button type="submit" class="btn btn-danger">
                                Supprimer ce trajet
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</div>


