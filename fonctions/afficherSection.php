<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/afficherCarte.php';

/**
 * Affiche une section (titre + grille de cartes, ou un message si elle est vide).
 */
function afficherSection(string $titre, array $creations, string $messageVide): void
{
    ?>
    <section class="section">
      <h2 class="section__titre"><?= e($titre) ?></h2>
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