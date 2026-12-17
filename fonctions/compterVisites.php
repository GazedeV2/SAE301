<?php
/**
 * Nombre de visites de tutoriels entre deux dates (« Y-m-d H:i:s », fin exclue).
 */
function compterVisites(PDO $pdo, string $debut, string $fin): int
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM visite WHERE dateVisite >= ? AND dateVisite < ?');
    $req->execute([$debut, $fin]);
    return (int) $req->fetchColumn();
}
