<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche une liste déroulante de filtre, précédée de son nom.
 * La première option, « Tout », ne filtre rien (valeur vide).
 * $valeurs : clé = valeur envoyée, valeur = texte affiché.
 */
function afficherSelect(string $nom, string $libelle, array $valeurs, string $choisi): void
{
    $classe = $choisi !== '' ? 'filtre filtre--actif' : 'filtre';
    ?>
    <label class="filtres__champ">
      <span class="filtres__nom"><?= e($libelle) ?></span>
      <select name="<?= e($nom) ?>" class="<?= $classe ?>" onchange="this.form.submit()">
        <option value="" <?= $choisi === '' ? 'selected' : '' ?>>Tout</option>
        <?php foreach ($valeurs as $valeur => $texte): ?>
          <option value="<?= e((string) $valeur) ?>" <?= (string) $valeur === $choisi ? 'selected' : '' ?>>
            <?= e($texte) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <?php
}
