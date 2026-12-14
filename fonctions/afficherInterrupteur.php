<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche une ligne de réglage avec un interrupteur (case à cocher role="switch").
 * $texteActif / $texteInactif : état écrit à côté (« Activé », « Désactivée »…).
 */
function afficherInterrupteur(
    string $nom,
    string $libelle,
    bool $actif,
    string $texteActif = 'Activé',
    string $texteInactif = 'Désactivé'
): void {
    ?>
    <div class="reglage">
      <label class="reglage__libelle" for="<?= e($nom) ?>"><?= e($libelle) ?></label>
      <span class="reglage__etat" aria-hidden="true"
            data-texte-actif="<?= e($texteActif) ?>"
            data-texte-inactif="<?= e($texteInactif) ?>"><?= e($actif ? $texteActif : $texteInactif) ?></span>
      <input type="checkbox" role="switch" class="interrupteur"
             id="<?= e($nom) ?>" name="<?= e($nom) ?>" value="1" <?= $actif ? 'checked' : '' ?>>
    </div>
    <?php
}
