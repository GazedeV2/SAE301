<?php
/**
 * Espace admin : signalements à traiter (et historique des décisions avec ?vue=historique).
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
require_once __DIR__ . '/../fonctions/chargerSignalementsATraiter.php';
require_once __DIR__ . '/../fonctions/deciderSignalementCreation.php';
require_once __DIR__ . '/../fonctions/deciderSignalementUtilisateur.php';
require_once __DIR__ . '/../fonctions/chargerHistoriqueDecisions.php';
require_once __DIR__ . '/../fonctions/afficherBoutonDecision.php';

$idUtilisateur = exigerAdmin($pdo, 'signalements.php');

// Actions autorisées pour chaque type de contenu
const ACTIONS = [
    'creation'    => ['retablir', 'ignorer', 'modifier', 'supprimer'],
    'utilisateur' => ['ignorer', 'suspendre'],
];
const LIBELLES_ACTIONS = [
    'retablir'  => 'Rétabli',
    'ignorer'   => 'Signalements ignorés',
    'modifier'  => 'Modifié',
    'supprimer' => 'Supprimé',
    'suspendre' => 'Compte suspendu',
    'reactiver' => 'Compte réactivé',
];

$erreurModification = null; // [id du tutoriel, message] si le titre envoyé est invalide

/* =========================================================
   Traitement d'une décision
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typeCible = (string) ($_POST['typeCible'] ?? '');
    $action    = (string) ($_POST['action'] ?? '');
    $id        = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
    $message   = 'erreur';

    if (verifierJetonCsrf($_POST['csrf'] ?? null) && $id && in_array($action, ACTIONS[$typeCible] ?? [], true)) {
        if ($typeCible === 'creation') {
            $titre = trim((string) ($_POST['titre'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));

            if ($action === 'modifier' && ($titre === '' || mb_strlen($titre) > 150)) {
                $erreurModification = [$id, 'Le titre est obligatoire (150 caractères maximum).'];
            } elseif (deciderSignalementCreation($pdo, $idUtilisateur, $id, $action, $titre, $description)) {
                $message = $action;
            }
        } elseif (deciderSignalementUtilisateur($pdo, $idUtilisateur, $id, $action)) {
            $message = $action;
        }
    }

    if (!$erreurModification) {
        // Redirection pour éviter un double envoi en cas d'actualisation
        header('Location: signalements.php?message=' . $message);
        exit;
    }
}

/* =========================================================
   Données de la page
   ========================================================= */
$vueHistorique = ($_GET['vue'] ?? '') === 'historique';
$nbEnAttente   = compterSignalementsEnAttente($pdo);
$aTraiter      = $vueHistorique ? [] : chargerSignalementsATraiter($pdo);
$historique    = $vueHistorique ? chargerHistoriqueDecisions($pdo) : [];
$jeton         = jetonCsrf();
$preferences   = chargerPreferences($pdo, $idUtilisateur);

$messages = [
    'retablir'  => ['succes', 'Le tutoriel est de nouveau visible.'],
    'ignorer'   => ['succes', 'Les signalements ont été ignorés.'],
    'modifier'  => ['succes', 'Le tutoriel a été modifié et est visible.'],
    'supprimer' => ['succes', 'Le tutoriel a été supprimé.'],
    'suspendre' => ['succes', 'Le compte a été suspendu.'],
    'erreur'    => ['erreur', 'La décision n\'a pas pu être appliquée (contenu introuvable ou session expirée).'],
];
$message = $messages[$_GET['message'] ?? ''] ?? null;
$date = fn(string $d) => date('d/m/Y à H:i', strtotime($d));
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $vueHistorique ? 'Historique des décisions' : 'Signalements' ?> – Espace admin</title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css', '../')) ?>">
    </head>
    <body class="admin">
        <?php afficherEnTete($pdo, $idUtilisateur, '../'); ?>

<div class="admin__disposition">
  <?php afficherMenuAdmin('signalements.php', $nbEnAttente); ?>

  <main id="contenu" class="admin__contenu signalements">

