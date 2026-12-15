<?php
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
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
require_once __DIR__ . '/fonctions/formaterStacks.php';
require_once __DIR__ . '/fonctions/nomBloc.php';
require_once __DIR__ . '/fonctions/lienYoutubeIntegre.php';

// Nombre de lignes de matériaux visibles avant « + N autres »
const NB_MATERIAUX_VISIBLES = 6;

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$idCreation    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$adresseTuto   = 'tuto.php?id=' . $idCreation;

$tuto = $idCreation ? chargerTutoriel($pdo, $idCreation, $idUtilisateur, estAdmin($pdo, $idUtilisateur)) : null;

/* =========================================================
   Actions « J'aime » et « Favori » (formulaires POST)
   ========================================================= */
if ($tuto && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($idUtilisateur === null) {
        header('Location: connexion.php?retour=' . urlencode($adresseTuto));
        exit;
    }
    if (verifierJetonCsrf($_POST['csrf'] ?? null)) {
        $action = $_POST['action'] ?? '';
        if ($action === 'aime') {
            basculerAime($pdo, $idUtilisateur, $idCreation);
        } elseif ($action === 'favori') {
            basculerFavori($pdo, $idUtilisateur, $idCreation);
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
        enregistrerVisite($pdo, $idCreation, $idUtilisateur);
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

    $meta = array_filter([
        'par ' . $tuto['pseudo'],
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
        <title><?= $tuto ? e($tuto['titre']) : 'Tutoriel introuvable' ?></title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, ''); ?>
        </header>

<?php if (!$tuto): ?>
<main class="tuto tuto--introuvable">
  <h1>Tutoriel introuvable</h1>
  <p>Ce tutoriel n'existe pas ou n'est plus disponible.</p>
  <a href="tutos.php">Retour aux tutoriels</a>
</main>

<?php else: ?>
<main class="tuto">

  <?php if (isset($_GET['publie'])): ?>
    <p class="alerte alerte--succes" role="status">Ton tutoriel est publié !</p>
  <?php elseif (isset($_GET['brouillon'])): ?>
    <p class="alerte alerte--info" role="status">Ton brouillon est enregistré.</p>
  <?php endif; ?>
  <?php if ($tuto['statut'] === STATUT_MASQUE): ?>
    <p class="alerte alerte--erreur">Masqué suite à des signalements : un administrateur va l'examiner.</p>
  <?php elseif ($tuto['statut'] !== STATUT_PUBLIE): ?>
    <p class="alerte alerte--info">Brouillon : ce tutoriel n'est visible que par toi.</p>
  <?php endif; ?>

  <!-- ===== En-tête ===== -->
  <div class="tuto__entete">
    <a href="tutos.php" class="btn-retour" aria-label="Retour aux tutoriels"></a>

    <div class="tuto__identite">
      <h1 class="tuto__titre"><?= e($tuto['titre']) ?></h1>
      <p class="tuto__meta"><?= e(implode(' · ', $meta)) ?></p>
    </div>

    <p class="tuto__stats">
      <span class="stat stat--aimes"><?= (int) $tuto['nbAimes'] ?><span class="sr-only"> j'aime</span></span>
      <span class="stat stat--vues"><?= (int) $tuto['nbVisites'] ?><span class="sr-only"> vues</span></span>
    </p>

    <div class="tuto__actions">
      <form method="post" action="<?= e($adresseTuto) ?>">
        <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
        <button type="submit" name="action" value="aime"
                class="btn btn--aime<?= $tuto['estAime'] ? ' btn--actif' : '' ?>"
                aria-pressed="<?= $tuto['estAime'] ? 'true' : 'false' ?>">J'aime</button>
        <button type="submit" name="action" value="favori"
                class="btn btn--favori<?= $tuto['estFavori'] ? ' btn--actif' : '' ?>"
                aria-pressed="<?= $tuto['estFavori'] ? 'true' : 'false' ?>">Favori</button>
      </form>
      <a href="signaler.php?id=<?= $idCreation ?>" class="btn btn--signaler">Signaler</a>
    </div>
  </div>

  <!-- ===== Onglets ===== -->
  <div class="onglets" role="tablist" aria-label="Informations du tutoriel">
    <button type="button" role="tab" id="onglet-materiaux"   aria-controls="panneau-materiaux"   aria-selected="true"  class="onglet onglet--actif">Matériaux</button>
    <button type="button" role="tab" id="onglet-description" aria-controls="panneau-description" aria-selected="false" class="onglet" tabindex="-1">Description</button>
    <button type="button" role="tab" id="onglet-video"       aria-controls="panneau-video"       aria-selected="false" class="onglet" tabindex="-1">Vidéo tuto</button>
    <button type="button" role="tab" id="onglet-captures"    aria-controls="panneau-captures"    aria-selected="false" class="onglet" tabindex="-1">Captures</button>
  </div>

  <div class="tuto__contenu">

    <!-- ===== Panneau Matériaux ===== -->
    <section class="panneau" id="panneau-materiaux" role="tabpanel" aria-labelledby="onglet-materiaux">
      <div class="panneau__entete">
        <h2 class="panneau__titre">Matériaux<span id="titreCouche"></span></h2>
        <button type="button" class="panneau__copier" id="btnCopier">Copier</button>
        <button type="button" class="panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>

      <?php if ($materiaux): ?>
        <table class="materiaux">
          <thead>
            <tr><th scope="col">Bloc</th><th scope="col">Qté</th><th scope="col">Stacks</th></tr>
          </thead>
          <tbody id="listeMateriaux">
            <?php foreach ($materiaux as $i => $m): ?>
              <tr data-bloc="<?= e($m['nom']) ?>"
                  data-stack="<?= (int) $m['tailleStack'] ?>"
                  data-qte-totale="<?= (int) $m['quantite'] ?>"
                  <?= $i >= NB_MATERIAUX_VISIBLES ? 'data-supplementaire hidden' : '' ?>>
                <td class="materiaux__bloc">
                  <?php if ($m['texture']): ?>
                    <img src="<?= e($m['texture']) ?>" alt="" class="materiaux__icone" width="24" height="24">
                  <?php else: ?>
                    <span class="materiaux__icone" aria-hidden="true"></span>
                  <?php endif; ?>
                  <span class="materiaux__nom"><?= e(nomBloc($m['nom'])) ?></span>
                </td>
                <td class="materiaux__qte"><?= (int) $m['quantite'] ?></td>
                <td class="materiaux__stacks"><?= e(formaterStacks((int) $m['quantite'], (int) $m['tailleStack'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="panneau__pied">
          <?php if ($nbAutres): ?>
            <button type="button" class="panneau__voir-plus" id="btnVoirPlus" aria-expanded="false"
                    data-texte-replie="+ <?= $nbAutres ?> autre<?= $nbAutres > 1 ? 's' : '' ?>"
                    data-texte-deplie="Voir moins">+ <?= $nbAutres ?> autre<?= $nbAutres > 1 ? 's' : '' ?></button>
          <?php endif; ?>
          <p class="panneau__total">
            Total : <span id="totalBlocs"><?= number_format($totalBlocs, 0, ',', ' ') ?></span> blocs ·
            <span id="totalStacks"><?= $totalStacks ?></span> stacks
          </p>
        </div>
      <?php else: ?>
        <p class="panneau__vide">La liste des matériaux n'est pas disponible.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Panneau Description ===== -->
    <section class="panneau" id="panneau-description" role="tabpanel" aria-labelledby="onglet-description" hidden>
      <div class="panneau__entete">
        <h2 class="panneau__titre">Description</h2>
        <button type="button" class="panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>
      <?php if ($tuto['description']): ?>
        <p><?= nl2br(e($tuto['description'])) ?></p>
      <?php else: ?>
        <p class="panneau__vide">Pas de description.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Panneau Vidéo ===== -->
    <section class="panneau" id="panneau-video" role="tabpanel" aria-labelledby="onglet-video" hidden>
      <div class="panneau__entete">
        <h2 class="panneau__titre">Vidéo tuto</h2>
        <button type="button" class="panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>
      <?php if ($video): ?>
        <iframe class="panneau__video" src="<?= e($video) ?>" title="Vidéo du tutoriel <?= e($tuto['titre']) ?>"
                loading="lazy" allowfullscreen
                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"></iframe>
      <?php else: ?>
        <p class="panneau__vide">Pas de vidéo pour ce tutoriel.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Panneau Captures ===== -->
    <section class="panneau" id="panneau-captures" role="tabpanel" aria-labelledby="onglet-captures" hidden>
      <div class="panneau__entete">
        <h2 class="panneau__titre">Captures</h2>
        <button type="button" class="panneau__fermer" data-fermer-panneau aria-label="Fermer le panneau"></button>
      </div>
      <?php if ($captures): ?>
        <div class="captures">
          <?php foreach ($captures as $capture): ?>
            <a href="<?= e($capture['url']) ?>" target="_blank" rel="noopener">
              <img src="<?= e($capture['url']) ?>" alt="<?= e($capture['texteAlt'] ?: $tuto['titre']) ?>" loading="lazy">
            </a>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="panneau__vide">Pas de capture pour ce tutoriel.</p>
      <?php endif; ?>
    </section>

    <!-- ===== Visionneuse 3D ===== -->
    <div class="visionneuse" id="visionneuse" data-fichier="<?= e($tuto['fichierNbt']) ?>"
         data-chargement="<?= $preferences['economieDonnees'] ? 'clic' : 'auto' ?>">
      <div class="visionneuse__aide" id="aide3d">
        <p>Glisse pour tourner · molette pour zoomer · double-clic pour avancer</p>
        <p>Au clavier : flèches pour tourner, + et - pour zoomer</p>
      </div>

      <canvas class="visionneuse__canvas" id="canvas3d" tabindex="0"
              aria-label="Aperçu 3D de la construction <?= e($tuto['titre']) ?>"
              aria-describedby="aide3d"></canvas>

      <p class="visionneuse__etat" id="etat3d" role="status">Chargement de l'aperçu 3D…</p>
      <!-- Mode économie de données : la 3D ne se charge qu'à la demande -->
      <button type="button" class="btn btn--principal visionneuse__charger" id="btnCharger3d" hidden>Charger la vue 3D</button>

      <!-- Vue Minecraft : viseur et aide, affichés pendant le déplacement -->
      <div class="hud-minecraft" id="hudMinecraft" hidden>
        <span class="hud-minecraft__viseur" aria-hidden="true">+</span>
        <p class="hud-minecraft__mode" id="modeDeplacement" aria-live="polite">Mode : marche</p>
        <p class="hud-minecraft__aide">
          ZQSD : se déplacer · Souris : regarder · Espace : sauter / monter · Maj : descendre ·
          F ou double Espace : voler / marcher · Ctrl : courir · Échap : quitter
        </p>
      </div>

      <div class="visionneuse__outils">
        <button type="button" class="btn-outil" id="btnVueMinecraft" disabled>Vue Minecraft</button>
        <button type="button" class="btn-outil" id="btnPleinEcran">Plein écran</button>
        <button type="button" class="btn-outil btn-outil--recentrer" id="btnRecentrer" aria-label="Recentrer la vue"></button>
        <button type="button" class="btn-outil" id="btnZoomPlus" aria-label="Zoomer">+</button>
        <button type="button" class="btn-outil" id="btnZoomMoins" aria-label="Dézoomer">-</button>
      </div>

      <button type="button" class="btn btn--principal visionneuse__lancer" id="btnLancerTuto" disabled>Lancer le tutoriel</button>

      <!-- Barre du mode tutoriel (couche par couche) -->
      <div class="barre-tuto" id="barreTuto" hidden>
        <button type="button" class="barre-tuto__precedent" id="btnCouchePrecedente" aria-label="Couche précédente"></button>
        <div class="barre-tuto__centre">
          <label for="curseurCouche" id="libelleCouche">Couche 1</label>
          <input type="range" id="curseurCouche" min="1" max="1" value="1" step="1">
          <button type="button" class="barre-tuto__quitter" id="btnQuitterTuto">Quitter le tutoriel</button>
        </div>
        <button type="button" class="barre-tuto__suivant" id="btnCoucheSuivante" aria-label="Couche suivante"></button>
      </div>
    </div>
  </div>
</main>
<?php endif; ?>

        <footer>

        </footer>

        <?php if ($tuto): ?>
          <script type="module" src="js/tuto.js"></script>
        <?php endif; ?>
    </body>
</html>
