<?php
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

const NB_PAR_SECTION = 8;

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/valeursDistinctes.php';
require_once __DIR__ . '/fonctions/chargerCreations.php';
require_once __DIR__ . '/fonctions/afficherSection.php';
require_once __DIR__ . '/fonctions/afficherSelect.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';

// Utilisateur connecté (null si visiteur)
$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;

/* =========================================================
   1. Valeurs possibles des filtres (lues dans la base)
   ========================================================= */
$options = [
    'dimension'  => valeursDistinctes($pdo, 'dimension'),
    'difficulte' => valeursDistinctes($pdo, 'difficulte'),
    'taille'     => ['Petite', 'Moyenne', 'Grande'],
];

// Tailles : toujours les 3, dans l'ordre, avec leurs limites
// (calculées à partir du plus grand côté du .nbt, voir js/analyserStructure.js)
$libellesTailles = [
    'Petite'  => 'Petite (jusqu\'à 32 blocs)',
    'Moyenne' => 'Moyenne (33 à 64 blocs)',
    'Grande'  => 'Grande (plus de 64 blocs)',
];

// Tranches de temps (tempsEstime est supposé en minutes)
$tranchesTemps = [
    'court' => ['libelle' => '-1 heure',      'sql' => 'c.tempsEstime < 60'],
    'moyen' => ['libelle' => '1 à 3 heures',  'sql' => 'c.tempsEstime BETWEEN 60 AND 180'],
    'long'  => ['libelle' => '+3 heures',     'sql' => 'c.tempsEstime > 180'],
];

/* =========================================================
   2. Lecture et validation des filtres envoyés (GET)
   ========================================================= */
$filtres = [
    'q'          => trim($_GET['q'] ?? ''),
    'dimension'  => $_GET['dimension']  ?? '',
    'difficulte' => $_GET['difficulte'] ?? '',
    'taille'     => $_GET['taille']     ?? '',
    'temps'      => $_GET['temps']      ?? '',
];

// On n'accepte que des valeurs qui existent vraiment
foreach (['dimension', 'difficulte', 'taille'] as $cle) {
    if (!in_array($filtres[$cle], $options[$cle], true)) {
        $filtres[$cle] = '';
    }
}
if (!isset($tranchesTemps[$filtres['temps']])) {
    $filtres['temps'] = '';
}

// Easter eggs de Minecraft (noms donnés à un animal dans le jeu) : la recherche ne filtre rien,
// mais « Dinnerbone » retourne les cartes et « jeb_ » les colore en arc-en-ciel
$recherche = $filtres['q'];   // texte affiché dans le champ
$easterEgg = ['dinnerbone' => 'tutos--dinnerbone', 'jeb_' => 'tutos--jeb'][mb_strtolower($recherche)] ?? '';
if ($easterEgg) {
    $filtres['q'] = '';
}

$aucunFiltre = !array_filter($filtres);

/* =========================================================
   3. Contenu de chaque section
   ========================================================= */

// Structures classiques : les presets
$classiques = chargerCreations($pdo, $filtres, $tranchesTemps, 'c.estPreset = 1', [], 'c.titre ASC');

// Les plus populaires : nombre de « j'aime », puis nombre de visites
$populaires = chargerCreations($pdo, $filtres, $tranchesTemps, '', [], 'nbAimes DESC, nbVisites DESC, c.dateCreation DESC');

$recommandations = [];
$favoris = [];

if ($idUtilisateur !== null) {
    // Mes recommandations : thèmes favoris ou niveau de l'utilisateur,
    // hors de ses propres créations et de ses favoris
    $recommandations = chargerCreations(
        $pdo, $filtres, $tranchesTemps,
        'c.idUtilisateur <> ?
         AND (c.categorie IN (SELECT tf.theme FROM themefavori tf WHERE tf.idUtilisateur = ?)
              OR c.difficulte = (SELECT p.niveau FROM preference p WHERE p.idUtilisateur = ?))
         AND c.idCreation NOT IN (SELECT f.idCreation FROM favori f WHERE f.idUtilisateur = ?)',
        [$idUtilisateur, $idUtilisateur, $idUtilisateur, $idUtilisateur],
        'nbAimes DESC, c.dateCreation DESC'
    );

    // Favoris : les plus récemment ajoutés d'abord
    $favoris = chargerCreations(
        $pdo, $filtres, $tranchesTemps,
        'f.idUtilisateur = ?', [$idUtilisateur],
        'f.dateAjout DESC',
        'JOIN favori f ON f.idCreation = c.idCreation'
    );
}

// Pour les selects : clé = valeur envoyée, valeur = texte affiché
$listeSimple = fn(array $v) => array_combine($v, $v) ?: [];
$listeTemps  = array_map(fn($t) => $t['libelle'], $tranchesTemps);

// Préférences d'affichage (valeurs par défaut pour un visiteur)
$preferences = chargerPreferences($pdo, $idUtilisateur);
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tutoriels – Cubarium</title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
    </head>
    <body class="page-tutos">
        <?php afficherEnTete($pdo, $idUtilisateur); ?>
<main class="tutos<?= $easterEgg ? ' ' . $easterEgg : '' ?>" id="contenu">

  <div class="tutos__entete">
    <h1 class="tutos__titre">Tutoriels de la communauté</h1>
    <a class="btn-partager" href="<?= $idUtilisateur ? 'publier.php' : 'connexion.php?retour=publier.php' ?>">+ Partager un tutoriel</a>
  </div>

  <form class="filtres" method="get" action="tutos.php">
    <input type="search" name="q" class="filtres__recherche" placeholder="Recherche..."
           aria-label="Rechercher un tutoriel" value="<?= e($recherche) ?>">
    <a href="tutos.php" class="filtre filtres__reinitialiser"<?= $aucunFiltre ? ' aria-disabled="true"' : '' ?>>Réinitialiser</a>
    <?php
      afficherSelect('dimension',  'Dimension',  $listeSimple($options['dimension']),  $filtres['dimension']);
      afficherSelect('difficulte', 'Difficulté', $listeSimple($options['difficulte']), $filtres['difficulte']);
      afficherSelect('taille',     'Taille',     $libellesTailles,                     $filtres['taille']);
      afficherSelect('temps',      'Temps de construction', $listeTemps,              $filtres['temps']);
    ?>
    <noscript><button type="submit" class="filtre">Filtrer</button></noscript>
  </form>

  <!-- ===== Structures classiques ===== -->
  <?php afficherSection('Structures classiques', $classiques, 'Aucune structure classique ne correspond à ta recherche.'); ?>

  <!-- ===== Les plus populaires ===== -->
  <?php afficherSection('Les plus populaires', $populaires, 'Aucun tutoriel ne correspond à ta recherche.'); ?>

  <?php if ($idUtilisateur !== null): ?>
    <!-- ===== Mes recommandations ===== -->
    <?php afficherSection('Mes recommandations', $recommandations, 'Ajoute des thèmes favoris dans ton profil pour recevoir des recommandations.'); ?>

    <!-- ===== Favoris ===== -->
    <?php afficherSection('Favoris', $favoris, 'Tu n\'as encore aucun tutoriel en favori.'); ?>
  <?php else: ?>
    <section class="section">
      <h2 class="section__titre">Mes recommandations et favoris</h2>
      <p class="section__vide"><a href="connexion.php?retour=tutos.php">Connecte-toi</a> pour voir tes recommandations et tes favoris.</p>
    </section>
  <?php endif; ?>

</main>
        <?php afficherPiedDePage(); ?>
    </body>
</html>
