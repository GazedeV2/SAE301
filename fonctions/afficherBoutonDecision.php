<?php
require_once __DIR__ . '/e.php';

/**
 * Petit formulaire POST d'un seul bouton pour une décision de modération.
 * $confirmation : question posée par JavaScript avant l'envoi (ou null).
 */
function afficherBoutonDecision(
    string $jetonCsrf,
    string $typeCible,
    int $id,
    string $action,
    string $texte,
    string $classe,
    ?string $confirmation = null,
    string $libelleCible = ''
): void {
    ?>
    <form method="post" action="signalements.php" class="decision admin-decision"
          <?= $confirmation ? 'data-confirmer="' . e($confirmation) . '" data-confirmation="' . e($confirmation) . '"' : '' ?>>
      <input type="hidden" name="csrf" value="<?= e($jetonCsrf) ?>">
      <input type="hidden" name="typeCible" value="<?= e($typeCible) ?>">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="hidden" name="idCible" value="<?= $id ?>">
      <button type="submit" name="action" value="<?= e($action) ?>" class="btn-action <?= e($classe) ?>"
              aria-label="<?= e($texte . ($libelleCible ? ' : ' . $libelleCible : '')) ?>"><?= e($texte) ?></button>
    </form>
    <?php
}
