<?php
require_once __DIR__ . '/../config/constantes.php';
require_once __DIR__ . '/ajouterNotification.php';
require_once __DIR__ . '/destinataireNotification.php';

/**
 * À appeler après l'enregistrement d'une NOUVELLE visite : si la création
 * vient d'atteindre un palier (PALIERS_VUES), l'auteur est prévenu.
 * Les visites de l'auteur comptent aussi : le palier est atteint quel que soit le visiteur.
 */
function notifierPalierVues(PDO $pdo, int $idCreation): void
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM visite WHERE idCreation = ?');
    $req->execute([$idCreation]);
    $vues = (int) $req->fetchColumn();

    if (!in_array($vues, PALIERS_VUES, true)) {
        return;
    }
    $creation = destinataireNotification($pdo, $idCreation, null);
    if (!$creation) {
        return;
    }

    ajouterNotification($pdo, 'vues',
        '« ' . $creation['titre'] . ' » a atteint ' . number_format($vues, 0, ',', ' ') . ' vues.',
        (int) $creation['idUtilisateur'], $idCreation);
}