<?php if ($vueHistorique): ?>
    <!-- ===================== Historique ===================== -->
    <h1 class="admin__titre">Historique des décisions</h1>
    <p class="admin__sous-titre"><a href="signalements.php">← Retour aux signalements à traiter</a></p>

    <?php if ($historique): ?>
      <div class="tableau-admin">
        <table>
          <thead>
            <tr>
              <th scope="col">Date</th>
              <th scope="col">Contenu</th>
              <th scope="col">Type</th>
              <th scope="col">Signal.</th>
              <th scope="col">Motifs</th>
              <th scope="col">Décision</th>
              <th scope="col">Par</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($historique as $d): ?>
              <tr>
                <td><?= e($date($d['dateDecision'])) ?></td>
                <td><?= e($d['cible']) ?></td>
                <td><?= $d['typeCible'] === 'creation' ? 'Construction' : 'Utilisateur' ?></td>
                <td><?= (int) $d['nbSignalements'] ?></td>
                <td><?= nl2br(e($d['motifs'] ?? '')) ?></td>
                <td><?= e(LIBELLES_ACTIONS[$d['action']] ?? $d['action']) ?></td>
                <td><?= e($d['admin'] ?? 'Compte supprimé') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="bloc-admin__vide">Aucune décision pour l'instant.</p>
    <?php endif; ?>

