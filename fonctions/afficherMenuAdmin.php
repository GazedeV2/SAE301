<?php
require_once __DIR__ . '/e.php';

/**
 * Menu latéral de l'espace admin.
 * $pageActive : nom du fichier de la page en cours (ex. 'index.php').
 */
function afficherMenuAdmin(string $pageActive, int $nbSignalements): void
{
    $liens = [
        'index.php'        => ['Tableau de bord', 'tableau'],
        'signalements.php' => ['Signalements', 'signalements'],
        'presets.php'      => ['Presets officiels', 'presets'],
        'utilisateurs.php' => ['Utilisateurs', 'utilisateurs'],
        'categories.php'   => ['Catégories et blocs', 'categories'],
    ];
    ?>
    <nav class="menu-admin" aria-label="Espace admin">
      <ul class="menu-admin__liste">
        <?php foreach ($liens as $fichier => [$texte, $icone]):
            $actif = $fichier === $pageActive; ?>
          <li>
            <a href="<?= e($fichier) ?>"
               class="menu-admin__lien menu-admin__lien--<?= $icone ?><?= $actif ? ' menu-admin__lien--actif' : '' ?>"
               <?= $actif ? 'aria-current="page"' : '' ?>>
              <?= e($texte) ?>
              <?php if ($fichier === 'signalements.php' && $nbSignalements > 0): ?>
                <span class="menu-admin__pastille"><?= $nbSignalements ?><span class="sr-only"> à traiter</span></span>
              <?php endif; ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <a href="../tutos.php" class="menu-admin__retour">Retour au site</a>
    </nav>
    <?php
}
