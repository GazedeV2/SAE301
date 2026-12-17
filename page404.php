<?php
// Page d'erreur 404 : le serveur renvoie bien le code 404 (pas 200)
http_response_code(404);

require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';
require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';
require_once __DIR__ . '/fonctions/urlVersionnee.php';

// Utilisateur connecté (null si visiteur)
$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$preferences   = $idUtilisateur ? chargerPreferences($pdo, $idUtilisateur) : [];

// URL réellement demandée
$urlDemandee = ($_SERVER['HTTP_HOST'] ?? 'cubarium.fr') . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur 404 – Page introuvable | Cubarium</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
</head>
<body class="page-404">

    <?php afficherEnTete($pdo, $idUtilisateur); ?>

    <main class="p404-contenu" id="contenu">
        <section class="p404-carte" aria-labelledby="titre-404">
            <div class="p404-blocs" role="img" aria-label="Un bloc manque dans une rangée de blocs de terre et de pierre">
                <img src="images/bloc_terre.webp" alt="" width="56" height="56">
                <img src="images/bloc_terre.webp" alt="" width="56" height="56">
                <img src="images/bloc_point_interrogation.webp" alt="" width="56" height="56" class="p404-bloc--mystere">
                <img src="images/bloc_terre.webp" alt="" width="56" height="56">
                <img src="images/bloc_pierre.webp" alt="" width="56" height="56">
                <img src="images/bloc_pierre.webp" alt="" width="56" height="56">
                <img src="images/bloc_pierre.webp" alt="" width="56" height="56">
                <img src="images/bloc_pierre.webp" alt="" width="56" height="56">
            </div>

            <p class="p404-code">Erreur 404</p>
            <h1 class="p404-titre" id="titre-404">Page introuvable !</h1>
            <p class="p404-texte">
                Il manque un bloc ici : cette page n'existe pas ou a été déplacée.
            </p>
            <code class="p404-url" id="url"><?= e($urlDemandee) ?></code>

            <div class="p404-actions">
                <a href="index.php" class="p404-btn p404-btn--principal">Retour à l'accueil</a>
                <a href="tutos.php" class="p404-btn p404-btn--secondaire">Voir les tutoriels</a>
            </div>
        </section>
    </main>

    <?php afficherPiedDePage(); ?>

</body>
</html>