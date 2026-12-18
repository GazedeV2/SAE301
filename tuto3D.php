<?php
/**
 * Page d'un tutoriel : vue 3D, matériaux, description, vidéo et captures.
 * Classes CSS propres à cette page : préfixe « tuto3d- ».
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';
require_once __DIR__ . '/fonctions/formaterDuree.php';
require_once __DIR__ . '/fonctions/jetonCsrf.php';
require_once __DIR__ . '/fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/fonctions/chargerTutoriel.php';
require_once __DIR__ . '/fonctions/estAdmin.php';
require_once __DIR__ . '/fonctions/chargerMateriaux.php';
require_once __DIR__ . '/fonctions/chargerCaptures.php';
require_once __DIR__ . '/fonctions/enregistrerVisite.php';
require_once __DIR__ . '/fonctions/basculerAime.php';
require_once __DIR__ . '/fonctions/basculerFavori.php';
require_once __DIR__ . '/fonctions/notifierAime.php';
require_once __DIR__ . '/fonctions/notifierFavori.php';
require_once __DIR__ . '/fonctions/notifierPalierVues.php';
require_once __DIR__ . '/fonctions/formaterStacks.php';
require_once __DIR__ . '/fonctions/nomBloc.php';
require_once __DIR__ . '/fonctions/lienYoutubeIntegre.php';
require_once __DIR__ . '/fonctions/urlVersionnee.php';
require_once __DIR__ . '/fonctions/signalerTutoriel.php';

// Nombre de lignes de matériaux visibles avant « + N autres »
const NB_MATERIAUX_VISIBLES = 6;

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$idCreation    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
// Adresse de cette page, quel que soit le nom du fichier (tuto.php ou tuto3D.php)
$adresseTuto   = basename(__FILE__) . '?id=' . $idCreation;

$tuto = $idCreation ? chargerTutoriel($pdo, $idCreation, $idUtilisateur, estAdmin($pdo, $idUtilisateur)) : null;

// On peut signaler un tutoriel publié, sauf le sien
$peutSignaler = $tuto && $tuto['statut'] === STATUT_PUBLIE && $idUtilisateur !== (int) $tuto['idUtilisateur'];

/* =========================================================
   Actions « J'aime », « Favori » et « Signaler » (formulaires POST)
   ========================================================= */
if ($tuto && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($idUtilisateur === null) {
        header('Location: connexion.php?retour=' . urlencode($adresseTuto));
        exit;
    }
    if (verifierJetonCsrf($_POST['csrf'] ?? null)) {
        $action = $_POST['action'] ?? '';
        if ($action === 'aime') {
            // L'auteur est prévenu seulement quand on ajoute (pas quand on retire)
            if (basculerAime($pdo, $idUtilisateur, $idCreation)) {
                notifierAime($pdo, $idCreation, $idUtilisateur);
            }
        } elseif ($action === 'favori') {
            if (basculerFavori($pdo, $idUtilisateur, $idCreation)) {
                notifierFavori($pdo, $idCreation, $idUtilisateur);
            }
        } elseif ($action === 'signaler' && $peutSignaler) {
            $resultat = signalerTutoriel($pdo, $idUtilisateur, $idCreation,
                (string) ($_POST['motif'] ?? ''), (string) ($_POST['precision'] ?? ''));
            // En cas d'erreur, la fenêtre se rouvre avec un message
            header('Location: ' . $adresseTuto . '&signalement=' . $resultat
                . ($resultat === 'erreur' ? '&signaler=1#signaler' : ''));
            exit;
        }
    }
    // Redirection pour éviter un double envoi en cas d'actualisation
    header('Location: ' . $adresseTuto);
    exit;
}

/* =========================================================
   Données de la page
   ========================================================= */
