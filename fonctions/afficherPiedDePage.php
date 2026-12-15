<?php
/**
 * Pied de page commun à toutes les pages.
 * $racine : chemin vers la racine du site ('' depuis la racine, '../' depuis admin/).
 */
function afficherPiedDePage(string $racine = ''): void
{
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
