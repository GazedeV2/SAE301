<?php
require_once __DIR__ . '/estAdmin.php';

/**
 * Badge « Espace admin » de l'en-tête, affiché seulement pour les administrateurs.
 * $racine : chemin vers la racine du site ('' depuis la racine, '../' depuis admin/).
 */
function afficherLienEspaceAdmin(PDO $pdo, ?int $idUtilisateur, string $racine = ''): void
{
    if (!estAdmin($pdo, $idUtilisateur)) {
        return;
    }
    ?>
    <a href="<?= $racine ?>admin/index.php" class="site-badge-admin">Espace admin</a>
    <?php
}
