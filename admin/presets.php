<?php
/**
 * Espace admin : presets officiels (structures du jeu ajoutées par l'équipe).
 * L'ajout et la modification passent par ../publier.php en « mode preset ».
 */
require_once __DIR__ . '/../fonctions/demarrerSession.php';
require_once __DIR__ . '/../fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../constantes.php';
require_once __DIR__ . '/../fonctions/chargerPreferences.php';
require_once __DIR__ . '/../fonctions/attributsPreferences.php';

require_once __DIR__ . '/../fonctions/e.php';
require_once __DIR__ . '/../fonctions/jetonCsrf.php';
require_once __DIR__ . '/../fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/../fonctions/exigerAdmin.php';
require_once __DIR__ . '/../fonctions/afficherMenuAdmin.php';
require_once __DIR__ . '/../fonctions/compterSignalementsEnAttente.php';
require_once __DIR__ . '/../fonctions/chargerPresets.php';
require_once __DIR__ . '/../fonctions/supprimerPreset.php';

$idUtilisateur = exigerAdmin($pdo, 'presets.php');

/* =========================================================
   Suppression d'un preset
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'erreur';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;

    if (verifierJetonCsrf($_POST['csrf'] ?? null) && ($_POST['action'] ?? '') === 'supprimer'
        && $id && supprimerPreset($pdo, $id)) {
        $message = 'supprime';
    }
    // Redirection pour éviter un double envoi en cas d'actualisation
    header('Location: presets.php?message=' . $message);
    exit;
}

/* =========================================================
   Données de la page
   ========================================================= */
$recherche = trim((string) ($_GET['q'] ?? ''));
$presets   = chargerPresets($pdo, $recherche);
$jeton     = jetonCsrf();
$preferences = chargerPreferences($pdo, $idUtilisateur);

$statuts = [
    STATUT_PUBLIE    => ['Publié', 'etat--visible'],
    STATUT_BROUILLON => ['Brouillon', 'etat--brouillon'],
    STATUT_MASQUE    => ['Masqué', 'etat--masque'],
];
$messages = [
    'publie'    => ['succes', 'Le preset est publié.'],
    'brouillon' => ['succes', 'Le preset est enregistré en brouillon.'],
    'supprime'  => ['succes', 'Le preset a été supprimé.'],
    'erreur'    => ['erreur', 'La suppression a échoué (preset introuvable ou session expirée).'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Presets officiels – Espace admin</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body class="admin">
        <header>
            <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, '../'); ?>
        </header>

<div class="admin__disposition">
  <?php afficherMenuAdmin('presets.php', compterSignalementsEnAttente($pdo)); ?>

  <main class="admin__contenu presets">
    <div class="admin__entete">
      <div>
        <h1 class="admin__titre">Presets officiels</h1>
        <p class="admin__sous-titre">Structures du jeu ajoutées par l'équipe · vidéo tuto obligatoire</p>
      </div>
      <a href="../publier.php?preset=1" class="btn btn--principal">+ Ajouter un preset</a>
    </div>

    <?php if ($message): ?>
      <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
    <?php endif; ?>

    <!-- Recherche : filtre en direct avec JS, ou envoi du formulaire sans JS -->
    <form method="get" action="presets.php" class="recherche-admin" role="search">
      <label for="recherchePreset" class="sr-only">Rechercher un preset</label>
      <input type="search" id="recherchePreset" name="q" placeholder="Rechercher un preset..."
             value="<?= e($recherche) ?>" aria-describedby="resultatRecherche">
      <p class="sr-only" id="resultatRecherche" aria-live="polite"></p>
    </form>

    <?php if ($presets): ?>
      <div class="tableau-admin">
        <table>
          <thead>
            <tr>
              <th scope="col"><span class="sr-only">Miniature</span></th>
              <th scope="col">Nom</th>
              <th scope="col">Dimension</th>
              <th scope="col">Difficulté</th>
              <th scope="col">Vidéo</th>
              <th scope="col">Visites</th>
              <th scope="col">Statut</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody id="listePresets">
            <?php foreach ($presets as $p):
                $id = (int) $p['idCreation'];
                [$texteStatut, $classeStatut] = $statuts[$p['statut']] ?? [$p['statut'], ''];
                $estPublie = $p['statut'] === STATUT_PUBLIE; ?>
              <tr data-nom="<?= e(mb_strtolower($p['titre'])) ?>">
                <td>
                  <?php if ($p['apercuUrl']): ?>
                    <img src="../<?= e($p['apercuUrl']) ?>" alt="" class="presets__miniature" width="40" height="40" loading="lazy">
                  <?php else: ?>
                    <span class="presets__miniature presets__miniature--vide" aria-hidden="true"></span>
                  <?php endif; ?>
                </td>
                <td><a href="../tuto.php?id=<?= $id ?>"><?= e($p['titre']) ?></a></td>
                <td><?= e($p['dimension'] ?? '—') ?></td>
                <td><?= e($p['difficulte'] ?? '—') ?></td>
                <td>
                  <?php if ($p['lienVideo']): ?>
                    <span class="video video--oui">Oui</span>
                  <?php else: ?>
                    <span class="video video--manquante">Manquante</span>
                  <?php endif; ?>
                </td>
                <td><?= $estPublie ? number_format((int) $p['nbVisites'], 0, ',', ' ') : '—' ?></td>
                <td><span class="etat <?= $classeStatut ?>"><?= e($texteStatut) ?></span></td>
                <td class="presets__actions">
                  <a href="../publier.php?id=<?= $id ?>" class="btn-action btn-action--neutre"
                     aria-label="Modifier : <?= e($p['titre']) ?>">Modifier</a>
                  <form method="post" action="presets.php" class="decision"
                        data-confirmer="Supprimer définitivement le preset « <?= e($p['titre']) ?> » et ses fichiers ?">
                    <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" name="action" value="supprimer" class="btn-action btn-action--danger"
                            aria-label="Supprimer : <?= e($p['titre']) ?>">Supprimer</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p class="bloc-admin__vide" id="aucunResultat" hidden>Aucun preset ne correspond à ta recherche.</p>
      </div>
    <?php elseif ($recherche !== ''): ?>
      <p class="bloc-admin__vide">Aucun preset ne correspond à « <?= e($recherche) ?> ». <a href="presets.php">Tout afficher</a></p>
    <?php else: ?>
      <p class="bloc-admin__vide">Aucun preset pour l'instant. <a href="../publier.php?preset=1">Ajouter le premier</a></p>
    <?php endif; ?>

    <p class="admin__aide admin__aide--attention">
      Un preset sans vidéo reste en brouillon : la vidéo YouTube est obligatoire pour les structures officielles.
    </p>
  </main>
</div>

        <footer>

        </footer>

        <script src="../js/admin-presets.js"></script>
    </body>
</html>
