<?php
/**
 * Espace admin : comptes des membres (recherche, filtres, suspension / réactivation).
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
require_once __DIR__ . '/../fonctions/afficherEnTete.php';
require_once __DIR__ . '/../fonctions/compterSignalementsEnAttente.php';
require_once __DIR__ . '/../fonctions/compterMembres.php';
require_once __DIR__ . '/../fonctions/compterSuspendus.php';
require_once __DIR__ . '/../fonctions/chargerUtilisateursAdmin.php';
require_once __DIR__ . '/../fonctions/deciderSignalementUtilisateur.php';

$idUtilisateur = exigerAdmin($pdo, 'utilisateurs.php');
const PAR_PAGE = 50;

/* =========================================================
   Filtres (dans l'adresse, pour pouvoir revenir à la même vue)
   ========================================================= */
$roles = ['' => 'Tous', 'membre' => 'Membres', ROLE_ADMIN => 'Admins'];

$filtres = [
    'q'         => trim((string) ($_GET['q'] ?? $_POST['q'] ?? '')),
    'role'      => (string) ($_GET['role'] ?? $_POST['role'] ?? ''),
    'suspendus' => ($_GET['suspendus'] ?? $_POST['suspendus'] ?? '') === '1' ? '1' : '',
    'page'      => max(1, (int) ($_GET['page'] ?? $_POST['page'] ?? 1)),
];
if (!isset($roles[$filtres['role']])) {
    $filtres['role'] = '';
}

// Adresse de la page avec les filtres actuels, modifiés par $changements
$adresse = function (array $changements = []) use ($filtres): string {
    $parametres = array_filter(array_merge($filtres, $changements), fn($v) => $v !== '' && $v !== 1);
    return 'utilisateurs.php' . ($parametres ? '?' . http_build_query($parametres) : '');
};

/* =========================================================
   Suspension / réactivation
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = (string) ($_POST['action'] ?? '');
    $id      = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
    $message = 'erreur';

    // Un admin ne peut pas agir sur son propre compte depuis cette page
    if (verifierJetonCsrf($_POST['csrf'] ?? null) && $id && $id !== $idUtilisateur
        && in_array($action, ['suspendre', 'reactiver'], true)
        && deciderSignalementUtilisateur($pdo, $idUtilisateur, $id, $action)) {
        $message = $action;
    }
    // Redirection (on garde la recherche et les filtres) pour éviter un double envoi
    header('Location: ' . $adresse(['message' => $message]));
    exit;
}

/* =========================================================
   Données de la page
   ========================================================= */
$resultat    = chargerUtilisateursAdmin($pdo, $filtres['q'], $filtres['role'], $filtres['suspendus'] === '1',
                                        $filtres['page'], PAR_PAGE);
$nbPages     = max(1, (int) ceil($resultat['total'] / PAR_PAGE));
$nbComptes   = compterMembres($pdo);
$nbSuspendus = compterSuspendus($pdo);
$jeton       = jetonCsrf();
$preferences = chargerPreferences($pdo, $idUtilisateur);

