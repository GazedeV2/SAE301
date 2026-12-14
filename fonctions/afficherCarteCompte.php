<?php
require_once __DIR__ . '/e.php';

/**
 * Affiche la carte d'une création sur la page compte,
 * avec les boutons Modifier et Supprimer.
 */
function afficherCarteCompte(array $c, string $jetonCsrf, string $ongletActuel): void
{
    $estPublie = $c['statut'] === STATUT_PUBLIE;
    $id = (int) $c['idCreation'];
    ?>
    <article class="carte carte--compte">
      <div class="carte__apercu">
        <?php if ($c['apercuUrl']): ?>
          <img src="<?= e($c['apercuUrl']) ?>" alt="" loading="lazy">
        <?php else: ?>
          Capture / aperçu 3D
        <?php endif; ?>
      </div>

      <div class="carte__actions">
        <a href="modifier.php?id=<?= $id ?>" class="carte__modifier"
           aria-label="Modifier « <?= e($c['titre']) ?> »"></a>
        <form method="post" action="compte.php?onglet=<?= e($ongletActuel) ?>" data-supprimer>
          <input type="hidden" name="csrf" value="<?= e($jetonCsrf) ?>">
          <input type="hidden" name="idCreation" value="<?= $id ?>">
          <button type="submit" name="action" value="supprimer" class="carte__supprimer"
                  data-titre="<?= e($c['titre']) ?>"
                  aria-label="Supprimer « <?= e($c['titre']) ?> »"></button>
        </form>
      </div>

      <div class="carte__corps">
        <span class="badge <?= $estPublie ? 'badge--publie' : 'badge--brouillon' ?>">
          <?= $estPublie ? 'Publié' : 'Brouillon' ?>
        </span>
        <h3 class="carte__titre">
          <a href="tuto.php?id=<?= $id ?>"><?= e($c['titre']) ?></a>
        </h3>
        <p class="carte__meta">
          <?php if ($estPublie): ?>
            <span aria-label="<?= (int) $c['nbAimes'] ?> j'aime">♥ <?= (int) $c['nbAimes'] ?></span>
            · <?= (int) $c['nbVisites'] ?> vues
          <?php else: ?>
            En cours
          <?php endif; ?>
        </p>
      </div>
    </article>
    <?php
}
