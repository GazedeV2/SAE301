<?php
/**
 * Espace admin : catégories des tutoriels.
 * Les blocs, eux, n'ont rien à gérer : noms français, tailles de stack et textures
 * viennent directement des données de Minecraft (voir fonctions/infosBloc.php).
 */
require_once __DIR__ . '/../fonctions/demarrerSession.php';
require_once __DIR__ . '/../fonctions/afficherLienEspaceAdmin.php';
require_once __DIR__ . '/../fonctions/afficherIconePoubelle.php';
demarrerSession();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../constantes.php';
require_once __DIR__ . '/../fonctions/chargerPreferences.php';
require_once __DIR__ . '/../fonctions/attributsPreferences.php';

require_once __DIR__ . '/../fonctions/e.php';
require_once __DIR__ . '/../fonctions/jetonCsrf.php';
require_once __DIR__ . '/../fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/../fonctions/afficherErreurChamp.php';
require_once __DIR__ . '/../fonctions/exigerAdmin.php';
require_once __DIR__ . '/../fonctions/afficherMenuAdmin.php';
require_once __DIR__ . '/../fonctions/afficherEnTete.php';
require_once __DIR__ . '/../fonctions/compterSignalementsEnAttente.php';
require_once __DIR__ . '/../fonctions/chargerCategories.php';
require_once __DIR__ . '/../fonctions/validerNomCategorie.php';
require_once __DIR__ . '/../fonctions/ajouterCategorie.php';
require_once __DIR__ . '/../fonctions/renommerCategorie.php';
require_once __DIR__ . '/../fonctions/supprimerCategorie.php';

$idUtilisateur = exigerAdmin($pdo, 'categories.php');

$erreurs = [];   // ['ajout' => message] ou ['renommer-12' => message]
$saisie  = [];   // valeur à réafficher dans le formulaire en erreur

/* =========================================================
   Traitement des formulaires
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = (string) ($_POST['action'] ?? '');
    $id      = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
    $nom     = trim((string) ($_POST['nom'] ?? ''));
    $message = 'erreur';

    if (verifierJetonCsrf($_POST['csrf'] ?? null)) {
        switch ($action) {
            case 'ajouter':
                if ($probleme = validerNomCategorie($pdo, $nom)) {
                    $erreurs['ajout'] = $probleme;
                    $saisie['ajout'] = $nom;
                } else {
                    ajouterCategorie($pdo, $nom);
                    $message = 'ajoutee';
                }
                break;

            case 'renommer':
                if ($id && ($probleme = validerNomCategorie($pdo, $nom, $id))) {
                    $erreurs["renommer-$id"] = $probleme;
                    $saisie["renommer-$id"] = $nom;
                } elseif ($id && renommerCategorie($pdo, $id, $nom)) {
                    $message = 'renommee';
                }
                break;

            case 'supprimer':
                if ($id && supprimerCategorie($pdo, $id)) {
                    $message = 'supprimee';
                }
                break;
        }
    }

    if (!$erreurs) {
        // Redirection pour éviter un double envoi en cas d'actualisation
        header('Location: categories.php?message=' . $message);
        exit;
    }
}

/* =========================================================
   Données de la page
   ========================================================= */
$categories  = chargerCategories($pdo);
$jeton       = jetonCsrf();
$preferences = chargerPreferences($pdo, $idUtilisateur);

// Blocs : simples chiffres, tout est automatique
$nbBlocsUtilises = (int) $pdo->query('SELECT COUNT(*) FROM bloc')->fetchColumn();
$donneesBlocs    = json_decode((string) @file_get_contents(__DIR__ . '/../donnees/blocs-minecraft.json'), true) ?? [];

