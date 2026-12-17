<?php
/**
 * Nombre de tutoriels publiés créés entre deux dates (fin exclue).
 */
function compterContributions(PDO $pdo, string $debut, string $fin): int
{
    $req = $pdo->prepare('
        SELECT COUNT(*) FROM creation
        WHERE statut = ? AND dateCreation >= ? AND dateCreation < ?
    ');
    $req->execute([STATUT_PUBLIE, $debut, $fin]);
    return (int) $req->fetchColumn();
}
