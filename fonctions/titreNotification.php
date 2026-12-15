<?php
/**
 * Titre affiché pour un type de notification (colonne `type` de la table `notification`).
 */
function titreNotification(string $type): string
{
    $titres = [
        'favori'     => 'Félicitations !',
        'aime'       => 'Nouveau(x) like(s) !',
        'vues'       => 'Bravo !',
        'moderation' => 'Information de la modération',
    ];
    return $titres[$type] ?? 'Notification';
}
