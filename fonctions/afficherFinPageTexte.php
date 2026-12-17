<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/urlVersionnee.php';
require_once __DIR__ . '/afficherPiedDePage.php';

/**
 * Fin d'une page de texte : ferme la colonne de texte ouverte par afficherDebutPageTexte(),
 * affiche le grand build à droite (image à fond transparent, décorative), puis le pied de page.
 * $imageBuild : chemin de l'image depuis la racine du site.
 */
function afficherFinPageTexte(string $imageBuild = 'images/tour-cubarium.webp'): void
{
    ?>
  </article>

  <aside class="texte__build" aria-hidden="true">
    <img src="<?= e(urlVersionnee($imageBuild)) ?>" alt="">
  </aside>
</main>

        <?php afficherPiedDePage(); ?>

    </body>
</html>
    <?php
}
