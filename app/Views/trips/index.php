
<?php

/**
 * Liste des trajets disponibles.
 *
 * @package App\Views\Trips
 */

$isEmployee = isset($_SESSION['user'])
    && $_SESSION['user']['role'] === 'employee';

?>

<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <h2 class="mb-0">Trajets disponibles</h2>

        <?php if ($isEmployee): ?>

            <a
                href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trip-create"
                class="btn btn-primary"
            >
                Proposer un trajet
            </a>

        <?php endif; ?>

    </div>

    <?php if (empty($trips)): ?>

        <div class="alert alert-info" role="status">
            Aucun trajet disponible pour le moment.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($trips as $trip): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100">

                        <div class="card-body">

                            <h3 class="card-title h5">
                                <?= htmlspecialchars($trip['ville_depart'], ENT_QUOTES, 'UTF-8') ?>
                                →
                                <?= htmlspecialchars($trip['ville_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="card-text">
                                <strong>Départ :</strong>
                                <?= htmlspecialchars($trip['date_heure_depart'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="card-text">
                                <strong>Arrivée :</strong>
                                <?= htmlspecialchars($trip['date_heure_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="card-text">
                                <strong>Places disponibles :</strong>
                                <?= (int) $trip['nombre_places_disponibles'] ?>
                            </p>

                            <?php if ($isEmployee): ?>

                                <button
                                    type="button"
                                    class="btn btn-primary mb-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailsTrajet<?= (int) $trip['id'] ?>"
                                >
                                    Voir les détails
                                </button>

                                <?php if (
                                    (int) $trip['auteur_id'] === (int) $_SESSION['user']['id']
                                ): ?>

                                    <a
                                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trip-edit&id=<?= (int) $trip['id'] ?>"
                                        class="btn btn-warning mb-2"
                                    >
                                        Modifier
                                    </a>

                                    <form
                                        action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trip-delete&id=<?= (int) $trip['id'] ?>"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                        >

                                        <button type="submit" class="btn btn-danger">
                                            Supprimer
                                        </button>

                                    </form>

                                <?php endif; ?>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

                <?php if ($isEmployee): ?>

                    <div
                        class="modal fade"
                        id="detailsTrajet<?= (int) $trip['id'] ?>"
                        tabindex="-1"
                        aria-labelledby="titreDetails<?= (int) $trip['id'] ?>"
                        aria-hidden="true"
                    >

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <div class="modal-header">

                                    <h2
                                        class="modal-title fs-5"
                                        id="titreDetails<?= (int) $trip['id'] ?>"
                                    >
                                        Détails du trajet
                                    </h2>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Fermer"
                                    ></button>

                                </div>

                                <div class="modal-body">

                                    <p>
                                        <strong>Trajet :</strong>
                                        <?= htmlspecialchars($trip['ville_depart'], ENT_QUOTES, 'UTF-8') ?>
                                        →
                                        <?= htmlspecialchars($trip['ville_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p>
                                        <strong>Places totales :</strong>
                                        <?= (int) $trip['nombre_places_total'] ?>
                                    </p>

                                    <hr>

                                    <h3 class="h6">Personne à contacter</h3>

                                    <p>
                                        <strong>Nom :</strong>
                                        <?= htmlspecialchars($trip['auteur_nom'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p>
                                        <strong>Prénom :</strong>
                                        <?= htmlspecialchars($trip['auteur_prenom'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p>
                                        <strong>Téléphone :</strong>
                                        <?= htmlspecialchars($trip['auteur_telephone'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <p>
                                        <strong>E-mail :</strong>
                                        <a href="mailto:<?= htmlspecialchars($trip['auteur_email'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars($trip['auteur_email'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </p>

                                </div>

                                <div class="modal-footer">

                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        data-bs-dismiss="modal"
                                    >
                                        Fermer
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>