if ($tuto) {
    $estAuteur = $idUtilisateur === (int) $tuto['idUtilisateur'];

    // On ne compte pas les visites de l'auteur sur son propre tutoriel
    if (!$estAuteur && $tuto['statut'] === STATUT_PUBLIE) {
        if (enregistrerVisite($pdo, $idCreation, $idUtilisateur)) {
            notifierPalierVues($pdo, $idCreation); // 10, 50, 100… vues : l'auteur est prévenu
        }
    }

    $materiaux = chargerMateriaux($pdo, $idCreation);
    $captures  = chargerCaptures($pdo, $idCreation);
    $video     = lienYoutubeIntegre($tuto['lienVideo']);

    $totalBlocs  = 0;
    $totalStacks = 0;
    foreach ($materiaux as $m) {
        $totalBlocs  += (int) $m['quantite'];
        $totalStacks += (int) ceil($m['quantite'] / max(1, (int) $m['tailleStack']));
    }
    $nbAutres = max(0, count($materiaux) - NB_MATERIAUX_VISIBLES);

    // Fenêtre « Signaler » : déjà signalé ? ouverte au chargement (après connexion ou erreur) ?
    $dejaSignale     = $peutSignaler && $idUtilisateur !== null && aDejaSignale($pdo, $idUtilisateur, $idCreation);
    $retourSignalement = $_GET['signalement'] ?? '';
    $ouvrirSignalement = $peutSignaler && !$dejaSignale && $idUtilisateur !== null && isset($_GET['signaler']);

    $meta = array_filter([
        $tuto['estPreset'] ? 'preset' : 'communauté',
        $tuto['categorie'],
        $tuto['dimension'],
        $tuto['difficulte'],
        formaterDuree($tuto['tempsEstime'] !== null ? (int) $tuto['tempsEstime'] : null),
    ]);
} else {
    http_response_code(404);
}

// Préférences d'affichage (valeurs par défaut pour un visiteur)
$preferences = chargerPreferences($pdo, $idUtilisateur);
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $tuto ? e($tuto['titre']) . ' – Cubarium' : 'Tutoriel introuvable – Cubarium' ?></title>
        <link rel="preload" href="fonts/PixelifySans-VariableFont_wght.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
    </head>
    <body class="page-tuto3d">
        <?php afficherEnTete($pdo, $idUtilisateur); ?>

<?php if (!$tuto): ?>
<main class="tuto3d-contenu tuto3d-introuvable" id="contenu">
  <h1>Tutoriel introuvable</h1>
  <p>Ce tutoriel n'existe pas ou n'est plus disponible.</p>
  <a href="tutos.php" class="tuto3d-bouton-principal">Retour aux tutoriels</a>
</main>

