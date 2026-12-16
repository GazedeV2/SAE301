<?php
require_once __DIR__ . '/afficherLienEspaceAdmin.php';
require_once __DIR__ . '/afficherNotifications.php';
require_once __DIR__ . '/urlVersionnee.php';
require_once __DIR__ . '/e.php';

/**
 * En-tête commun à toutes les pages : logo, badge admin, accès au compte et notifications.
 * $racine : chemin vers la racine du site ('' depuis la racine, '../' depuis admin/).
 * Ajoute aussi le script des notifications (qui ne gêne pas le script propre à la page).
 */
function afficherEnTete(PDO $pdo, ?int $idUtilisateur, string $racine = ''): void
{
    ?>
    <a href="#contenu" class="site-lien-evitement">Aller au contenu</a>
    <header class="site-entete">
      <a href="<?= $racine ?>index.php" class="site-entete__logo">
        <img src="<?= e(urlVersionnee('images/cube-accueil.webp', $racine)) ?>" alt="" class="site-entete__cube" width="32" height="32">
        <span class="site-entete__nom">Cubarium</span>
      </a>

      <nav class="site-entete__actions" aria-label="Compte">
        <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, $racine); ?>
        <?php if ($idUtilisateur !== null): ?>
          <a href="<?= $racine ?>compte.php" class="site-bouton site-bouton--contour">Mon compte</a>
          <?php afficherNotifications($pdo, $idUtilisateur, $racine); ?>
        <?php else: ?>
          <a href="<?= $racine ?>connexion.php" class="site-bouton site-bouton--contour">Se connecter / S'inscrire</a>
          <?php afficherNotifications($pdo, null, $racine); ?>
        <?php endif; ?>
      </nav>
    </header>
    <script src="<?= e(urlVersionnee('js/notifications.js', $racine)) ?>" defer></script>
    <?php
}
