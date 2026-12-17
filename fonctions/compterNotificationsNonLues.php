<?php
/**
 * Nombre de notifications pas encore lues par l'utilisateur (pastille rouge de la cloche).
 */
function compterNotificationsNonLues(PDO $pdo, int $idUtilisateur): int
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM notification WHERE idUtilisateur = ? AND estLue = 0');
    $req->execute([$idUtilisateur]);
    return (int) $req->fetchColumn();
}