$messages = [
    'suspendre' => ['succes', 'Le compte a été suspendu.'],
    'reactiver' => ['succes', 'Le compte a été réactivé.'],
    'erreur'    => ['erreur', 'L\'action n\'a pas pu être faite (compte introuvable, administrateur ou session expirée).'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;
$nombre = fn(int $n) => number_format($n, 0, ',', ' ');
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Utilisateurs – Espace admin</title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css', '../')) ?>">
    </head>
    <body class="admin">
        <?php afficherEnTete($pdo, $idUtilisateur, '../'); ?>

<div class="admin__disposition">
  <?php afficherMenuAdmin('utilisateurs.php', compterSignalementsEnAttente($pdo)); ?>

  <main id="contenu" class="admin__contenu utilisateurs">
    <h1 class="admin__titre">Utilisateurs</h1>
    <p class="admin__sous-titre"><?= $nombre($nbComptes) ?> compte<?= $nbComptes > 1 ? 's' : '' ?></p>

    <?php if ($message): ?>
      <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
    <?php endif; ?>

    <!-- ===== Recherche et filtres ===== -->
    <form method="get" action="utilisateurs.php" class="filtres-admin" role="search" id="formFiltres">
      <label for="rechercheUtilisateur" class="sr-only">Rechercher un pseudo ou un e-mail</label>
      <input type="search" id="rechercheUtilisateur" name="q" placeholder="Rechercher un pseudo ou un e-mail..."
             value="<?= e($filtres['q']) ?>">

      <label for="filtreRole" class="sr-only">Rôle</label>
      <select id="filtreRole" name="role">
        <?php foreach ($roles as $valeur => $texte): ?>
          <option value="<?= e($valeur) ?>" <?= $valeur === $filtres['role'] ? 'selected' : '' ?>><?= e($texte) ?></option>
        <?php endforeach; ?>
      </select>

      <?php if ($filtres['suspendus']): ?>
        <input type="hidden" name="suspendus" value="1">
      <?php endif; ?>
      <noscript><button type="submit" class="btn btn--secondaire">Filtrer</button></noscript>

      <a href="<?= e($adresse(['suspendus' => $filtres['suspendus'] ? '' : '1', 'page' => 1])) ?>"
         class="btn btn--secondaire<?= $filtres['suspendus'] ? ' btn--actif' : '' ?>"
         aria-pressed="<?= $filtres['suspendus'] ? 'true' : 'false' ?>" role="button">
        Suspendus (<?= $nombre($nbSuspendus) ?>)
      </a>
    </form>

    <!-- ===== Tableau ===== -->
    <?php if ($resultat['lignes']): ?>
      <div class="tableau-admin">
        <table>
          <caption class="sr-only">
            <?= $nombre($resultat['total']) ?> compte<?= $resultat['total'] > 1 ? 's' : '' ?> trouvé<?= $resultat['total'] > 1 ? 's' : '' ?>
          </caption>
          <thead>
            <tr>
              <th scope="col">Pseudo</th>
              <th scope="col">E-mail</th>
              <th scope="col">Rôle</th>
              <th scope="col">Tutoriels</th>
              <th scope="col">Inscrit le</th>
              <th scope="col">Statut</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($resultat['lignes'] as $u):
                $id        = (int) $u['idUtilisateur'];
                $estAdmin  = $u['role'] === ROLE_ADMIN;
                $suspendu  = (bool) $u['estSuspendu'];
                $estMoi    = $id === $idUtilisateur; ?>
              <tr>
                <th scope="row" class="utilisateurs__pseudo"><?= e($u['pseudo']) ?><?= $estMoi ? ' <span class="utilisateurs__moi">(toi)</span>' : '' ?></th>
                <td><a href="mailto:<?= e($u['email']) ?>"><?= e($u['email']) ?></a></td>
                <td><span class="badge <?= $estAdmin ? 'badge--admin' : 'badge--membre' ?>"><?= $estAdmin ? 'Admin' : 'Membre' ?></span></td>
                <td><?= (int) $u['nbTutoriels'] ?></td>
                <td><?= e(date('d/m/Y', strtotime($u['dateInscription']))) ?></td>
                <td>
                  <span class="etat <?= $suspendu ? 'etat--masque' : 'etat--visible' ?>"><?= $suspendu ? 'Suspendu' : 'Actif' ?></span>
                </td>
                <td>
                  <?php if ($estAdmin || $estMoi): ?>
                    <span aria-label="Aucune action possible">—</span>
                  <?php else: ?>
                    <form method="post" action="<?= e($adresse()) ?>" class="decision"
                          data-confirmer="<?= $suspendu
                              ? 'Réactiver le compte de ' . e($u['pseudo']) . ' ? Ses tutoriels redeviendront visibles.'
                              : 'Suspendre le compte de ' . e($u['pseudo']) . ' ? Il ne pourra plus se connecter et ses tutoriels seront masqués.' ?>">
                      <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                      <input type="hidden" name="id" value="<?= $id ?>">
                      <button type="submit" name="action" value="<?= $suspendu ? 'reactiver' : 'suspendre' ?>"
                              class="btn-action <?= $suspendu ? 'btn-action--neutre' : 'btn-action--danger' ?>"
                              aria-label="<?= ($suspendu ? 'Réactiver' : 'Suspendre') . ' ' . e($u['pseudo']) ?>">
                        <?= $suspendu ? 'Réactiver' : 'Suspendre' ?>
                      </button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($nbPages > 1): ?>
        <nav class="pagination" aria-label="Pages de résultats">
          <?php if ($filtres['page'] > 1): ?>
            <a href="<?= e($adresse(['page' => $filtres['page'] - 1])) ?>">← Précédent</a>
          <?php endif; ?>
          <span>Page <?= $filtres['page'] ?> sur <?= $nbPages ?></span>
          <?php if ($filtres['page'] < $nbPages): ?>
            <a href="<?= e($adresse(['page' => $filtres['page'] + 1])) ?>">Suivant →</a>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    <?php else: ?>
      <p class="bloc-admin__vide">Aucun compte ne correspond. <a href="utilisateurs.php">Tout afficher</a></p>
    <?php endif; ?>

    <p class="admin__aide">
      <span>Un compte suspendu ne peut plus se connecter ; ses créations sont masquées jusqu'à une éventuelle réactivation.
      Chaque suspension est gardée dans l'<a href="signalements.php?vue=historique">historique des décisions</a>.</span>
    </p>
  </main>
</div>


        <script src="<?= e(urlVersionnee('js/admin-utilisateurs.js', '../')) ?>"></script>
    </body>
</html>
