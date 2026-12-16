<?php
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/jetonCsrf.php';
require_once __DIR__ . '/fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/fonctions/listesPreferences.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/enregistrerPreferences.php';
require_once __DIR__ . '/fonctions/reinitialiserPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';
require_once __DIR__ . '/fonctions/afficherInterrupteur.php';
require_once __DIR__ . '/fonctions/afficherReglageListe.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';

// Il faut être connecté : les réglages sont enregistrés sur le compte
if (!isset($_SESSION['idUtilisateur'])) {
    header('Location: connexion.php?retour=parametres.php');
    exit;
}
$idUtilisateur = (int) $_SESSION['idUtilisateur'];
$listes = listesPreferences();

/* =========================================================
   Traitement du formulaire
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'erreur';

    if (verifierJetonCsrf($_POST['csrf'] ?? null)) {
        $action = $_POST['action'] ?? '';

        if ($action === 'reinitialiser') {
            reinitialiserPreferences($pdo, $idUtilisateur);
            $message = 'reinitialise';

        } elseif ($action === 'enregistrer') {
            // Une liste n'accepte que ses propres valeurs, sinon on garde la valeur par défaut
            $choix = fn(string $cle) => isset($listes[$cle][$_POST[$cle] ?? ''])
                ? $_POST[$cle]
                : $listes['defauts'][$cle];

            // Une case non cochée n'est pas envoyée par le navigateur
            $case = fn(string $cle) => isset($_POST[$cle]) ? 1 : 0;

            enregistrerPreferences($pdo, $idUtilisateur, [
                'niveau'               => chargerPreferences($pdo, $idUtilisateur)['niveau'], // inchangé ici
                'reduireAnimations'    => $case('reduireAnimations'),
                'tailleTexte'          => $choix('tailleTexte'),
                'contrasteEleve'       => $case('contrasteEleve'),
                'policeDyslexie'       => $case('policeDyslexie'),
                'modeNuit'             => ($_POST['modeNuit'] ?? '0') === '1' ? 1 : 0,
                'langue'               => $choix('langue'),
                'economieDonnees'      => $case('economieDonnees'),
                'notificationsActives' => $case('notificationsActives'),
                'cookies'              => $choix('cookies'),
                'profilVisible'        => $case('profilVisible'),
            ]);
            $message = 'enregistre';
        }
    }
    // Redirection pour éviter un double envoi en cas d'actualisation
    header('Location: parametres.php?message=' . $message);
    exit;
}

/* =========================================================
   Données de la page
   ========================================================= */
$preferences = chargerPreferences($pdo, $idUtilisateur);
$nuit = (bool) $preferences['modeNuit'];

$messages = [
    'enregistre'   => ['succes', 'Tes réglages sont enregistrés.'],
    'reinitialise' => ['succes', 'Les réglages par défaut ont été rétablis.'],
    'erreur'       => ['erreur', 'La session a expiré, recharge la page et réessaie.'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Personnaliser mon expérience</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <?php afficherEnTete($pdo, $idUtilisateur); ?>
<main class="parametres" id="contenu">

  <div class="parametres__entete">
    <h1 class="parametres__titre">Personnaliser mon expérience</h1>
    <p class="parametres__intro">Tes réglages sont enregistrés sur ton compte et appliqués sur tous tes appareils.</p>
  </div>

  <?php if ($message): ?>
    <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
  <?php endif; ?>

  <div class="parametres__contenu">
    <form class="parametres__formulaire" id="formParametres" method="post" action="parametres.php">
      <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

      <!-- ===== Accessibilité ===== -->
      <fieldset class="groupe-reglages">
        <legend class="groupe-reglages__titre">Accessibilité</legend>
        <?php
          afficherInterrupteur('reduireAnimations', 'Réduire les animations', (bool) $preferences['reduireAnimations']);
          afficherReglageListe('tailleTexte', 'Taille du texte', $listes['tailleTexte'], $preferences['tailleTexte']);
          afficherInterrupteur('contrasteEleve', 'Contraste élevé', (bool) $preferences['contrasteEleve']);
          afficherInterrupteur('policeDyslexie', 'Police adaptée à la dyslexie', (bool) $preferences['policeDyslexie'], 'Activée', 'Désactivée');
        ?>
      </fieldset>

      <!-- ===== Affichage ===== -->
      <fieldset class="groupe-reglages">
        <legend class="groupe-reglages__titre">Affichage</legend>

        <div class="reglage">
          <span class="reglage__libelle" id="libelleMode">Mode jour / nuit</span>
          <span class="reglage__etat" id="etatMode"><?= $nuit ? 'Nuit 🌙' : 'Jour ☀️' ?></span>
          <input type="hidden" name="modeNuit" id="modeNuit" value="<?= $nuit ? '1' : '0' ?>">
          <button type="button" class="reglage__modifier" id="btnMode"
                  aria-describedby="libelleMode" aria-pressed="<?= $nuit ? 'true' : 'false' ?>">
            <?= $nuit ? 'Passer en jour' : 'Passer en nuit' ?>
          </button>
        </div>

        <?php
          afficherReglageListe('langue', 'Langue', $listes['langue'], $preferences['langue']);
          afficherInterrupteur('economieDonnees', 'Mode économie de données (vue 3D chargée au clic)', (bool) $preferences['economieDonnees']);
        ?>
      </fieldset>

      <!-- ===== Notifications ===== -->
      <fieldset class="groupe-reglages">
        <legend class="groupe-reglages__titre">Notifications</legend>
        <?php
          afficherInterrupteur('notificationsActives', 'Activer les notifications (favoris, likes, paliers de vues)', (bool) $preferences['notificationsActives']);
        ?>
      </fieldset>

      <!-- ===== Confidentialité ===== -->
      <fieldset class="groupe-reglages">
        <legend class="groupe-reglages__titre">Confidentialité</legend>
        <?php
          afficherReglageListe('cookies', 'Gestion des cookies', $listes['cookies'], $preferences['cookies']);
          afficherInterrupteur('profilVisible', 'Profil visible par les autres membres', (bool) $preferences['profilVisible']);
        ?>
      </fieldset>

      <div class="parametres__actions">
        <button type="submit" name="action" value="enregistrer" class="btn btn--principal">Enregistrer</button>
        <button type="submit" name="action" value="reinitialiser" class="parametres__reinitialiser" id="btnReinitialiser">
          Réinitialiser les paramètres
        </button>
      </div>
    </form>

    <div class="parametres__illustration" aria-hidden="true"></div>
  </div>
</main>
        <?php afficherPiedDePage(); ?>

        <script src="js/parametres.js"></script>
    </body>
</html>
