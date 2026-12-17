<?php
/**
 * Nombre de membres inscrits (tous, ou seulement depuis une date donnée).
 */
function compterMembres(PDO $pdo, ?string $depuis = null): int
{
    if ($depuis === null) {
        return (int) $pdo->query('SELECT COUNT(*) FROM utilisateur')->fetchColumn();
    }
    $req = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE dateInscription >= ?');
    $req->execute([$depuis]);
    return (int) $req->fetchColumn();
}
