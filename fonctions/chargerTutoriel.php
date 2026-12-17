<?php
/**
 * Charge un tutoriel avec son auteur, ses compteurs et l'état
 * « j'aime » / « favori » de l'utilisateur connecté.
 *
 * Un tutoriel est visible s'il est publié (et son auteur non suspendu),
 * si c'est l'auteur lui-même qui le consulte (brouillon ou masqué compris),
 * ou si c'est un administrateur ($estAdmin), pour modérer.
 * Renvoie null si le tutoriel n'existe pas ou n'est pas visible.
 */
function chargerTutoriel(PDO $pdo, int $idCreation, ?int $idUtilisateur, bool $estAdmin = false): ?array
{
    $idVisiteur = $idUtilisateur ?? 0; // 0 ne correspond à aucun utilisateur

    // Un admin voit tout ; sinon : publié (auteur non suspendu) ou sa propre création
    $visibilite = $estAdmin ? '' : 'AND ((c.statut = ? AND u.estSuspendu = 0) OR c.idUtilisateur = ?)';

    $req = $pdo->prepare('
        SELECT c.*, u.pseudo, u.photoProfil,
               (SELECT COUNT(*) FROM aime a   WHERE a.idCreation = c.idCreation) AS nbAimes,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites,
               EXISTS(SELECT 1 FROM aime a
                       WHERE a.idCreation = c.idCreation AND a.idUtilisateur = ?)  AS estAime,
               EXISTS(SELECT 1 FROM favori f
                       WHERE f.idCreation = c.idCreation AND f.idUtilisateur = ?) AS estFavori
        FROM creation c
        JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
        WHERE c.idCreation = ? ' . $visibilite);
    $parametres = [$idVisiteur, $idVisiteur, $idCreation];
    if (!$estAdmin) {
        array_push($parametres, STATUT_PUBLIE, $idVisiteur);
    }
    $req->execute($parametres);

    return $req->fetch() ?: null;
}
