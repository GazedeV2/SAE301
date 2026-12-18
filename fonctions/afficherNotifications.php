<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/urlVersionnee.php';
require_once __DIR__ . '/jetonCsrf.php';
require_once __DIR__ . '/chargerPreferences.php';
require_once __DIR__ . '/chargerNotifications.php';
require_once __DIR__ . '/compterNotificationsNonLues.php';
require_once __DIR__ . '/titreNotification.php';

/**
 * Cloche des notifications de l'en-tête et sa fenêtre (ouverte par js/notifications.js).
 * La pastille rouge n'apparaît que s'il y a des notifications non lues
 * et que l'utilisateur n'a pas désactivé les notifications dans ses préférences.
 * Visiteur ($idUtilisateur null) : la fenêtre invite à se connecter.
 */
function afficherNotifications(PDO $pdo, ?int $idUtilisateur, string $racine = ''): void
{
    $connecte      = $idUtilisateur !== null;
    $notifications = $connecte ? chargerNotifications($pdo, $idUtilisateur) : [];
    $preferences   = chargerPreferences($pdo, $idUtilisateur);
    $nbNonLues     = $connecte && $preferences['notificationsActives'] ? compterNotificationsNonLues($pdo, $idUtilisateur) : 0;
    $texteNombre   = $nbNonLues > 99 ? '99+' : (string) $nbNonLues;
    ?>
    <div class="site-notifications">
      <button type="button" class="site-notifications__cloche" id="btnNotifications"
              aria-expanded="false" aria-controls="fenetreNotifications">
        <img src="<?= e(urlVersionnee('images/cloche.webp', $racine)) ?>" alt="" width="32" height="32">
        <span class="sr-only">Notifications</span>
        <span class="site-notifications__pastille" id="pastilleNotifications"<?= $nbNonLues === 0 ? ' hidden' : '' ?>>
          <?= $texteNombre ?><span class="sr-only"> non lue<?= $nbNonLues > 1 ? 's' : '' ?></span>
        </span>
      </button>

      <section class="site-notifications__fenetre" id="fenetreNotifications" hidden
               aria-labelledby="titreNotifications"
               data-url="<?= $racine ?>actions/marquerLues.php"
               data-jeton="<?= e(jetonCsrf()) ?>"
               data-non-lues="<?= $nbNonLues ?>">
        <div class="site-notifications__haut">
          <h2 class="site-notifications__titre" id="titreNotifications" tabindex="-1">Dernières notifications</h2>
          <button type="button" class="site-notifications__fermer" id="btnFermerNotifications">
            <span aria-hidden="true">×</span><span class="sr-only">Fermer les notifications</span>
          </button>
        </div>

        <?php if (!$connecte): ?>
          <p class="site-notifications__vide">
            <a href="<?= $racine ?>connexion.php">Connecte-toi</a> pour être prévenu quand ta communauté aime tes créations !
          </p>
        <?php elseif (!$notifications): ?>
          <p class="site-notifications__vide">Aucune notification pour le moment.</p>
        <?php else: ?>
          <ul class="site-notifications__liste" id="listeNotifications">
            <?php foreach ($notifications as $notification): ?>
              <li class="site-notification<?= $notification['estLue'] ? '' : ' site-notification--non-lue' ?>">
                <div class="site-notification__entete">
                  <h3 class="site-notification__titre"><?= e(titreNotification($notification['type'])) ?></h3>
                  <time class="site-notification__date" datetime="<?= e(date('Y-m-d', strtotime($notification['dateNotification']))) ?>">
                    <?= e(date('d/m/Y', strtotime($notification['dateNotification']))) ?>
                  </time>
                </div>
                <p class="site-notification__message">
                  <?php if ($notification['idCreation'] !== null): ?>
                    <a href="<?= $racine ?>tuto3D.php?id=<?= (int) $notification['idCreation'] ?>"><?= e($notification['message']) ?></a>
                  <?php else: ?>
                    <?= e($notification['message']) ?>
                  <?php endif; ?>
                </p>
              </li>
            <?php endforeach; ?>
          </ul>

          <button type="button" class="site-notifications__suite" id="btnSuiteNotifications" hidden>
            <span class="sr-only">Voir les notifications suivantes</span>
          </button>
        <?php endif; ?>
      </section>
    </div>
    <?php
}
