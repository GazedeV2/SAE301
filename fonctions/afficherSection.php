<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/afficherCarte.php';

/**
 * Affiche une section (titre + grille de cartes, ou un message si elle est vide).
 * $id : ancre de la section (facultatif).
 * $apresTitre : fonction qui affiche un contenu entre le titre et les cartes (facultatif).
 */
function afficherSection(string $titre, array $creations, string $messageVide, string $id = '', ?callable $apresTitre = null): void
{
    ?>
    <section class="section"<?= $id !== '' ? ' id="' . e($id) . '"' : '' ?>>
      <h2 class="section__titre"><?= e($titre) ?></h2>
      <?php if ($apresTitre) { $apresTitre(); } ?>
      <?php if ($creations): ?>
        <div class="grille">
          <?php foreach ($creations as $c) { afficherCarte($c); } ?>
        </div>
      <?php else: ?>
        <p class="section__vide"><?= e($messageVide) ?></p>
      <?php endif; ?>
    </section>
    <?php
}
