<?php
/**
 * Espace admin : tutoriels.
 * - Presets officiels (structures du jeu ajoutées par l'équipe) ;
 * - Tutoriels de la communauté.
 * L'ajout d'un preset et la modification passent par ../publier.php
 * (un admin peut modifier tous les tutoriels ; l'auteur d'origine est conservé).
 */
require_once __DIR__ . '/../fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/constantes.php';
require_once __DIR__ . '/../fonctions/chargerPreferences.php';
require_once __DIR__ . '/../fonctions/attributsPreferences.php';

require_once __DIR__ . '/../fonctions/e.php';
require_once __DIR__ . '/../fonctions/jetonCsrf.php';
require_once __DIR__ . '/../fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/../fonctions/exigerAdmin.php';
require_once __DIR__ . '/../fonctions/afficherMenuAdmin.php';
require_once __DIR__ . '/../fonctions/afficherEnTete.php';
require_once __DIR__ . '/../fonctions/compterSignalementsEnAttente.php';
require_once __DIR__ . '/../fonctions/chargerTutorielsAdmin.php';
require_once __DIR__ . '/../fonctions/supprimerTutorielAdmin.php';
require_once __DIR__ . '/../fonctions/afficherTableauTutorielsAdmin.php';

$idUtilisateur = exigerAdmin($pdo, 'presets.php');

/* =========================================================
   Suppression d'un tutoriel (preset ou communauté)
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'erreur';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;

    if (verifierJetonCsrf($_POST['csrf'] ?? null) && ($_POST['action'] ?? '') === 'supprimer'
        && $id && supprimerTutorielAdmin($pdo, $id, $idUtilisateur)) {
        $message = 'supprime';
    }
    // Redirection pour éviter un double envoi en cas d'actualisation
    header('Location: presets.php?message=' . $message);
    exit;
}

/* =========================================================
   Données de la page
   ========================================================= */
// Une recherche par section : q pour les presets, qc pour la communauté
$recherche           = trim((string) ($_GET['q'] ?? ''));
$rechercheCommunaute = trim((string) ($_GET['qc'] ?? ''));
$presets             = chargerTutorielsAdmin($pdo, true, $recherche);
$communaute          = chargerTutorielsAdmin($pdo, false, $rechercheCommunaute);
$jeton       = jetonCsrf();
$preferences = chargerPreferences($pdo, $idUtilisateur);

$messages = [
    'publie'    => ['succes', 'Le tutoriel est publié.'],
    'brouillon' => ['succes', 'Le tutoriel est enregistré en brouillon.'],
    'supprime'  => ['succes', 'Le tutoriel a été supprimé.'],
    'erreur'    => ['erreur', 'La suppression a échoué (tutoriel introuvable ou session expirée).'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tutoriels – Espace admin</title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css', '../')) ?>">
    </head>
    <body class="admin">
        <?php afficherEnTete($pdo, $idUtilisateur, '../'); ?>

<div class="admin__disposition">
  <?php afficherMenuAdmin('presets.php', compterSignalementsEnAttente($pdo)); ?>

  <main id="contenu" class="admin__contenu presets">
    <div class="admin__entete">
      <div>
        <h1 class="admin__titre">Tutoriels</h1>
        <p class="admin__sous-titre">Presets officiels de l'équipe et tutoriels de la communauté</p>
      </div>
      <a href="../publier.php?preset=1" class="btn btn--principal">+ Ajouter un preset</a>
    </div>

    <?php if ($message): ?>
      <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
    <?php endif; ?>

    <!-- ===== Presets officiels ===== -->
    <section class="presets__section" aria-labelledby="titrePresets">
      <h2 class="presets__section-titre" id="titrePresets">Presets officiels</h2>

      <!-- Recherche : filtre en direct ce tableau avec JS, ou envoi du formulaire sans JS -->
      <form method="get" action="presets.php" class="recherche-admin" role="search">
        <label for="recherchePreset" class="sr-only">Rechercher un preset</label>
        <input type="search" id="recherchePreset" name="q" placeholder="Rechercher un preset..."
               value="<?= e($recherche) ?>" aria-describedby="resultatRecherchePreset" data-recherche>
        <input type="hidden" name="qc" value="<?= e($rechercheCommunaute) ?>">
        <p class="sr-only" id="resultatRecherchePreset" aria-live="polite"></p>
      </form>

      <?php if ($presets): ?>
        <?php afficherTableauTutorielsAdmin($presets, $jeton, false); ?>
      <?php elseif ($recherche !== ''): ?>
        <p class="bloc-admin__vide">Aucun preset ne correspond à « <?= e($recherche) ?> ». <a href="presets.php?qc=<?= e(urlencode($rechercheCommunaute)) ?>">Tout afficher</a></p>
      <?php else: ?>
        <p class="bloc-admin__vide">Aucun preset pour l'instant. <a href="../publier.php?preset=1">Ajouter le premier</a></p>
      <?php endif; ?>
    </section>

    <!-- ===== Tutoriels de la communauté ===== -->
    <section class="presets__section" aria-labelledby="titreCommunaute">
      <h2 class="presets__section-titre" id="titreCommunaute">Tutoriels de la communauté</h2>

      <!-- Recherche : filtre en direct ce tableau avec JS, ou envoi du formulaire sans JS -->
      <form method="get" action="presets.php" class="recherche-admin" role="search">
        <label for="rechercheCommunaute" class="sr-only">Rechercher un tutoriel de la communauté</label>
        <input type="search" id="rechercheCommunaute" name="qc" placeholder="Rechercher un tutoriel ou un auteur..."
               value="<?= e($rechercheCommunaute) ?>" aria-describedby="resultatRechercheCommunaute" data-recherche>
        <input type="hidden" name="q" value="<?= e($recherche) ?>">
        <p class="sr-only" id="resultatRechercheCommunaute" aria-live="polite"></p>
      </form>

      <?php if ($communaute): ?>
        <?php afficherTableauTutorielsAdmin($communaute, $jeton, true); ?>
      <?php elseif ($rechercheCommunaute !== ''): ?>
        <p class="bloc-admin__vide">Aucun tutoriel de la communauté ne correspond à « <?= e($rechercheCommunaute) ?> ». <a href="presets.php?q=<?= e(urlencode($recherche)) ?>">Tout afficher</a></p>
      <?php else: ?>
        <p class="bloc-admin__vide">Aucun tutoriel de la communauté pour l'instant.</p>
      <?php endif; ?>
    </section>

  </main>
</div>


        <script src="<?= e(urlVersionnee('js/adminPresets.js', '../')) ?>"></script>
    </body>
</html>
