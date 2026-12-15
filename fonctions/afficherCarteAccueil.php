<?php
require_once __DIR__ . '/e.php';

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
    <article class="carte-accueil<?= $principale ? ' carte-accueil--principale' : '' ?>">
      <img src="<?= e($image) ?>" alt="" class="carte-accueil__image" width="96" height="96">
      <h2 class="carte-accueil__titre"><?= e($titre) ?></h2>
      <p class="carte-accueil__texte"><?= e($texte) ?></p>
      <a href="<?= e($lien) ?>" class="carte-accueil__bouton<?= $principale ? ' carte-accueil__bouton--principal' : '' ?>">
        Explorer<span class="sr-only"> : <?= e($titre) ?></span>
      </a>
    </article>
    <?php
}
