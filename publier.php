<?php
session_start();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/listesChoix.php';
require_once __DIR__ . '/fonctions/afficherListeChoix.php';
require_once __DIR__ . '/fonctions/jetonCsrf.php';
require_once __DIR__ . '/fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/fonctions/reorganiserFichiers.php';
require_once __DIR__ . '/fonctions/enregistrerNbt.php';
require_once __DIR__ . '/fonctions/enregistrerImage.php';
require_once __DIR__ . '/fonctions/lireBlocs.php';
require_once __DIR__ . '/fonctions/estLienYoutube.php';
require_once __DIR__ . '/fonctions/enregistrerCreation.php';

// Il faut être connecté pour publier
if (!isset($_SESSION['idUtilisateur'])) {
    header('Location: connexion.php?retour=publier.php');
    exit;
}
$idUtilisateur = (int) $_SESSION['idUtilisateur'];

$listes  = listesChoix();
$erreurs = [];

// Valeurs du formulaire (réaffichées en cas d'erreur)
$valeurs = [
    'titre'       => '',
    'description' => '',
    'categorie'   => '',
    'dimension'   => '',
    'difficulte'  => '',
    'tempsEstime' => '',
    'lienVideo'   => '',
    'cgu'         => false,
];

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
        if ($publier && !$valeurs['cgu']) {
            $erreurs[] = 'Tu dois certifier que les captures sont à toi et accepter les CGU.';
        }

        /* ----- Blocs calculés par le navigateur ----- */
        $blocs = [];
        try {
            $blocs = lireBlocs((string) ($_POST['blocs'] ?? ''));
        } catch (RuntimeException $e) {
            $erreurs[] = $e->getMessage();
        }
        if ($publier && !$blocs) {
            $erreurs[] = 'Le fichier .nbt n\'a pas pu être analysé : vérifie qu\'il s\'agit d\'une structure Minecraft.';
        }

        /* ----- Fichiers ----- */
        $fichierNbt = $_FILES['fichierNbt'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $miniature  = $_FILES['miniature']  ?? ['error' => UPLOAD_ERR_NO_FILE];
        $autres     = reorganiserFichiers($_FILES['captures'] ?? null);

        if ($fichierNbt['error'] === UPLOAD_ERR_NO_FILE) {
            $erreurs[] = 'Le fichier .nbt est obligatoire.';
        }
        if ($publier && $miniature['error'] === UPLOAD_ERR_NO_FILE) {
            $erreurs[] = 'La miniature est obligatoire.';
        }
        if (count($autres) > NB_MAX_CAPTURES - 1) {
            $erreurs[] = 'Tu peux ajouter ' . (NB_MAX_CAPTURES - 1) . ' autres captures au maximum.';
        }

        /* ----- Enregistrement ----- */
        if (!$erreurs) {
            $fichiersEnregistres = [];

            try {
                $cheminNbt = enregistrerNbt($fichierNbt);
                $fichiersEnregistres[] = $cheminNbt;

                $captures = [];
                if ($miniature['error'] !== UPLOAD_ERR_NO_FILE) {
                    $url = enregistrerImage($miniature, 'Miniature');
                    $fichiersEnregistres[] = $url;
                    $captures[] = ['url' => $url, 'texteAlt' => $valeurs['titre'] . ' – vue d\'ensemble', 'vue' => 'miniature'];
                }
                foreach ($autres as $i => $image) {
                    $url = enregistrerImage($image, 'Capture ' . ($i + 1));
                    $fichiersEnregistres[] = $url;
                    $captures[] = ['url' => $url, 'texteAlt' => $valeurs['titre'] . ' – capture ' . ($i + 1), 'vue' => null];
                }

                $idCreation = enregistrerCreation($pdo, [
                    'titre'         => $valeurs['titre'],
                    'description'   => $valeurs['description'] ?: null,
                    'fichierNbt'    => $cheminNbt,
                    'categorie'     => $valeurs['categorie'] ?: null,
                    'dimension'     => $valeurs['dimension'] ?: null,
                    'difficulte'    => $valeurs['difficulte'] ?: null,
                    'taille'        => $taille ?: null,
                    'tempsEstime'   => $valeurs['tempsEstime'] !== '' ? (int) $valeurs['tempsEstime'] : null,
                    'lienVideo'     => $valeurs['lienVideo'] ?: null,
                    'statut'        => $publier ? STATUT_PUBLIE : STATUT_BROUILLON,
                    'idUtilisateur' => $idUtilisateur,
                ], $blocs, $captures);

                // Redirection pour éviter un double envoi en cas d'actualisation
                header('Location: tuto.php?id=' . $idCreation . ($publier ? '&publie=1' : '&brouillon=1'));
                exit;

            } catch (RuntimeException $e) {
                $erreurs[] = $e->getMessage();
            } catch (PDOException $e) {
                $erreurs[] = 'Une erreur est survenue lors de l\'enregistrement, réessaie.';
            }

            // Échec : on supprime les fichiers déjà copiés
            foreach ($fichiersEnregistres as $chemin) {
                @unlink(__DIR__ . '/' . $chemin);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Publier mon tutoriel</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>

        </header>
<main class="publier">

  <div class="publier__entete">
    <h1 class="publier__titre">Publier mon tutoriel</h1>
    <a href="aide-publication.php" class="lien-aide">Comment publier mon tutoriel ?</a>
  </div>

  <?php if ($erreurs): ?>
    <div class="alerte alerte--erreur" role="alert">
      <p>Le tutoriel n'a pas été enregistré :</p>
      <ul>
        <?php foreach ($erreurs as $erreur): ?>
          <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
      </ul>
      <p>Pour des raisons de sécurité, les fichiers sont à sélectionner de nouveau.</p>
    </div>
  <?php endif; ?>

  <form class="publier__formulaire" id="formPublier" method="post" action="publier.php" enctype="multipart/form-data"
        data-taille-max-nbt="<?= TAILLE_MAX_NBT ?>"
        data-taille-max-image="<?= TAILLE_MAX_IMAGE ?>"
        data-nb-max-captures="<?= NB_MAX_CAPTURES ?>">
    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
    <!-- Remplis par js/publier.js après lecture du fichier .nbt -->
    <input type="hidden" name="blocs" id="blocs">
    <input type="hidden" name="taille" id="taille">

    <!-- ===== Fichier .nbt ===== -->
    <div class="publier__nbt">
      <label class="depot depot--nbt" for="fichierNbt" data-depot>
        <span class="depot__icone" aria-hidden="true"></span>
        <strong class="depot__titre">Dépose ton fichier .nbt ici *</strong>
        <span class="depot__aide">ou clique pour parcourir · 2 Mo max</span>
        <input type="file" id="fichierNbt" name="fichierNbt" accept=".nbt" required class="depot__input">
      </label>

      <div class="analyse-nbt" id="analyseNbt" aria-live="polite" hidden></div>

      <a href="aide-nbt.php" class="lien-aide">Comment récupérer mon fichier .nbt ?</a>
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
        <div class="champ">
          <span class="champ__libelle" id="libelleMiniature">Miniature *</span>
          <label class="depot depot--image" for="miniature" data-depot aria-describedby="libelleMiniature">
            <span class="depot__icone-plus" aria-hidden="true">+</span>
            <span class="depot__aide">Capture de ta construction en entier (vue d'ensemble)</span>
            <input type="file" id="miniature" name="miniature" accept="image/jpeg,image/png,image/webp" required class="depot__input">
          </label>
          <div class="apercus" id="apercuMiniature"></div>
        </div>

        <div class="champ">
          <span class="champ__libelle" id="libelleCaptures">Autres captures (facultatif)</span>
          <label class="depot depot--image" for="captures" data-depot aria-describedby="libelleCaptures">
            <span class="depot__icone-plus" aria-hidden="true">+</span>
            <span class="depot__aide">Avant, arrière, gauche, droite... <?= NB_MAX_CAPTURES ?> captures max, miniature comprise</span>
            <input type="file" id="captures" name="captures[]" accept="image/jpeg,image/png,image/webp" multiple class="depot__input">
          </label>
          <div class="apercus" id="apercuCaptures"></div>
        </div>
      </div>

      <div class="champ champ--case">
        <input type="checkbox" id="cgu" name="cgu" required <?= $valeurs['cgu'] ? 'checked' : '' ?>>
        <label for="cgu">Je certifie que les captures sont à moi et j'accepte les <a href="cgu.php">CGU</a> *</label>
      </div>

      <div class="publier__actions">
        <!-- formnovalidate : un brouillon n'a besoin que du titre et du fichier .nbt -->
        <button type="submit" name="action" value="brouillon" class="btn btn--secondaire" formnovalidate>Enregistrer en brouillon</button>
        <button type="submit" name="action" value="publier" class="btn btn--principal">Publier</button>
      </div>
    </div>
  </form>
</main>
        <footer>

        </footer>

        <script type="module" src="js/publier.js"></script>
    </body>
</html>