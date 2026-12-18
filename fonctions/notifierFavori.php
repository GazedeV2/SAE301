<?php
require_once __DIR__ . '/ajouterNotification.php';
require_once __DIR__ . '/destinataireNotification.php';

/**
 * Prévient l'auteur qu'un membre a ajouté sa création à ses favoris.
 */
function notifierFavori(PDO $pdo, int $idCreation, int $idActeur): void
{
    $creation = destinataireNotification($pdo, $idCreation, $idActeur);
    if (!$creation) {
        return;
    }

    ajouterNotification($pdo, 'favori',
        'Quelqu\'un a ajouté « ' . $creation['titre'] . ' » à ses favoris.',
        (int) $creation['idUtilisateur'], $idCreation);
}
