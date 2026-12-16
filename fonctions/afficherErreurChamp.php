<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche la zone d'erreur sous un champ (vide s'il n'y a pas d'erreur).
 * Elle est toujours présente pour que js/connexion.js puisse y écrire.
 */
function afficherErreurChamp(array $erreurs, string $champ, string $id): void
{
    ?>
    <p class="champ__erreur" id="<?= e($id) ?>" aria-live="polite"><?= isset($erreurs[$champ]) ? '✕ ' . e($erreurs[$champ]) : '' ?></p>
    <?php
}
