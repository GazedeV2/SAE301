<?php
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/jetonCsrf.php';
require_once __DIR__ . '/fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/fonctions/chargerUtilisateur.php';
require_once __DIR__ . '/fonctions/compterCreationsParStatut.php';
require_once __DIR__ . '/fonctions/chargerCreationsAuteur.php';
require_once __DIR__ . '/fonctions/supprimerCreation.php';
require_once __DIR__ . '/fonctions/formaterMoisAnnee.php';
require_once __DIR__ . '/fonctions/afficherCarteCompte.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';

// Il faut être connecté pour voir son compte
if (!isset($_SESSION['idUtilisateur'])) {
    header('Location: connexion.php?retour=compte.php');
    exit;
}
$idUtilisateur = (int) $_SESSION['idUtilisateur'];

// Onglet affiché : publiés (par défaut) ou brouillons
$onglet = ($_GET['onglet'] ?? '') === 'brouillons' ? 'brouillons' : 'publies';

/* =========================================================
   Suppression d'une création (formulaire POST)
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'erreur';

    if (verifierJetonCsrf($_POST['csrf'] ?? null) && ($_POST['action'] ?? '') === 'supprimer') {
        $idCreation = filter_var($_POST['idCreation'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        if ($idCreation && supprimerCreation($pdo, $idCreation, $idUtilisateur)) {
            $message = 'supprime';
        }
    }
    // Redirection pour éviter un double envoi en cas d'actualisation
    header("Location: compte.php?onglet=$onglet&message=$message");
    exit;
}

/* =========================================================
   Données de la page
   ========================================================= */
$utilisateur = chargerUtilisateur($pdo, $idUtilisateur);
if (!$utilisateur) {
    // Compte supprimé entre-temps : on ferme la session
    session_destroy();
    header('Location: connexion.php');
    exit;
}

$compteurs = compterCreationsParStatut($pdo, $idUtilisateur);
$creations = chargerCreationsAuteur(
    $pdo,
    $idUtilisateur,
    $onglet === 'brouillons' ? [STATUT_BROUILLON] : [STATUT_PUBLIE, STATUT_MASQUE] // un tutoriel masqué reste dans « Publiés »
);
$jeton = jetonCsrf();

$nbTutoriels = (int) $utilisateur['nbTutoriels'];
$nbFavoris   = (int) $utilisateur['nbFavoris'];
$infos = [
    $nbTutoriels . ' tutoriel' . ($nbTutoriels > 1 ? 's' : ''),
    $nbFavoris . ' favori' . ($nbFavoris > 1 ? 's' : ''),
    'membre depuis ' . formaterMoisAnnee($utilisateur['dateInscription']),
];

$messages = [
    'supprime' => ['succes', 'Le tutoriel a bien été supprimé.'],
    'erreur'   => ['erreur', 'La suppression a échoué, réessaie.'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;

// Préférences d'affichage (valeurs par défaut pour un visiteur)
$preferences = chargerPreferences($pdo, $idUtilisateur);
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mon compte – <?= e($utilisateur['pseudo']) ?></title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
    </head>
    <body>
        <?php afficherEnTete($pdo, $idUtilisateur); ?>
<main class="compte" id="contenu">

  <?php if ($message): ?>
    <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
  <?php endif; ?>

  <!-- ===== Profil ===== -->
  <div class="compte__entete">
    <div class="profil">
      <?php if ($utilisateur['photoProfil']): ?>
        <img src="<?= e($utilisateur['photoProfil']) ?>" alt="" class="profil__avatar">
      <?php else: ?>
        <span class="profil__avatar profil__avatar--initiale" aria-hidden="true">
          <?= e(mb_strtoupper(mb_substr($utilisateur['pseudo'], 0, 1))) ?>
        </span>
      <?php endif; ?>

      <div class="profil__texte">
        <h1 class="profil__pseudo">
          <?= e($utilisateur['pseudo']) ?>
          <a href="parametres-compte.php" class="profil__parametres" aria-label="Paramètres du compte"></a>
        </h1>
        <p class="profil__infos"><?= e(implode(' · ', $infos)) ?></p>
      </div>
    </div>

    <a href="publier.php" class="btn-partager">+ Partager un tutoriel</a>
  </div>

  <!-- ===== Onglets ===== -->
  <nav class="onglets" aria-label="Mes tutoriels">
    <a href="compte.php?onglet=publies"
       class="onglet<?= $onglet === 'publies' ? ' onglet--actif' : '' ?>"
       <?= $onglet === 'publies' ? 'aria-current="page"' : '' ?>>
      Publiés (<?= $compteurs[STATUT_PUBLIE] + $compteurs[STATUT_MASQUE] ?>)
    </a>
    <a href="compte.php?onglet=brouillons"
       class="onglet<?= $onglet === 'brouillons' ? ' onglet--actif' : '' ?>"
       <?= $onglet === 'brouillons' ? 'aria-current="page"' : '' ?>>
      Brouillons (<?= $compteurs[STATUT_BROUILLON] ?>)
    </a>
  </nav>

  <!-- ===== Créations ===== -->
  <section class="section" aria-labelledby="titreCreations">
    <h2 class="sr-only" id="titreCreations">
      <?= $onglet === 'brouillons' ? 'Mes brouillons' : 'Mes tutoriels publiés' ?>
    </h2>

    <?php if ($creations): ?>
      <div class="grille">
        <?php foreach ($creations as $c) { afficherCarteCompte($c, $jeton, $onglet); } ?>
      </div>
    <?php else: ?>
      <p class="section__vide">
        <?= $onglet === 'brouillons'
            ? 'Tu n\'as aucun brouillon en cours.'
            : 'Tu n\'as encore publié aucun tutoriel.' ?>
        <a href="publier.php">Partager un tutoriel</a>
      </p>
    <?php endif; ?>
  </section>
</main>

        <!-- Easter egg : Herobrine observe depuis derrière le pied de page (décoratif) -->
        <div class="compte-herobrine" aria-hidden="true">
          <svg class="compte-herobrine__tete" viewBox="0 0 8 8" width="40" height="40" shape-rendering="crispEdges">
            <rect width="8" height="8" fill="#b98a6e"/>
            <rect width="8" height="2" fill="#3a2810"/>
            <rect y="2" width="1" height="1" fill="#3a2810"/>
            <rect x="7" y="2" width="1" height="1" fill="#3a2810"/>
            <rect x="3" y="5" width="2" height="1" fill="#8a5a44"/>
            <rect x="2" y="6" width="4" height="1" fill="#6b3f2e"/>
            <g class="compte-herobrine__yeux" fill="#ffffff">
              <rect x="1" y="4" width="2" height="1"/>
              <rect x="5" y="4" width="2" height="1"/>
            </g>
          </svg>
        </div>

        <?php afficherPiedDePage(); ?>

        <script src="<?= e(urlVersionnee('js/compte.js')) ?>"></script>
    </body>
</html>
