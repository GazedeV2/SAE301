<?php
/**
 * Créations d'un utilisateur pour un ou plusieurs statuts, les plus récentes d'abord,
 * avec leur aperçu et leurs compteurs.
 */
function chargerCreationsAuteur(PDO $pdo, int $idUtilisateur, array $statuts): array
{
    $marques = implode(', ', array_fill(0, count($statuts), '?'));
    $req = $pdo->prepare('
        SELECT c.idCreation, c.titre, c.statut, c.dateCreation,
               (SELECT cap.url FROM capture cap
                 WHERE cap.idCreation = c.idCreation
                 ORDER BY cap.idCapture LIMIT 1)                                 AS apercuUrl,
               (SELECT COUNT(*) FROM aime a   WHERE a.idCreation = c.idCreation) AS nbAimes,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites
        FROM creation c
        WHERE c.idUtilisateur = ? AND c.statut IN (' . $marques . ')
        ORDER BY c.dateCreation DESC, c.idCreation DESC
    ');
    $req->execute([$idUtilisateur, ...$statuts]);
    return $req->fetchAll();
}
