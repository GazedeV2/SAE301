<?php
/**
 * Page d'accueil.
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/afficherCarteAccueil.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$connecte = $idUtilisateur !== null;

// Un visiteur passe par la connexion, puis arrive directement sur la page demandée
$lienCompte     = $connecte ? 'compte.php' : 'connexion.php?retour=compte.php';
$lienParametres = $connecte ? 'parametres.php' : 'connexion.php?retour=parametres.php';

$preferences = chargerPreferences($pdo, $idUtilisateur);
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cubarium – Tutoriels de construction Minecraft en 3D</title>
        <meta name="description" content="Explore en 3D les structures officielles et les créations de la communauté Minecraft, et apprends à les reproduire couche par couche.">
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, ''); ?>
        </header>
<main class="accueil">

  <!-- ===== Présentation ===== -->
  <section class="accueil__presentation" aria-labelledby="titreAccueil">
    <img src="img/cube-accueil.png" alt="" class="accueil__cube" width="160" height="160">

    <h1 class="accueil__titre" id="titreAccueil">
      <img src="img/logo-cubarium.png" alt="Cubarium" class="accueil__logo">
    </h1>

    <!-- Petite phrase penchée, comme sur l'écran titre de Minecraft (changée au hasard par js/accueil.js) -->
    <p class="accueil__phrase" id="phraseAccueil" aria-hidden="true">Visite en 3D !</p>

    <p class="accueil__description">
      Le site dédié aux tutoriels de construction Minecraft. Explore en 3D les structures officielles
      et les créations de la communauté, et apprends à les reproduire sur ton monde,
      sans avoir à lancer le jeu !
    </p>
  </section>

  <!-- ===== Accès rapides ===== -->
  <section class="accueil__cartes" aria-label="Accès rapides">
    <?php
      afficherCarteAccueil(
          'Mon compte',
          $connecte
              ? 'Retrouve tes créations et gère tes préférences.'
              : 'Connecte-toi pour retrouver tes créations et gérer tes préférences.',
          $lienCompte,
          'img/coffre.png'
      );
      afficherCarteAccueil(
          'Explorer les tutoriels',
          'Suis des tutoriels de construction en 3D offerts par la communauté, et partage les tiens !',
          'tutos.php',
          'img/etabli.png',
          true
      );
      afficherCarteAccueil(
          'Paramètres',
          'Personnalise ton expérience sur le site !',
          $lienParametres,
          'img/bloc-redstone.png'
      );
    ?>
  </section>
</main>
        <footer>

        </footer>

        <script src="js/accueil.js"></script>
    </body>
</html>
