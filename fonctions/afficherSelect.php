<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche une liste déroulante de filtre.
 * $valeurs : clé = valeur envoyée, valeur = texte affiché.
 */
function afficherSelect(string $nom, string $libelle, array $valeurs, string $choisi): void
{
    $classe = $choisi !== '' ? 'filtre filtre--actif' : 'filtre';
    ?>
    <select name="<?= e($nom) ?>" class="<?= $classe ?>" aria-label="<?= e($libelle) ?>" onchange="this.form.submit()">
      <option value=""><?= e($libelle) ?> ▾</option>
      <?php foreach ($valeurs as $valeur => $texte): ?>
        <option value="<?= e((string) $valeur) ?>" <?= (string) $valeur === $choisi ? 'selected' : '' ?>>
          <?= e($texte) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php
}