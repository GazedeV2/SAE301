<?php
/**
 * Tutoriels publiés les plus visités (titre, estPreset, nbVisites).
 */
function creationsPlusVisitees(PDO $pdo, int $limite = 4): array
{
    $req = $pdo->prepare('
        SELECT c.idCreation, c.titre, c.estPreset, COUNT(v.idVisite) AS nbVisites
        FROM creation c
        JOIN visite v ON v.idCreation = c.idCreation
        WHERE c.statut = ?
        GROUP BY c.idCreation, c.titre, c.estPreset
        ORDER BY nbVisites DESC
        LIMIT ' . (int) $limite);
    $req->execute([STATUT_PUBLIE]);
    return $req->fetchAll();
}
