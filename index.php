<?php
/**
 * Page d'accueil.
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';
require_once __DIR__ . '/fonctions/afficherCarteAccueil.php';
require_once __DIR__ . '/fonctions/urlVersionnee.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$connecte = $idUtilisateur !== null;

// Un visiteur passe par la connexion, puis arrive directement sur la page demandée
$lienCompte     = $connecte ? 'compte.php' : 'connexion.php?retour=compte.php';
$lienParametres = $connecte ? 'parametres.php' : 'connexion.php?retour=parametres.php';

$preferences = chargerPreferences($pdo, $idUtilisateur);

// Easter eggs : une fois sur 1 000, le logo a le A et le R inversés (« Cubraium ») ;
// le 31 octobre, le cube devient une citrouille ; en décembre, il neige
$logoAccueil  = random_int(1, 1000) === 1 ? 'images/logo-cubraium.webp' : 'images/logo-cubarium.webp';
$cubeAccueil  = date('m-d') === '10-31' ? 'images/citrouille-accueil.webp' : 'images/cube-accueil.webp';
$classeNeige  = date('m') === '12' ? ' accueil--neige' : '';
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cubarium – Tutoriels de construction Minecraft en 3D</title>
        <meta name="description" content="Explore en 3D les structures officielles et les créations de la communauté Minecraft, et apprends à les reproduire couche par couche.">
        <link rel="preload" href="fonts/PixelifySans-VariableFont_wght.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
    </head>
    <body class="page-accueil<?= $classeNeige ?>">
        <!-- Cascade d'eau décorative le long du bord gauche (animation coupée par « Réduire les animations »).
             Des objets Minecraft y tombent (js/accueilCascade.js), sauf en mode économie de données -->
        <div class="accueil-cascade" aria-hidden="true" data-objets="<?= $preferences['economieDonnees'] ? 'non' : 'oui' ?>"></div>
        <?php afficherEnTete($pdo, $idUtilisateur); ?>

<main class="accueil-contenu" id="contenu">

  <!-- ===== Présentation ===== -->
  <section class="accueil-presentation" aria-labelledby="titreAccueil">
    <div class="accueil-marque">
      <!-- Le cube se mine en cliquant dessus (easter egg, js/accueil.js) -->
      <img src="<?= e(urlVersionnee($cubeAccueil)) ?>" alt="" class="accueil-cube" width="160" height="176">

      <div class="accueil-titre-zone">
        <h1 class="accueil-titre" id="titreAccueil">
          <img src="<?= e(urlVersionnee($logoAccueil)) ?>" alt="Cubarium" class="accueil-logo" width="2048" height="321">
        </h1>

        <!-- Petite phrase penchée, comme sur l'écran titre de Minecraft (changée au hasard par js/accueil.js) -->
        <p class="accueil-phrase" id="phraseAccueil" aria-hidden="true">Visite en 3D !</p>
      </div>
    </div>

    <div class="accueil-encadre">
      <p class="accueil-description">
        Le site dédié aux tutoriels de construction Minecraft. Explore en 3D les structures officielles
        et les créations de la communauté, et apprends à les reproduire sur ton monde,
        sans avoir à lancer le jeu !
      </p>
      <img src="<?= e(urlVersionnee('images/coeur.webp')) ?>" alt="" class="accueil-coeur" width="40" height="40">
    </div>
  </section>

  <!-- ===== Accès rapides ===== -->
  <section class="accueil-cartes" aria-label="Accès rapides">
    <?php
      afficherCarteAccueil(
          'Mon compte',
          $connecte
              ? 'Retrouve tes créations et gère tes préférences.'
              : 'Connecte-toi pour retrouver tes créations et gérer tes préférences.',
          $lienCompte,
          'images/coffre.webp'
      );
      afficherCarteAccueil(
          'Explorer les tutoriels',
          'Suis des tutoriels de construction en 3D offerts par la communauté, et partage les tiens !',
          'tutos.php',
          'images/etabli.webp',
          true
      );
      afficherCarteAccueil(
          'Paramètres',
          'Personnalise ton expérience sur le site !',
          $lienParametres,
          'images/bloc-redstone.webp'
      );
    ?>
  </section>
</main>

        <?php afficherPiedDePage(); ?>

        <script src="<?= e(urlVersionnee('js/accueil.js')) ?>"></script>
        <script src="<?= e(urlVersionnee('js/accueilCascade.js')) ?>" defer></script>
    </body>
</html>
