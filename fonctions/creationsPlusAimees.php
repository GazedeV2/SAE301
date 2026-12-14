<?php
/**
 * Tutoriels publiés les plus aimés, avec leur nombre de favoris.
 */
function creationsPlusAimees(PDO $pdo, int $limite = 3): array
{
    $req = $pdo->prepare('
        SELECT c.idCreation, c.titre,
               (SELECT COUNT(*) FROM aime a   WHERE a.idCreation = c.idCreation) AS nbAimes,
               (SELECT COUNT(*) FROM favori f WHERE f.idCreation = c.idCreation) AS nbFavoris
        FROM creation c
        WHERE c.statut = ?
        ORDER BY nbAimes DESC, nbFavoris DESC
        LIMIT ' . (int) $limite);
    $req->execute([STATUT_PUBLIE]);

    // On n'affiche pas les tutoriels qui n'ont encore aucun « j'aime »
    return array_values(array_filter($req->fetchAll(), fn($c) => $c['nbAimes'] > 0));
}
