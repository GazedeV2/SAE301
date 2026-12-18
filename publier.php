<?php
/**
 * Publier un nouveau tutoriel (publier.php)
 * ou modifier un tutoriel existant, brouillon ou publié (publier.php?id=12).
 * Admins : ajouter un preset officiel (publier.php?preset=1) ou modifier n'importe quel preset.
 * La vidéo YouTube est facultative, pour les presets comme pour les tutoriels de la communauté.
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/listesChoix.php';
require_once __DIR__ . '/fonctions/chargerNomsCategories.php';
require_once __DIR__ . '/fonctions/afficherListeChoix.php';
require_once __DIR__ . '/fonctions/jetonCsrf.php';
require_once __DIR__ . '/fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/fonctions/reorganiserFichiers.php';
require_once __DIR__ . '/fonctions/enregistrerNbt.php';
require_once __DIR__ . '/fonctions/enregistrerImage.php';
require_once __DIR__ . '/fonctions/lireBlocs.php';
require_once __DIR__ . '/fonctions/estLienYoutube.php';
require_once __DIR__ . '/fonctions/enregistrerCreation.php';
require_once __DIR__ . '/fonctions/chargerCreationModifiable.php';
require_once __DIR__ . '/fonctions/mettreAJourCreation.php';
require_once __DIR__ . '/fonctions/supprimerFichiers.php';
require_once __DIR__ . '/fonctions/estAdmin.php';
require_once __DIR__ . '/fonctions/afficherEnTete.php';
require_once __DIR__ . '/fonctions/afficherPiedDePage.php';

/* =========================================================
   Mode : création ou modification
   ========================================================= */
$idCreation    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$presetDemande = !$idCreation && ($_GET['preset'] ?? '') === '1';
$adressePage   = 'publier.php' . ($idCreation ? '?id=' . $idCreation : ($presetDemande ? '?preset=1' : ''));

// Il faut être connecté pour publier
if (!isset($_SESSION['idUtilisateur'])) {
    header('Location: connexion.php?retour=' . urlencode($adressePage));
    exit;
}
$idUtilisateur = (int) $_SESSION['idUtilisateur'];
$estAdmin = estAdmin($pdo, $idUtilisateur);

$existante = null;
if ($idCreation) {
    $existante = chargerCreationModifiable($pdo, $idCreation, $idUtilisateur, $estAdmin);
    if (!$existante) {
        // N'existe pas ou n'appartient pas à l'utilisateur
        header('Location: compte.php');
        exit;
    }
}
$modification = $existante !== null;
// Mode preset : nouveau preset demandé par un admin, ou modification d'un preset existant
$modePreset   = $modification ? (bool) $existante['estPreset'] : ($presetDemande && $estAdmin);
$dejaPublie   = $modification && in_array($existante['statut'], [STATUT_PUBLIE, STATUT_MASQUE], true);
$estMasque    = $modification && $existante['statut'] === STATUT_MASQUE;
// Un admin modifie le tutoriel d'un membre (page « Tutoriels » de l'espace admin)
$editionAdmin = $modification && !$modePreset && $estAdmin
    && (int) $existante['idUtilisateur'] !== $idUtilisateur;

// Captures déjà enregistrées : la miniature d'un côté, les autres de l'autre
$miniatureExistante = null;
$autresExistantes   = [];
foreach ($existante['captures'] ?? [] as $capture) {
    if ($capture['vue'] === 'miniature' && !$miniatureExistante) {
        $miniatureExistante = $capture;
    } else {
        $autresExistantes[] = $capture;
    }
}

$listes  = listesChoix();
$listes['categories'] = chargerNomsCategories($pdo); // gérées dans l'espace admin
$erreurs = [];

// Valeurs du formulaire : celles de la création existante, ou vides
$valeurs = [
    'titre'       => $existante['titre'] ?? '',
    'description' => $existante['description'] ?? '',
    'categorie'   => $existante['categorie'] ?? '',
    'dimension'   => $existante['dimension'] ?? '',
    'difficulte'  => $existante['difficulte'] ?? '',
    'tempsEstime' => isset($existante['tempsEstime']) ? (string) $existante['tempsEstime'] : '',
    'lienVideo'   => $existante['lienVideo'] ?? '',
    'cgu'         => false,
];
$capturesASupprimer = []; // identifiants des captures existantes cochées « Supprimer »

