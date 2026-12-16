<?php
/**
 * Créations d'un utilisateur pour un statut donné, les plus récentes d'abord,
 * avec leur aperçu et leurs compteurs.
 */
function chargerCreationsAuteur(PDO $pdo, int $idUtilisateur, string $statut): array
{
    $req = $pdo->prepare('
        SELECT c.idCreation, c.titre, c.statut, c.dateCreation,
               (SELECT cap.url FROM capture cap
                 WHERE cap.idCreation = c.idCreation
                 ORDER BY cap.idCapture LIMIT 1)                                 AS apercuUrl,
               (SELECT COUNT(*) FROM aime a   WHERE a.idCreation = c.idCreation) AS nbAimes,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites
        FROM creation c
        WHERE c.idUtilisateur = ? AND c.statut = ?
        ORDER BY c.dateCreation DESC, c.idCreation DESC
    ');
    $req->execute([$idUtilisateur, $statut]);
    return $req->fetchAll();
}
