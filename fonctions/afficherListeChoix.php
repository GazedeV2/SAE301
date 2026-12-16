<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche une liste déroulante de formulaire avec une option « Choisir ».
 * $valeurs : liste simple (['Facile', 'Moyen']) ou associative ([60 => '1 h']).
 */
function afficherListeChoix(string $nom, array $valeurs, string $choisi, bool $requis = true): void
{
    $associative = array_keys($valeurs) !== range(0, count($valeurs) - 1);
    ?>
    <select id="<?= e($nom) ?>" name="<?= e($nom) ?>" <?= $requis ? 'required' : '' ?>>
      <option value="">Choisir</option>
      <?php foreach ($valeurs as $cle => $texte):
          $valeur = $associative ? (string) $cle : $texte; ?>
        <option value="<?= e($valeur) ?>" <?= $valeur === $choisi ? 'selected' : '' ?>><?= e($texte) ?></option>
      <?php endforeach; ?>
    </select>
    <?php
}
