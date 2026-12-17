<?php
/**
 * Charge le profil d'un utilisateur avec son nombre de tutoriels et de favoris.
 * Renvoie null si l'utilisateur n'existe pas.
 */
function chargerUtilisateur(PDO $pdo, int $idUtilisateur): ?array
{
    $req = $pdo->prepare('
        SELECT u.idUtilisateur, u.pseudo, u.email, u.photoProfil, u.dateInscription,
               (SELECT COUNT(*) FROM creation c WHERE c.idUtilisateur = u.idUtilisateur) AS nbTutoriels,
               (SELECT COUNT(*) FROM favori f   WHERE f.idUtilisateur = u.idUtilisateur) AS nbFavoris
        FROM utilisateur u
        WHERE u.idUtilisateur = ?
    ');
    $req->execute([$idUtilisateur]);

    return $req->fetch() ?: null;
}