/* =========================================================
   Traitement du formulaire
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Si l'envoi dépasse post_max_size, PHP vide $_POST et $_FILES
    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $erreurs[] = 'L\'ensemble des fichiers envoyés est trop lourd.';
    } elseif (!verifierJetonCsrf($_POST['csrf'] ?? null)) {
        $erreurs[] = 'La session a expiré, recharge la page et réessaie.';
    } else {
        $publier = ($_POST['action'] ?? '') === 'publier';

        foreach (['titre', 'description', 'categorie', 'dimension', 'difficulte', 'tempsEstime', 'lienVideo'] as $cle) {
            $valeurs[$cle] = trim((string) ($_POST[$cle] ?? ''));
        }
        $valeurs['cgu'] = isset($_POST['cgu']);
        $taille = (string) ($_POST['taille'] ?? '');

        // Seules les captures qui appartiennent vraiment à cette création
        $idsAutres = array_map(fn($c) => (int) $c['idCapture'], $autresExistantes);
        $capturesASupprimer = array_values(array_intersect(
            array_map('intval', (array) ($_POST['supprimerCaptures'] ?? [])),
            $idsAutres
        ));

        /* ----- Champs texte ----- */
        if ($valeurs['titre'] === '') {
            $erreurs[] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($valeurs['titre']) > 150) {
            $erreurs[] = 'Le titre ne doit pas dépasser 150 caractères.';
        }

        // Listes : seules les valeurs proposées sont acceptées
        $controles = [
            'categorie'   => [$listes['categories'], 'une catégorie'],
            'dimension'   => [$listes['dimensions'], 'une dimension'],
            'difficulte'  => [$listes['difficultes'], 'une difficulté'],
            'tempsEstime' => [array_map('strval', array_keys($listes['temps'])), 'un temps estimé'],
        ];
        foreach ($controles as $cle => [$autorisees, $libelle]) {
            if ($valeurs[$cle] !== '' && !in_array($valeurs[$cle], $autorisees, true)) {
                $valeurs[$cle] = '';
            }
            if ($publier && $valeurs[$cle] === '') {
                $erreurs[] = "Choisis $libelle.";
            }
        }

        if ($publier && $valeurs['description'] === '') {
            $erreurs[] = 'La description est obligatoire.';
        }
        if ($valeurs['lienVideo'] !== '' && !estLienYoutube($valeurs['lienVideo'])) {
            $erreurs[] = 'Le lien vidéo doit être une adresse YouTube.';
        }
        if (!in_array($taille, $listes['tailles'], true)) {
            $taille = '';
        }
        // L'admin qui corrige le tutoriel d'un membre ne certifie pas des captures qui ne sont pas à lui
        if ($publier && !$valeurs['cgu'] && !$editionAdmin) {
            $erreurs[] = 'Tu dois certifier que les captures sont à toi et accepter les CGU.';
        }

        /* ----- Fichiers envoyés ----- */
        $fichierNbt = $_FILES['fichierNbt'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $miniature  = $_FILES['miniature']  ?? ['error' => UPLOAD_ERR_NO_FILE];
        $nouvelles  = reorganiserFichiers($_FILES['captures'] ?? null);

        $nouveauNbt       = $fichierNbt['error'] !== UPLOAD_ERR_NO_FILE;
        $nouvelleMini     = $miniature['error'] !== UPLOAD_ERR_NO_FILE;

        if (!$nouveauNbt && !$modification) {
            $erreurs[] = 'Le fichier .nbt est obligatoire.';
        }
        if ($publier && !$nouvelleMini && !$miniatureExistante) {
            $erreurs[] = 'La miniature est obligatoire.';
        }

        $nbAutresGardees = count($autresExistantes) - count($capturesASupprimer);
        if ($nbAutresGardees + count($nouvelles) > NB_MAX_CAPTURES - 1) {
            $erreurs[] = 'Tu peux avoir ' . (NB_MAX_CAPTURES - 1) . ' autres captures au maximum.';
        }

        /* ----- Blocs calculés par le navigateur ----- */
        // Sans nouveau .nbt en modification, on garde les blocs déjà enregistrés (null)
        $blocs = null;
        if ($nouveauNbt || !$modification) {
            try {
                $blocs = lireBlocs((string) ($_POST['blocs'] ?? ''));
            } catch (RuntimeException $e) {
                $erreurs[] = $e->getMessage();
                $blocs = [];
            }
        }
        $aDesBlocs = $blocs !== null ? (bool) $blocs : $existante['nbTypesBlocs'] > 0;
        if ($publier && !$aDesBlocs) {
            $erreurs[] = 'Le fichier .nbt n\'a pas pu être analysé : vérifie qu\'il s\'agit d\'une structure Minecraft.';
        }

        /* ----- Enregistrement ----- */
        if (!$erreurs) {
            $fichiersEnvoyes = []; // à effacer si l'enregistrement échoue

            try {
                $cheminNbt = $existante['fichierNbt'] ?? null;
                if ($nouveauNbt) {
                    $cheminNbt = enregistrerNbt($fichierNbt);
                    $fichiersEnvoyes[] = $cheminNbt;
                }

                // Liste finale et ordonnée des captures : miniature, anciennes gardées, nouvelles
                $urlsFinales = [];
                if ($nouvelleMini) {
                    $url = enregistrerImage($miniature, 'Miniature');
                    $fichiersEnvoyes[] = $url;
                    $urlsFinales[] = ['url' => $url, 'vue' => 'miniature'];
                } elseif ($miniatureExistante) {
                    $urlsFinales[] = ['url' => $miniatureExistante['url'], 'vue' => 'miniature'];
                }
                foreach ($autresExistantes as $capture) {
                    if (!in_array((int) $capture['idCapture'], $capturesASupprimer, true)) {
                        $urlsFinales[] = ['url' => $capture['url'], 'vue' => $capture['vue']];
                    }
                }
                foreach ($nouvelles as $i => $image) {
                    $url = enregistrerImage($image, 'Capture ' . ($i + 1));
                    $fichiersEnvoyes[] = $url;
                    $urlsFinales[] = ['url' => $url, 'vue' => null];
                }

                // Textes alternatifs recalculés avec le titre actuel
                $captures = [];
                $numero = 0;
                foreach ($urlsFinales as $capture) {
                    $texteAlt = $capture['vue'] === 'miniature'
                        ? $valeurs['titre'] . ' – vue d\'ensemble'
                        : $valeurs['titre'] . ' – capture ' . (++$numero);
                    $captures[] = $capture + ['texteAlt' => $texteAlt];
                }

                $champs = [
                    'titre'         => $valeurs['titre'],
                    'description'   => $valeurs['description'] ?: null,
                    'fichierNbt'    => $cheminNbt,
                    'categorie'     => $valeurs['categorie'] ?: null,
                    'dimension'     => $valeurs['dimension'] ?: null,
                    'difficulte'    => $valeurs['difficulte'] ?: null,
                    // Sans nouveau .nbt, la taille calculée auparavant reste valable
                    'taille'        => $nouveauNbt || !$modification ? ($taille ?: null) : $existante['taille'],
                    'tempsEstime'   => $valeurs['tempsEstime'] !== '' ? (int) $valeurs['tempsEstime'] : null,
                    'lienVideo'     => $valeurs['lienVideo'] ?: null,
                    'estPreset'     => $modePreset ? 1 : 0,
                    // Masqué après signalements : seul un admin peut le rendre de nouveau visible
                    'statut'        => $estMasque ? STATUT_MASQUE : ($publier ? STATUT_PUBLIE : STATUT_BROUILLON),
                    'idUtilisateur' => $idUtilisateur,
                ];

                if ($modification) {
                    // Propriétaire d'origine : un admin peut modifier le preset d'un autre admin
                    mettreAJourCreation($pdo, $idCreation, (int) $existante['idUtilisateur'], $champs, $blocs, $captures);

                    // Les anciens fichiers remplacés ou retirés ne servent plus
                    $urlsGardees = array_column($captures, 'url');
                    $anciens = array_filter(
                        array_column($existante['captures'], 'url'),
                        fn($url) => !in_array($url, $urlsGardees, true)
                    );
                    if ($nouveauNbt) {
                        $anciens[] = $existante['fichierNbt'];
                    }
                    supprimerFichiers($anciens);
                } else {
                    $idCreation = enregistrerCreation($pdo, $champs, $blocs, $captures);
                }

                // Redirection pour éviter un double envoi en cas d'actualisation
                if ($modePreset || $editionAdmin) {
                    header('Location: admin/presets.php?message=' . ($publier ? 'publie' : 'brouillon'));
                } else {
                    header('Location: tuto3D.php?id=' . $idCreation . ($publier ? '&publie=1' : '&brouillon=1'));
                }
                exit;

            } catch (PDOException $e) {
                // À tester AVANT RuntimeException (PDOException en hérite) :
                // on n'affiche jamais le message SQL brut à l'utilisateur
                $erreurs[] = 'Une erreur est survenue lors de l\'enregistrement, réessaie.';
            } catch (RuntimeException $e) {
                $erreurs[] = $e->getMessage(); // messages des fonctions d'envoi de fichiers
            }

            // Échec : on supprime les fichiers qui venaient d'être copiés
            supprimerFichiers($fichiersEnvoyes);
        }
    }
}

