<?php
/**
 * Dernières notifications de l'utilisateur, les plus récentes en premier.
 */
function chargerNotifications(PDO $pdo, int $idUtilisateur, int $limite = 20): array
{
    $req = $pdo->prepare(
        'SELECT idNotification, type, message, estLue, dateNotification, idCreation
         FROM notification
         WHERE idUtilisateur = ?
         ORDER BY dateNotification DESC, idNotification DESC
         LIMIT ?'
    );
    $req->bindValue(1, $idUtilisateur, PDO::PARAM_INT);
    $req->bindValue(2, $limite, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll();
}
