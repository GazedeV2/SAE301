<?php
/**
 * Charge un tutoriel avec son auteur, ses compteurs et l'état
 * « j'aime » / « favori » de l'utilisateur connecté.
 *
 * Un tutoriel est visible s'il est publié (et son auteur non suspendu),
 * ou si c'est l'auteur lui-même qui le consulte (brouillon compris).
 * Renvoie null si le tutoriel n'existe pas ou n'est pas visible.
 */
function chargerTutoriel(PDO $pdo, int $idCreation, ?int $idUtilisateur): ?array
{
    $idVisiteur = $idUtilisateur ?? 0; // 0 ne correspond à aucun utilisateur

    $req = $pdo->prepare('
        SELECT c.*, u.pseudo,
               (SELECT COUNT(*) FROM aime a   WHERE a.idCreation = c.idCreation) AS nbAimes,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites,
               EXISTS(SELECT 1 FROM aime a
                       WHERE a.idCreation = c.idCreation AND a.idUtilisateur = ?)  AS estAime,
               EXISTS(SELECT 1 FROM favori f
                       WHERE f.idCreation = c.idCreation AND f.idUtilisateur = ?) AS estFavori
        FROM creation c
        JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
        WHERE c.idCreation = ?
          AND ((c.statut = ? AND u.estSuspendu = 0) OR c.idUtilisateur = ?)
    ');
    $req->execute([$idVisiteur, $idVisiteur, $idCreation, STATUT_PUBLIE, $idVisiteur]);

    return $req->fetch() ?: null;
}