<?php else: ?>
    <!-- ===================== Signalements à traiter ===================== -->
    <h1 class="admin__titre">Signalements</h1>
    <p class="admin__sous-titre">
      À <?= SEUIL_MASQUAGE ?> signalements, un contenu est masqué automatiquement en attendant ta décision.
    </p>

    <?php if ($message): ?>
      <p class="alerte alerte--<?= $message[0] ?>" role="status"><?= e($message[1]) ?></p>
    <?php endif; ?>

    <?php if ($aTraiter): ?>
      <div class="tableau-admin">
        <table>
          <thead>
            <tr>
              <th scope="col">Contenu</th>
              <th scope="col">Type</th>
              <th scope="col"><abbr title="Nombre de signalements">Signal.</abbr></th>
              <th scope="col">Motif</th>
              <th scope="col">État</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($aTraiter as $i => $g):
                $estCreation = $g['typeCible'] === 'creation';
                $nb = count($g['signalements']);
                $lien = $estCreation ? '../tuto3D.php?id=' . $g['id'] : null;
                $modifOuverte = $erreurModification && $estCreation && $erreurModification[0] === $g['id']; ?>
              <tr class="signalement<?= $g['masque'] ? ' signalement--masque' : '' ?>"
                  <?= $lien ? 'data-href="' . e($lien) . '"' : '' ?>>
                <td class="signalement__contenu">
                  <?php if ($lien): ?>
                    <a href="<?= e($lien) ?>"><?= e($g['nom']) ?></a>
                  <?php else: ?>
                    <?= e($g['nom']) ?>
                  <?php endif; ?>
                </td>
                <td><?= $estCreation ? 'Construction' : 'Utilisateur' ?></td>
                <td>
                  <button type="button" class="lien-bouton" aria-expanded="false" aria-controls="details-<?= $i ?>"
                          aria-label="Voir les <?= $nb ?> signalement<?= $nb > 1 ? 's' : '' ?> de <?= e($g['nom']) ?>"><?= $nb ?></button>
                </td>
                <td><?= e($g['signalements'][0]['motif']) ?></td>
                <td>
                  <?php if ($estCreation): ?>
                    <span class="etat <?= $g['masque'] ? 'etat--masque' : 'etat--visible' ?>"><?= $g['masque'] ? 'Masqué' : 'Visible' ?></span>
                  <?php else: ?>
                    <span class="etat <?= $g['estSuspendu'] ? 'etat--masque' : 'etat--visible' ?>"><?= $g['estSuspendu'] ? 'Suspendu' : 'Visible' ?></span>
                  <?php endif; ?>
                </td>
                <td class="signalement__actions">
                  <?php if ($estCreation): ?>
                    <?php if ($g['masque']): ?>
                      <?php afficherBoutonDecision($jeton, 'creation', $g['id'], 'retablir', 'Rétablir', 'btn-action--neutre', null, $g['nom']); ?>
                    <?php else: ?>
                      <?php afficherBoutonDecision($jeton, 'creation', $g['id'], 'ignorer', 'Ignorer', 'btn-action--neutre', null, $g['nom']); ?>
                    <?php endif; ?>
                    <button type="button" class="btn-action btn-action--neutre" aria-expanded="<?= $modifOuverte ? 'true' : 'false' ?>"
                            aria-controls="modifier-<?= $i ?>" aria-label="Modifier : <?= e($g['nom']) ?>">Modifier</button>
                    <?php afficherBoutonDecision($jeton, 'creation', $g['id'], 'supprimer', 'Supprimer', 'btn-action--danger',
                        'Supprimer définitivement « ' . $g['titre'] . ' » et ses fichiers ?', $g['nom']); ?>
                  <?php else: ?>
                    <?php afficherBoutonDecision($jeton, 'utilisateur', $g['id'], 'ignorer', 'Ignorer', 'btn-action--neutre', null, $g['nom']); ?>
                    <?php if (!$g['estSuspendu'] && !$g['estAdmin']): ?>
                      <?php afficherBoutonDecision($jeton, 'utilisateur', $g['id'], 'suspendre', 'Suspendre', 'btn-action--danger',
                          'Suspendre ce compte ? La personne ne pourra plus se connecter et ses tutoriels seront cachés.', $g['nom']); ?>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>

              <!-- Détail des signalements -->
              <tr class="signalement__details" id="details-<?= $i ?>" hidden>
                <td colspan="6">
                  <ul>
                    <?php foreach ($g['signalements'] as $s): ?>
                      <li><?= e($date($s['date'])) ?> · par <?= e($s['signalePar']) ?> : <?= e($s['motif']) ?></li>
                    <?php endforeach; ?>
                  </ul>
                </td>
              </tr>

              <?php if ($estCreation): ?>
                <!-- Modification du titre et de la description -->
                <tr class="signalement__modifier" id="modifier-<?= $i ?>" <?= $modifOuverte ? '' : 'hidden' ?>>
                  <td colspan="6">
                    <form method="post" action="signalements.php" class="formulaire-admin">
                      <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                      <input type="hidden" name="typeCible" value="creation">
                      <input type="hidden" name="id" value="<?= $g['id'] ?>">
                      <?php if ($modifOuverte): ?>
                        <p class="alerte alerte--erreur" role="alert"><?= e($erreurModification[1]) ?></p>
                      <?php endif; ?>
                      <div class="champ">
                        <label for="titre-<?= $i ?>">Titre</label>
                        <input type="text" id="titre-<?= $i ?>" name="titre" required maxlength="150" value="<?= e($g['titre']) ?>">
                      </div>
                      <div class="champ">
                        <label for="description-<?= $i ?>">Description</label>
                        <textarea id="description-<?= $i ?>" name="description" rows="3"><?= e($g['description'] ?? '') ?></textarea>
                      </div>
                      <div class="reglage__actions">
                        <button type="submit" name="action" value="modifier" class="btn btn--principal">Enregistrer et rendre visible</button>
                        <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
                      </div>
                    </form>
                  </td>
                </tr>
              <?php endif; ?>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="bloc-admin__vide">Aucun signalement à traiter. 🎉</p>
    <?php endif; ?>

    <p class="admin__aide">
      Un clic sur la ligne ouvre le contenu en contexte · chaque décision est gardée dans l'historique.
    </p>
    <a href="signalements.php?vue=historique" class="lien-aide">Voir l'historique des décisions</a>
<?php endif; ?>

  </main>
</div>


        <script src="<?= e(urlVersionnee('js/admin-signalements.js', '../')) ?>"></script>
    </body>
</html>