<?php else: ?>
<main class="tuto3d-contenu" id="contenu">

  <?php if (isset($_GET['publie'])): ?>
    <p class="tuto3d-alerte tuto3d-alerte--succes" role="status">Ton tutoriel est publié !</p>
  <?php elseif (isset($_GET['brouillon'])): ?>
    <p class="tuto3d-alerte tuto3d-alerte--info" role="status">Ton brouillon est enregistré.</p>
  <?php endif; ?>
  <?php if ($tuto['statut'] === STATUT_MASQUE): ?>
    <p class="tuto3d-alerte tuto3d-alerte--erreur">Masqué suite à des signalements : un administrateur va l'examiner.</p>
  <?php elseif ($tuto['statut'] !== STATUT_PUBLIE): ?>
    <p class="tuto3d-alerte tuto3d-alerte--info">Brouillon : ce tutoriel n'est visible que par toi.</p>
  <?php endif; ?>
  <?php if ($retourSignalement === 'envoye'): ?>
    <p class="tuto3d-alerte tuto3d-alerte--succes" role="status">Merci, ton signalement a été envoyé. Un administrateur va l'examiner.</p>
  <?php elseif ($retourSignalement === 'deja'): ?>
    <p class="tuto3d-alerte tuto3d-alerte--info" role="status">Tu as déjà signalé ce tutoriel : un administrateur va l'examiner.</p>
  <?php endif; ?>

  <!-- ===== En-tête du tutoriel ===== -->
  <div class="tuto3d-entete">
    <a href="tutos.php" class="tuto3d-retour"><span class="sr-only">Retour aux tutoriels</span></a>

    <div class="tuto3d-identite">
      <h1 class="tuto3d-titre"><?= e($tuto['titre']) ?></h1>
      <p class="tuto3d-meta">
        <!-- Créateur du tutoriel : photo de profil (ou initiale) et pseudo -->
        <span class="tuto3d-auteur">
          <?php if (!empty($tuto['photoProfil'])): ?>
            <img src="<?= e($tuto['photoProfil']) ?>" alt="" class="tuto3d-auteur__avatar" width="22" height="22">
          <?php else: ?>
            <span class="tuto3d-auteur__avatar tuto3d-auteur__avatar--initiale" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($tuto['pseudo'], 0, 1))) ?></span>
          <?php endif; ?>
          <span>par <strong class="tuto3d-auteur__pseudo"><?= e($tuto['pseudo']) ?></strong></span>
        </span>
        <?php if ($meta): ?>
          <span>· <?= e(implode(' · ', $meta)) ?></span>
        <?php endif; ?>
      </p>
    </div>

    <p class="tuto3d-stats">
      <span class="tuto3d-stat tuto3d-stat--aimes"><?= (int) $tuto['nbAimes'] ?><span class="sr-only"> j'aime</span></span>
      <span class="tuto3d-stat tuto3d-stat--vues"><?= (int) $tuto['nbVisites'] ?><span class="sr-only"> vues</span></span>
    </p>

    <div class="tuto3d-actions">
      <form method="post" action="<?= e($adresseTuto) ?>" class="tuto3d-actions__formulaire">
        <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
        <button type="submit" name="action" value="aime"
                class="tuto3d-action tuto3d-action--aime<?= $tuto['estAime'] ? ' tuto3d-action--actif' : '' ?>"
                aria-pressed="<?= $tuto['estAime'] ? 'true' : 'false' ?>">J'aime</button>
        <button type="submit" name="action" value="favori"
                class="tuto3d-action tuto3d-action--favori<?= $tuto['estFavori'] ? ' tuto3d-action--actif' : '' ?>"
                aria-pressed="<?= $tuto['estFavori'] ? 'true' : 'false' ?>">Favori</button>
      </form>
      <?php if ($peutSignaler && $idUtilisateur === null): ?>
        <!-- Visiteur : connexion d'abord, puis la fenêtre s'ouvre au retour -->
        <a href="connexion.php?retour=<?= urlencode($adresseTuto . '&signaler=1') ?>"
           class="tuto3d-action tuto3d-action--signaler">Signaler</a>
      <?php elseif ($dejaSignale): ?>
        <button type="button" class="tuto3d-action tuto3d-action--signaler" disabled>Signalé</button>
      <?php elseif ($peutSignaler): ?>
        <!-- Sans JavaScript, le lien ouvre la fenêtre en rechargeant la page -->
        <a href="<?= e($adresseTuto) ?>&amp;signaler=1#signaler" class="tuto3d-action tuto3d-action--signaler"
           aria-haspopup="dialog" data-ouvrir-signalement>Signaler</a>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($peutSignaler && $idUtilisateur !== null && !$dejaSignale): ?>
    <!-- ===== Fenêtre « Signaler » ===== -->
    <dialog class="tuto3d-signaler" id="signaler" aria-labelledby="titreSignaler" <?= $ouvrirSignalement ? 'open' : '' ?>>
      <form method="post" action="<?= e($adresseTuto) ?>" class="tuto3d-signaler__contenu">
        <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
        <h2 class="tuto3d-signaler__titre" id="titreSignaler">Signaler ce tutoriel</h2>
        <p class="tuto3d-signaler__intro">
          Dis-nous ce qui ne va pas. Un administrateur examinera ton signalement ;
          l'auteur ne saura pas qui l'a envoyé.
        </p>

        <?php if ($retourSignalement === 'erreur'): ?>
          <p class="tuto3d-alerte tuto3d-alerte--erreur" role="alert">
            Choisis un motif. Pour « Autre », précise le problème (500 caractères maximum).
          </p>
        <?php endif; ?>

        <fieldset class="tuto3d-signaler__motifs">
          <legend>Motif *</legend>
          <?php foreach (MOTIFS_SIGNALEMENT as $motif): ?>
            <label class="tuto3d-signaler__motif">
              <input type="radio" name="motif" value="<?= e($motif) ?>" required>
              <?= e($motif) ?>
            </label>
          <?php endforeach; ?>
        </fieldset>

        <label class="tuto3d-signaler__libelle" for="precisionSignalement">
          Précision <span>(obligatoire pour « Autre »)</span>
        </label>
        <textarea class="tuto3d-signaler__precision" id="precisionSignalement" name="precision"
                  rows="3" maxlength="500"></textarea>

        <div class="tuto3d-signaler__actions">
          <a href="<?= e($adresseTuto) ?>" class="tuto3d-signaler__bouton" data-fermer-signalement>Annuler</a>
          <button type="submit" name="action" value="signaler"
                  class="tuto3d-signaler__bouton tuto3d-signaler__bouton--envoyer">Envoyer le signalement</button>
        </div>
      </form>
    </dialog>
  <?php endif; ?>

  <!-- ===== Onglets ===== -->
  <div class="tuto3d-onglets" role="tablist" aria-label="Informations du tutoriel">
    <button type="button" role="tab" id="onglet-materiaux"   aria-controls="panneau-materiaux"   aria-selected="true"  class="tuto3d-onglet tuto3d-onglet--actif">Matériaux</button>
    <button type="button" role="tab" id="onglet-description" aria-controls="panneau-description" aria-selected="false" class="tuto3d-onglet" tabindex="-1">Description</button>
    <button type="button" role="tab" id="onglet-video"       aria-controls="panneau-video"       aria-selected="false" class="tuto3d-onglet" tabindex="-1">Vidéo tuto</button>
    <button type="button" role="tab" id="onglet-captures"    aria-controls="panneau-captures"    aria-selected="false" class="tuto3d-onglet" tabindex="-1">Captures</button>
  </div>

  <div class="tuto3d-scene" id="scene3d">

    <!-- ===== Panneau Matériaux ===== -->
    <section class="tuto3d-panneau" id="panneau-materiaux" role="tabpanel" aria-labelledby="onglet-materiaux">
      <div class="tuto3d-panneau__entete">
        <h2 class="tuto3d-panneau__titre">Matériaux<span id="titreCouche"></span></h2>
        <button type="button" class="tuto3d-panneau__copier" id="btnCopier">Copier</button>
        <button type="button" class="tuto3d-panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>

      <?php if ($materiaux): ?>
        <table class="tuto3d-materiaux">
          <thead>
            <tr><th scope="col">Bloc</th><th scope="col">Qté</th><th scope="col">Stacks</th></tr>
          </thead>
          <tbody id="listeMateriaux">
            <?php foreach ($materiaux as $i => $m): ?>
              <tr data-bloc="<?= e($m['nom']) ?>"
                  data-stack="<?= (int) $m['tailleStack'] ?>"
                  data-qte-totale="<?= (int) $m['quantite'] ?>"
                  <?= $i >= NB_MATERIAUX_VISIBLES ? 'data-supplementaire hidden' : '' ?>>
                <td class="tuto3d-materiaux__bloc">
                  <?php if ($m['texture']): ?>
                    <img src="<?= e($m['texture']) ?>" alt="" class="tuto3d-materiaux__icone" width="24" height="24">
                  <?php else: ?>
                    <span class="tuto3d-materiaux__icone" aria-hidden="true"></span>
                  <?php endif; ?>
                  <span class="tuto3d-materiaux__nom"><?= e(nomBloc($m['nom'])) ?></span>
                </td>
                <td class="tuto3d-materiaux__qte"><?= (int) $m['quantite'] ?></td>
                <td class="tuto3d-materiaux__stacks"><?= e(formaterStacks((int) $m['quantite'], (int) $m['tailleStack'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="tuto3d-panneau__pied">
          <?php if ($nbAutres): ?>
            <button type="button" class="tuto3d-panneau__voir-plus" id="btnVoirPlus" aria-expanded="false"
                    data-texte-replie="+ <?= $nbAutres ?> autre<?= $nbAutres > 1 ? 's' : '' ?>"
                    data-texte-deplie="Voir moins">+ <?= $nbAutres ?> autre<?= $nbAutres > 1 ? 's' : '' ?></button>
          <?php endif; ?>
          <p class="tuto3d-panneau__total">
            Total : <span id="totalBlocs"><?= number_format($totalBlocs, 0, ',', ' ') ?></span> blocs ·
            <span id="totalStacks"><?= $totalStacks ?></span> stacks
          </p>
        </div>
      <?php else: ?>
        <p class="tuto3d-panneau__vide">La liste des matériaux n'est pas disponible.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Panneau Description ===== -->
    <section class="tuto3d-panneau" id="panneau-description" role="tabpanel" aria-labelledby="onglet-description" hidden>
      <div class="tuto3d-panneau__entete">
        <h2 class="tuto3d-panneau__titre">Description</h2>
        <button type="button" class="tuto3d-panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>
      <?php if ($tuto['description']): ?>
        <p class="tuto3d-panneau__texte"><?= nl2br(e($tuto['description'])) ?></p>
      <?php else: ?>
        <p class="tuto3d-panneau__vide">Pas de description.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Panneau Vidéo ===== -->
    <section class="tuto3d-panneau tuto3d-panneau--large" id="panneau-video" role="tabpanel" aria-labelledby="onglet-video" hidden>
      <div class="tuto3d-panneau__entete">
        <h2 class="tuto3d-panneau__titre">Vidéo tuto</h2>
        <button type="button" class="tuto3d-panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>
      <?php if ($video): ?>
        <iframe class="tuto3d-panneau__video" src="<?= e($video) ?>" title="Vidéo du tutoriel <?= e($tuto['titre']) ?>"
                loading="lazy" allowfullscreen
                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"></iframe>
      <?php else: ?>
        <p class="tuto3d-panneau__vide">Pas de vidéo pour ce tutoriel.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Panneau Captures ===== -->
    <section class="tuto3d-panneau tuto3d-panneau--large" id="panneau-captures" role="tabpanel" aria-labelledby="onglet-captures" hidden>
      <div class="tuto3d-panneau__entete">
        <h2 class="tuto3d-panneau__titre">Captures</h2>
        <button type="button" class="tuto3d-panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>
      <?php if ($captures): ?>
        <div class="tuto3d-captures">
          <?php foreach ($captures as $capture): ?>
            <a href="<?= e($capture['url']) ?>" target="_blank" rel="noopener" class="tuto3d-captures__lien">
              <img src="<?= e($capture['url']) ?>" alt="<?= e($capture['texteAlt'] ?: $tuto['titre']) ?>" loading="lazy">
            </a>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="tuto3d-panneau__vide">Pas de capture pour ce tutoriel.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Visionneuse 3D ===== -->
    <div class="tuto3d-visionneuse" id="visionneuse" data-fichier="<?= e($tuto['fichierNbt']) ?>"
         data-chargement="<?= $preferences['economieDonnees'] ? 'clic' : 'auto' ?>">
      <div class="tuto3d-visionneuse__aide" id="aide3d">
        <p>Dans la zone en pointillés : glisse pour tourner · molette pour zoomer · double-clic pour avancer</p>
        <p>Au clavier : flèches pour tourner, + et - pour zoomer</p>
      </div>

      <canvas class="tuto3d-visionneuse__canvas" id="canvas3d" tabindex="0"
              aria-label="Aperçu 3D de la construction <?= e($tuto['titre']) ?>"
              aria-describedby="aide3d"></canvas>

      <!-- Zone en pointillés : on y tourne, zoome et avance sur le modèle ; en dehors, la molette fait défiler la page -->
      <div class="tuto3d-zone-molette" id="zoneMolette" aria-hidden="true"></div>

      <p class="tuto3d-visionneuse__etat" id="etat3d" role="status">Chargement de l'aperçu 3D…</p>
      <!-- Mode économie de données : la 3D ne se charge qu'à la demande -->
      <button type="button" class="tuto3d-bouton-principal tuto3d-visionneuse__charger" id="btnCharger3d" hidden>Charger la vue 3D</button>

      <!-- Vue Minecraft : viseur et aide, affichés pendant le déplacement -->
      <div class="tuto3d-hud" id="hudMinecraft" hidden>
        <span class="tuto3d-hud__viseur" aria-hidden="true">+</span>
        <p class="tuto3d-hud__mode" id="modeDeplacement" aria-live="polite">Mode : marche</p>
        <p class="tuto3d-hud__limite" id="limiteMinecraft" role="status" hidden>Limite atteinte : tu ne peux pas t'éloigner davantage de la structure</p>
        <p class="tuto3d-hud__aide">
          ZQSD : se déplacer · Souris : regarder · Espace : sauter / monter · Maj : descendre ·
          F ou double Espace : voler / marcher · N : no clip (traverser les blocs) · Ctrl : courir · Échap : quitter
        </p>
      </div>

      <div class="tuto3d-outils">
        <button type="button" class="tuto3d-outil tuto3d-outil--texte tuto3d-outil--minecraft" id="btnVueMinecraft" disabled>Vue Minecraft</button>
        <!-- No clip : en vue Minecraft, on traverse les blocs (aussi avec la touche N) -->
        <button type="button" class="tuto3d-outil tuto3d-outil--texte tuto3d-outil--plein-ecran" id="btnPleinEcran">Plein écran</button>
        <button type="button" class="tuto3d-outil tuto3d-outil--recentrer" id="btnRecentrer" aria-label="Recentrer la vue"></button>
        <button type="button" class="tuto3d-outil" id="btnZoomPlus" aria-label="Zoomer">+</button>
        <button type="button" class="tuto3d-outil" id="btnZoomMoins" aria-label="Dézoomer">-</button>
      </div>

      <button type="button" class="tuto3d-bouton-principal tuto3d-visionneuse__lancer" id="btnLancerTuto" disabled>Lancer le tutoriel</button>

      <!-- Barre du mode tutoriel (couche par couche) -->
      <div class="tuto3d-barre" id="barreTuto" hidden>
        <button type="button" class="tuto3d-barre__fleche tuto3d-barre__fleche--precedent" id="btnCouchePrecedente" aria-label="Couche précédente"></button>
        <div class="tuto3d-barre__centre">
          <label for="curseurCouche" id="libelleCouche" class="tuto3d-barre__libelle">Couche 1</label>
          <input type="range" id="curseurCouche" class="tuto3d-barre__curseur" min="1" max="1" value="1" step="1">
          <button type="button" class="tuto3d-barre__quitter" id="btnQuitterTuto">Quitter le tutoriel</button>
        </div>
        <button type="button" class="tuto3d-barre__fleche tuto3d-barre__fleche--suivant" id="btnCoucheSuivante" aria-label="Couche suivante"></button>
      </div>
    </div>
  </div>
</main>
<?php endif; ?>

        <?php afficherPiedDePage('', true); ?>

        <?php if ($tuto): ?>
          <script type="module" src="<?= e(urlVersionnee('js/tuto.js')) ?>"></script>
        <?php endif; ?>
    </body>
</html>