$messages = [
    'ajoutee'   => ['succes', 'La catégorie a été ajoutée.'],
    'renommee'  => ['succes', 'La catégorie a été renommée (tutoriels et thèmes favoris mis à jour).'],
    'supprimee' => ['succes', 'La catégorie a été supprimée.'],
    'erreur'    => ['erreur', 'L\'action n\'a pas pu être faite (catégorie introuvable ou session expirée).'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Catégories – Espace admin</title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css', '../')) ?>">
        <!-- Sans JavaScript, tous les formulaires restent visibles -->
        <noscript><style>.categorie__formulaire[hidden] { display: block; }</style></noscript>
    </head>
    <body class="admin">
        <?php afficherEnTete($pdo, $idUtilisateur, '../'); ?>

<div class="admin__disposition">
  <?php afficherMenuAdmin('categories.php', compterSignalementsEnAttente($pdo)); ?>

  <main id="contenu" class="admin__contenu categories">
    <h1 class="admin__titre">Catégories</h1>
    <p class="admin__sous-titre">Listes utilisées dans le formulaire de publication, les thèmes favoris et les recommandations</p>

    <?php if ($message): ?>
      <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
    <?php endif; ?>

    <div class="categories__grille">

      <!-- ===== Catégories ===== -->
      <section class="bloc-admin" aria-labelledby="titreCategories">
        <h2 class="bloc-admin__titre" id="titreCategories">Catégories</h2>

        <?php if ($categories): ?>
          <ul class="liste-categories">
            <?php foreach ($categories as $c):
                $id = (int) $c['idCategorie'];
                $nb = (int) $c['nbTutoriels'];
                $cleErreur = "renommer-$id"; ?>
              <li class="categorie">
                <span class="categorie__nom"><?= e($c['nom']) ?></span>
                <span class="categorie__usage"><?= $nb ?> tuto<?= $nb > 1 ? 's' : '' ?></span>

                <button type="button" class="categorie__modifier" aria-controls="renommer-<?= $id ?>"
                        aria-expanded="<?= isset($erreurs[$cleErreur]) ? 'true' : 'false' ?>"
                        aria-label="Renommer « <?= e($c['nom']) ?> »"></button>

                <form method="post" action="categories.php" class="decision"
                      data-confirmer="Supprimer la catégorie « <?= e($c['nom']) ?> » ?<?= $nb
                          ? "\n$nb tutoriel" . ($nb > 1 ? 's n\'auront' : ' n\'aura') . ' plus de catégorie.' : '' ?>">
                  <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <button type="submit" name="action" value="supprimer" class="categorie__supprimer"
                          aria-label="Supprimer « <?= e($c['nom']) ?> »"><?php afficherIconePoubelle(); ?></button>
                </form>

                <!-- Renommage -->
                <form method="post" action="categories.php" class="categorie__formulaire" id="renommer-<?= $id ?>"
                      <?= isset($erreurs[$cleErreur]) ? '' : 'hidden' ?>>
                  <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                  <input type="hidden" name="id" value="<?= $id ?>">
                  <label for="nom-<?= $id ?>" class="sr-only">Nouveau nom pour « <?= e($c['nom']) ?> »</label>
                  <input type="text" id="nom-<?= $id ?>" name="nom" required maxlength="80"
                         value="<?= e($saisie[$cleErreur] ?? $c['nom']) ?>" aria-describedby="erreur-<?= $id ?>"
                         <?= isset($erreurs[$cleErreur]) ? 'aria-invalid="true"' : '' ?>>
                  <button type="submit" name="action" value="renommer" class="btn-action btn-action--neutre">Enregistrer</button>
                  <button type="button" class="btn-action" data-annuler>Annuler</button>
                  <?php afficherErreurChamp($erreurs, $cleErreur, "erreur-$id"); ?>
                </form>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="bloc-admin__vide">Aucune catégorie : ajoute la première.</p>
        <?php endif; ?>

        <!-- Ajout -->
        <button type="button" class="btn btn--secondaire" aria-controls="formAjout"
                aria-expanded="<?= isset($erreurs['ajout']) ? 'true' : 'false' ?>">+ Ajouter une catégorie</button>
        <form method="post" action="categories.php" class="categorie__formulaire" id="formAjout"
              <?= isset($erreurs['ajout']) ? '' : 'hidden' ?>>
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <label for="nouvelleCategorie">Nom de la nouvelle catégorie</label>
          <input type="text" id="nouvelleCategorie" name="nom" required maxlength="80"
                 value="<?= e($saisie['ajout'] ?? '') ?>" aria-describedby="erreur-ajout"
                 <?= isset($erreurs['ajout']) ? 'aria-invalid="true"' : '' ?>>
          <button type="submit" name="action" value="ajouter" class="btn-action btn-action--neutre">Ajouter</button>
          <button type="button" class="btn-action" data-annuler>Annuler</button>
          <?php afficherErreurChamp($erreurs, 'ajout', 'erreur-ajout'); ?>
        </form>
      </section>

      <!-- ===== Blocs : automatiques ===== -->
      <section class="bloc-admin" aria-labelledby="titreBlocs">
        <h2 class="bloc-admin__titre" id="titreBlocs">Blocs et textures</h2>
        <p>Rien à gérer ici : tout vient directement des fichiers de Minecraft.</p>
        <ul class="liste-infos">
          <li><strong>Textures et modèles 3D</strong> : chargés par Deepslate (dépôt misode/mcmeta).</li>
          <li><strong>Noms français et tailles de stack</strong> : <?= count($donneesBlocs) ?> blocs connus,
              dans <code>donnees/blocs-minecraft.json</code>.</li>
          <li><strong>Liste des blocs du site</strong> : remplie automatiquement à chaque fichier .nbt
              publié (<?= $nbBlocsUtilises ?> bloc<?= $nbBlocsUtilises > 1 ? 's' : '' ?> différent<?= $nbBlocsUtilises > 1 ? 's' : '' ?> utilisé<?= $nbBlocsUtilises > 1 ? 's' : '' ?> pour l'instant).</li>
        </ul>
      </section>
    </div>
  </main>
</div>


        <script src="<?= e(urlVersionnee('js/admin-categories.js', '../')) ?>"></script>
    </body>
</html>
