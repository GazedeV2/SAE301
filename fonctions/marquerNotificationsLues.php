<?php
/**
 * Marque toutes les notifications de l'utilisateur comme lues.
 */
function marquerNotificationsLues(PDO $pdo, int $idUtilisateur): void
{
    $req = $pdo->prepare('UPDATE notification SET estLue = 1 WHERE idUtilisateur = ? AND estLue = 0');
    $req->execute([$idUtilisateur]);
}
