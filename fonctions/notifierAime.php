<?php
require_once __DIR__ . '/ajouterNotification.php';
require_once __DIR__ . '/destinataireNotification.php';

/**
 * Prévient l'auteur qu'un membre a aimé sa création.
 * Tant qu'il n'a pas lu la notification, on la met à jour (nouveau total)
 * au lieu d'en ajouter une par « j'aime ».
 */
function notifierAime(PDO $pdo, int $idCreation, int $idActeur): void
{
    $creation = destinataireNotification($pdo, $idCreation, $idActeur);
    if (!$creation) {
        return;
    }

    $req = $pdo->prepare('SELECT COUNT(*) FROM aime WHERE idCreation = ?');
    $req->execute([$idCreation]);
    $total = (int) $req->fetchColumn();
    $message = '« ' . $creation['titre'] . ' » a maintenant ' . $total . ' j\'aime.';

    $req = $pdo->prepare("
        UPDATE notification SET message = ?, dateNotification = NOW()
        WHERE idUtilisateur = ? AND idCreation = ? AND type = 'aime' AND estLue = 0
    ");
    $req->execute([$message, $creation['idUtilisateur'], $idCreation]);

    if ($req->rowCount() === 0) {
        ajouterNotification($pdo, 'aime', $message, (int) $creation['idUtilisateur'], $idCreation);
    }
}
