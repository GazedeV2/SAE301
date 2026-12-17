<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/urlVersionnee.php';

/**
 * Carte de la page d'accueil (Mon compte, Explorer les tutoriels, Paramètres).
 * $principale : carte mise en avant (bouton plein).
 */
function afficherCarteAccueil(
    string $titre,
    string $texte,
    string $lien,
    string $image,
    bool $principale = false
): void {
    ?>
    <article class="accueil-carte<?= $principale ? ' accueil-carte--principale' : '' ?>">
      <img src="<?= e(urlVersionnee($image)) ?>" alt="" class="accueil-carte__image" width="96" height="96">
      <h2 class="accueil-carte__titre"><?= e($titre) ?></h2>
      <p class="accueil-carte__texte"><?= e($texte) ?></p>
      <a href="<?= e($lien) ?>" class="accueil-carte__bouton<?= $principale ? ' accueil-carte__bouton--principal' : '' ?>">
        Explorer<span class="sr-only"> : <?= e($titre) ?></span>
      </a>
    </article>
    <?php
}
