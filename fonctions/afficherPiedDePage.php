<?php
/**
 * Pied de page commun à toutes les pages.
 * $racine  : chemin vers la racine du site ('' depuis la racine, '../' depuis admin/).
 * $compact : version sur une seule ligne, pour les pages plein écran comme la vue 3D.
 */
function afficherPiedDePage(string $racine = '', bool $compact = false): void
{
    if ($compact) {
        ?>
        <footer class="site-pied site-pied--compact">
          <ul class="site-pied__ligne">
            <li><a href="<?= $racine ?>mentions-legales.php">Mentions légales</a></li>
            <li><a href="<?= $racine ?>cgu.php"><abbr title="Conditions générales d'utilisation">CGU</abbr></a></li>
            <li><a href="<?= $racine ?>confidentialite.php">Confidentialité</a></li>
            <li>Projet étudiant</li>
            <li lang="en">Not an official Minecraft product. Not approved by or associated with Mojang or Microsoft.</li>
          </ul>
        </footer>
        <?php
        return;
    }
    ?>
    <footer class="site-pied">
      <div class="site-pied__colonnes">
        <section class="site-pied__colonne" aria-labelledby="piedCommunaute">
          <h2 class="site-pied__titre" id="piedCommunaute">Règles de la communauté</h2>
          <ul class="site-pied__liens">
            <li><a href="<?= $racine ?>reglement.php">Règlement</a></li>
          </ul>
        </section>

        <section class="site-pied__colonne" aria-labelledby="piedLegal">
          <h2 class="site-pied__titre" id="piedLegal">Informations légales</h2>
          <ul class="site-pied__liens">
            <li><a href="<?= $racine ?>mentions-legales.php">Mentions légales</a></li>
            <li><a href="<?= $racine ?>cgu.php">Conditions générales d'utilisation</a></li>
            <li><a href="<?= $racine ?>confidentialite.php">Politique de confidentialité</a></li>
          </ul>
        </section>

        <section class="site-pied__colonne" aria-labelledby="piedPropos">
          <h2 class="site-pied__titre" id="piedPropos">À propos</h2>
          <ul class="site-pied__liens">
            <li><a href="<?= $racine ?>a-propos.php">Le Puy-en-Velay</a></li>
            <li><a href="<?= $racine ?>contact.php">Contact</a></li>
          </ul>
        </section>
      </div>

      <div class="site-pied__bas">
        <p>Cubarium · projet étudiant non commercial</p>
        <p lang="en">Not an official Minecraft product. Not approved by or associated with Mojang or Microsoft.</p>
      </div>
    </footer>
    <?php
}
