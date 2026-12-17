<?php
/**
 * Nombre de signalements qui n'ont pas encore été traités.
 */
function compterSignalementsEnAttente(PDO $pdo): int
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM signalement WHERE etat = ?');
    $req->execute([ETAT_SIGNALEMENT_ATTENTE]);
    return (int) $req->fetchColumn();
}
