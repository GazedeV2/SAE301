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

// Utilisateur connecté (null si visiteur)
$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$utilisateur   = $idUtilisateur;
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
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
</head>
<body class="page-404">

    <header class="pc-entete">
        <a href="index.php" class="pc-entete__logo">
            <img src="images/logo_simple.webp" alt="" class="pc-entete__cube" width="32" height="32">
            <span class="pc-entete__nom">Cubarium</span>
        </a>

        <div class="pc-entete__actions">
            <?php if ($idUtilisateur): ?>
                <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, ''); ?>
            <?php endif; ?>

            <?php if (!empty($utilisateur)): ?>
                <a href="deconnexion.php" class="pc-entete__bouton">Déconnexion</a>
            <?php else: ?>
                <a href="connexion.php" class="pc-entete__bouton">Se connecter/S'inscrire</a>
            <?php endif; ?>

            <a href="notifications.php" class="pc-entete__cloche" aria-label="Notifications">
                <img src="images/icone_cloche.webp" alt="" width="32" height="32">
            </a>
        </div>
    </header>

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

    <footer class="pc-pied">
        <div class="pc-pied__colonnes">
            <div>
                <h2 class="pc-pied__titre">Règles de la communauté</h2>
                <ul class="pc-pied__liens">
                    <li><a href="reglement.php">Règlement</a></li>
                </ul>
            </div>
            <div>
                <h2 class="pc-pied__titre">Informations légales</h2>
                <ul class="pc-pied__liens">
                    <li><a href="mentions-legales.php">Mentions légales</a></li>
                    <li><a href="cgu.php">Conditions générales d'utilisation</a></li>
                    <li><a href="confidentialite.php">Politique de confidentialité</a></li>
                </ul>
            </div>
            <div>
                <h2 class="pc-pied__titre">À propos</h2>
                <ul class="pc-pied__liens">
                    <li><a href="a-propos.php">Le Puy en Velay</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>

        <div class="pc-pied__bas">
            <div class="pc-pied__bas-contenu">
                <p>Cubarium · projet étudiant non commercial</p>
                <p>Non affilié à Mojang ni Microsoft</p>
            </div>
        </div>
    </footer>

</body>
</html>