if ($modePreset) {
    $titrePage = $modification ? 'Modifier le preset officiel' : 'Ajouter un preset officiel';
} elseif ($editionAdmin) {
    $titrePage = 'Modifier un tutoriel de la communauté';
} else {
    $titrePage = $dejaPublie ? 'Modifier mon tutoriel' : 'Publier mon tutoriel';
}

// Préférences d'affichage (valeurs par défaut pour un visiteur)
$preferences = chargerPreferences($pdo, $idUtilisateur);
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $titrePage ?></title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
    </head>
    <body>
        <?php afficherEnTete($pdo, $idUtilisateur); ?>
<main class="publier" id="contenu">

  <div class="publier__entete">
    <h1 class="publier__titre"><?= $titrePage ?></h1>
    <?php if ($modePreset || $editionAdmin): ?>
      <a href="admin/presets.php" class="lien-aide">← Retour aux tutoriels de l'espace admin</a>
    <?php endif; ?>
    <!-- Relance le guide en 6 étapes (js/tutoPublier.js) -->
    <button type="button" class="lien-aide" data-tuto="relancer" aria-haspopup="dialog">Comment publier mon tutoriel ?</button>
  </div>

  <?php if ($estMasque): ?>
    <p class="alerte alerte--info">
      Ce tutoriel est masqué suite à des signalements. Tu peux le corriger :
      un administrateur décidera ensuite de le rendre de nouveau visible.
    </p>
  <?php endif; ?>

  <?php if ($erreurs): ?>
    <div class="alerte alerte--erreur" role="alert">
      <p>Le tutoriel n'a pas été enregistré :</p>
      <ul>
        <?php foreach ($erreurs as $erreur): ?>
          <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
      <p>Pour des raisons de sécurité, les nouveaux fichiers sont à sélectionner de nouveau.</p>
    </div>
  <?php endif; ?>

  <form class="publier__formulaire" id="formPublier" method="post" action="<?= e($adressePage) ?>" enctype="multipart/form-data"
        data-taille-max-nbt="<?= TAILLE_MAX_NBT ?>"
        data-taille-max-image="<?= TAILLE_MAX_IMAGE ?>"
        data-nb-max-captures="<?= NB_MAX_CAPTURES ?>"
        data-blocs-existants="<?= $modification && $existante['nbTypesBlocs'] > 0 ? '1' : '0' ?>">
    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
    <!-- Remplis par js/publier.js après lecture d'un fichier .nbt -->
    <input type="hidden" name="blocs" id="blocs">
    <input type="hidden" name="taille" id="taille">

    <!-- ===== Fichier .nbt ===== -->
    <div class="publier__nbt">
      <label class="depot depot--nbt" for="fichierNbt" data-depot>
        <span class="depot__icone" aria-hidden="true"></span>
        <strong class="depot__titre">
          <?= $modification ? 'Dépose un nouveau fichier .nbt pour remplacer l\'actuel' : 'Dépose ton fichier .nbt ici *' ?>
        </strong>
        <span class="depot__aide">ou clique pour parcourir · 2 Mo max</span>
        <input type="file" id="fichierNbt" name="fichierNbt" accept=".nbt" class="depot__input"
               <?= $modification ? '' : 'required' ?>>
      </label>

      <?php if ($modification): ?>
        <p class="depot__actuel">
          Fichier actuel conservé si tu n'en déposes pas de nouveau
          <?= $existante['taille'] ? '(structure ' . e(mb_strtolower($existante['taille'])) . ', ' . (int) $existante['nbTypesBlocs'] . ' types de blocs)' : '' ?>.
        </p>
      <?php endif; ?>

      <div class="analyse-nbt" id="analyseNbt" aria-live="polite" hidden></div>

      <!-- Aperçu 3D du fichier déposé (js/apercuStructure.js, chargé seulement quand il sert) -->
      <div class="apercu-nbt" id="apercuNbt" hidden
           data-chargement="<?= $preferences['economieDonnees'] ? 'clic' : 'auto' ?>">
        <canvas class="apercu-nbt__canvas" id="canvasApercu" tabindex="0"
                aria-label="Aperçu 3D de la structure déposée" aria-describedby="aideApercu"></canvas>
        <p class="apercu-nbt__etat" id="etatApercu" role="status" hidden></p>
        <!-- Mode économie de données : la 3D ne se charge qu'à la demande -->
        <button type="button" class="btn apercu-nbt__charger" id="btnApercu" hidden>Afficher l'aperçu 3D</button>
        <p class="apercu-nbt__aide" id="aideApercu">Glisse ou utilise les flèches pour faire tourner</p>
      </div>
    </div>

    <!-- ===== Informations ===== -->
    <div class="publier__champs">

      <div class="champ">
        <label for="titre">Titre *</label>
        <input type="text" id="titre" name="titre" maxlength="150" required
               placeholder="Ma maison médiévale" value="<?= e($valeurs['titre']) ?>">
      </div>

      <div class="champ">
        <label for="description">Description *</label>
        <textarea id="description" name="description" rows="3" required
                  placeholder="Décris ta construction..."><?= e($valeurs['description']) ?></textarea>
      </div>

      <div class="champs-ligne">
        <div class="champ">
          <label for="categorie">Catégorie *</label>
          <?php afficherListeChoix('categorie', $listes['categories'], $valeurs['categorie']); ?>
        </div>
        <div class="champ">
          <label for="dimension">Dimension *</label>
          <?php afficherListeChoix('dimension', $listes['dimensions'], $valeurs['dimension']); ?>
        </div>
        <div class="champ">
          <label for="difficulte">Difficulté *</label>
          <?php afficherListeChoix('difficulte', $listes['difficultes'], $valeurs['difficulte']); ?>
        </div>
        <div class="champ">
          <label for="tempsEstime">Temps estimé *</label>
          <?php afficherListeChoix('tempsEstime', $listes['temps'], $valeurs['tempsEstime']); ?>
        </div>
      </div>

      <div class="champ">
        <label for="lienVideo">Lien du tuto YouTube (facultatif)</label>
        <input type="url" id="lienVideo" name="lienVideo" maxlength="500"
               placeholder="https://youtube.com/watch?v=..." value="<?= e($valeurs['lienVideo']) ?>">
      </div>

      <div class="champs-ligne">
        <!-- Miniature -->
        <div class="champ">
          <span class="champ__libelle" id="libelleMiniature">Miniature *</span>

          <?php if ($miniatureExistante): ?>
            <figure class="capture-existante">
              <img src="<?= e($miniatureExistante['url']) ?>" alt="Miniature actuelle">
              <figcaption>Miniature actuelle : dépose une image pour la remplacer</figcaption>
            </figure>
          <?php endif; ?>

          <label class="depot depot--image" for="miniature" data-depot aria-describedby="libelleMiniature">
            <span class="depot__icone-plus" aria-hidden="true">+</span>
            <span class="depot__aide">Capture de ta construction en entier (vue d'ensemble)</span>
            <input type="file" id="miniature" name="miniature" accept="image/jpeg,image/png,image/webp" class="depot__input"
                   <?= $miniatureExistante ? '' : 'required' ?>>
          </label>
          <div class="apercus" id="apercuMiniature"></div>
        </div>

        <!-- Autres captures -->
        <div class="champ">
          <span class="champ__libelle" id="libelleCaptures">Autres captures (facultatif)</span>

          <?php if ($autresExistantes): ?>
            <ul class="captures-existantes">
              <?php foreach ($autresExistantes as $capture):
                  $idCapture = (int) $capture['idCapture']; ?>
                <li class="capture-existante">
                  <img src="<?= e($capture['url']) ?>" alt="<?= e($capture['texteAlt'] ?? 'Capture') ?>">
                  <label>
                    <input type="checkbox" name="supprimerCaptures[]" value="<?= $idCapture ?>" data-capture-existante
                           <?= in_array($idCapture, $capturesASupprimer, true) ? 'checked' : '' ?>>
                    Supprimer
                  </label>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>

          <label class="depot depot--image" for="captures" data-depot aria-describedby="libelleCaptures">
            <span class="depot__icone-plus" aria-hidden="true">+</span>
            <span class="depot__aide">Avant, arrière, gauche, droite... <?= NB_MAX_CAPTURES ?> captures max, miniature comprise</span>
            <input type="file" id="captures" name="captures[]" accept="image/jpeg,image/png,image/webp" multiple class="depot__input">
          </label>
          <div class="apercus" id="apercuCaptures"></div>
        </div>
      </div>

      <?php if (!$editionAdmin): ?>
      <div class="champ champ--case">
        <input type="checkbox" id="cgu" name="cgu" required <?= $valeurs['cgu'] ? 'checked' : '' ?>>
        <label for="cgu">Je certifie que les captures sont à moi et j'accepte les <a href="cgu.php">CGU</a> *</label>
      </div>
      <?php endif; ?>

      <div class="publier__actions">
        <!-- formnovalidate : un brouillon n'a besoin que du titre et du fichier .nbt -->
        <button type="submit" name="action" value="brouillon" class="btn btn--secondaire" formnovalidate>Enregistrer en brouillon</button>
        <button type="submit" name="action" value="publier" class="btn btn--principal">
          <?= $dejaPublie ? 'Enregistrer les changements' : 'Publier' ?>
        </button>
      </div>
    </div>
  </form>
</main>
        <?php afficherPiedDePage(); ?>

          <!-- Tutoriel de publication (6 étapes), géré par js/tutoPublier.js.
               Il s'ouvre tout seul à la première publication (data-auto), une seule fois par compte
               (data-cle), et le bouton « Comment publier mon tutoriel ? » le relance. -->
          <div class="tuto-guide" id="tutoGuide" data-cle="tutoPublierVu-<?= $idUtilisateur ?>"
               data-auto="<?= $modification ? '0' : '1' ?>" hidden>
            <div class="tuto-guide__trou" aria-hidden="true"></div>
            <section class="tuto-guide__carte" role="dialog" aria-modal="true"
                     aria-labelledby="tutoTitre" aria-describedby="tutoTexte tutoListe">
              <p class="tuto-guide__etape" id="tutoEtape"></p>
              <h2 class="tuto-guide__titre" id="tutoTitre" tabindex="-1"></h2>
              <p class="tuto-guide__texte" id="tutoTexte"></p>
              <!-- Marche à suivre de l'étape (rempli par js/tutoPublier.js si l'étape en a une) -->
              <ol class="tuto-guide__liste" id="tutoListe" hidden></ol>
              <div class="tuto-guide__bas">
                <div>
                  <ol class="tuto-guide__points" aria-hidden="true">
                    <?php for ($i = 0; $i < 6; $i++): ?><li class="tuto-guide__point"></li><?php endfor; ?>
                  </ol>
                  <button type="button" class="tuto-guide__passer" data-tuto="passer">Passer le tuto</button>
                </div>
                <div class="tuto-guide__boutons">
                  <button type="button" class="tuto-guide__bouton" data-tuto="precedent">Précédent</button>
                  <button type="button" class="tuto-guide__bouton" data-tuto="suivant">Suivant</button>
                </div>
              </div>
            </section>
          </div>
          <script src="<?= e(urlVersionnee('js/tutoPublier.js')) ?>" defer></script>

        <script type="module" src="<?= e(urlVersionnee('js/publier.js')) ?>"></script>
    </body>
</html>
