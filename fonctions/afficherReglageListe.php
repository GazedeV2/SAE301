<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche une ligne de réglage avec une liste déroulante et un bouton « Modifier »
 * qui l'ouvre. $options : [valeur enregistrée => texte affiché].
 */
function afficherReglageListe(string $nom, string $libelle, array $options, string $choisi): void
{
    ?>
    <div class="reglage">
      <label class="reglage__libelle" for="<?= e($nom) ?>"><?= e($libelle) ?></label>
      <select class="reglage__liste" id="<?= e($nom) ?>" name="<?= e($nom) ?>">
        <?php foreach ($options as $valeur => $texte): ?>
          <option value="<?= e((string) $valeur) ?>" <?= (string) $valeur === $choisi ? 'selected' : '' ?>><?= e($texte) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="button" class="reglage__modifier" data-ouvrir-liste="<?= e($nom) ?>"
              aria-label="Modifier : <?= e($libelle) ?>">Modifier</button>
    </div>
    <?php
}
