<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/formaterDuree.php';

/**
 * Affiche la carte d'un tutoriel.
 */
function afficherCarte(array $c): void
{
    $meta = array_filter([
        $c['dimension'],
        $c['difficulte'],
        formaterDuree($c['tempsEstime'] !== null ? (int) $c['tempsEstime'] : null),
    ]);
    ?>
    <article class="carte">
      <a class="carte__lien" href="tuto3D.php?id=<?= (int) $c['idCreation'] ?>">
        <div class="carte__apercu">
          <?php if ($c['apercuUrl']): ?>
            <img src="<?= e($c['apercuUrl']) ?>" alt="<?= e($c['apercuAlt'] ?: $c['titre']) ?>" loading="lazy">
          <?php else: ?>
            Capture / aperçu 3D
          <?php endif; ?>
        </div>
        <div class="carte__corps">
          <?php if ($c['estPreset']): ?>
            <span class="badge">preset</span>
          <?php endif; ?>
          <h3 class="carte__titre"><?= e($c['titre']) ?></h3>
          <p class="carte__meta"><?= e(implode(' · ', $meta)) ?></p>
          <p class="carte__auteur">
            <?php if (!empty($c['photoProfil'])): ?>
              <img src="<?= e($c['photoProfil']) ?>" alt="" class="carte__avatar" width="24" height="24" loading="lazy">
            <?php else: ?>
              <!-- Pas de photo : initiale du pseudo -->
              <span class="carte__avatar carte__avatar--initiale" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($c['pseudo'], 0, 1))) ?></span>
            <?php endif; ?>
            <span><span class="sr-only">Créé </span>par <strong class="carte__pseudo"><?= e($c['pseudo']) ?></strong></span>
          </p>
        </div>
      </a>
    </article>
    <?php
}