
<?php

/**
 * Mise en page principale de l'application.
 *
 * Contient le header, le contenu des pages et le footer.
 *
 * @package App\Views\Layouts
 */

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Touche pas au klaxon : application interne de covoiturage entre les agences."
    >

    <link
        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/css/app.css"
        rel="stylesheet"
    >

    <title>
        <?= htmlspecialchars($pageTitle ?? 'Touche pas au klaxon', ENT_QUOTES, 'UTF-8') ?>
    </title>
</head>

<body>

    <?php
    $user = $_SESSION['user'] ?? null;
    $isAdmin = is_array($user) && ($user['role'] ?? '') === 'admin';
    $isEmployee = is_array($user) && ($user['role'] ?? '') === 'employee';

    $homeUrl = $isAdmin
        ? '/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin'
        : '/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips';
    ?>

    <header class="container py-3">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <a
                href="<?= $homeUrl ?>"
                class="text-decoration-none text-dark"
            >
                <span class="h3 mb-0">
                    TOUCHE PAS AU KLAXON
                </span>
            </a>

            <nav class="d-flex flex-wrap align-items-center gap-3">

                <?php if ($isAdmin): ?>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin"
                        class="text-decoration-none"
                    >
                        Administration
                    </a>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin#utilisateurs"
                        class="text-decoration-none"
                    >
                        Employés
                    </a>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin#agences"
                        class="text-decoration-none"
                    >
                        Agences
                    </a>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=admin#gestion-trajets"
                        class="text-decoration-none"
                    >
                        Gestion des trajets
                    </a>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips"
                        class="text-decoration-none"
                    >
                        Trajets
                    </a>

                <?php elseif ($isEmployee): ?>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips"
                        class="text-decoration-none"
                    >
                        Trajets
                    </a>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trip-create"
                        class="btn btn-primary btn-sm"
                    >
                        Proposer un trajet
                    </a>

                    <span>
                        Bonjour,
                        <?= htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8') ?>
                        <?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                <?php else: ?>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=trips"
                        class="text-decoration-none"
                    >
                        Trajets
                    </a>

                    <a
                        href="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=login"
                        class="btn btn-primary btn-sm"
                    >
                        Connexion
                    </a>

                <?php endif; ?>

                <?php if ($user !== null): ?>

                    <form
                        action="/Debert_Sabrina_Touche_Pas_Au_Klaxon/public/?page=logout"
                        method="POST"
                        class="m-0"
                    >
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <button
                            type="submit"
                            class="btn btn-outline-danger btn-sm"
                        >
                            Déconnexion
                        </button>
                    </form>

                <?php endif; ?>

            </nav>

        </div>

    </header>

    <main>
        <?= $content ?? '' ?>
    </main>

    <footer class="container py-4 text-center">

        <p class="mb-0">
            TOUCHE PAS AU KLAXON -
            &copy; <?= date('Y') ?> Tous droits réservés.
        </p>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
