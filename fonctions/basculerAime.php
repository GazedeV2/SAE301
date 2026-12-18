<?php
/**
 * Ajoute le « j'aime » de l'utilisateur, ou le retire s'il existait déjà.
 * Renvoie true s'il vient d'être ajouté (pour prévenir l'auteur), false s'il a été retiré.
 */
function basculerAime(PDO $pdo, int $idUtilisateur, int $idCreation): bool
{
    $req = $pdo->prepare('DELETE FROM aime WHERE idUtilisateur = ? AND idCreation = ?');
    $req->execute([$idUtilisateur, $idCreation]);
    if ($req->rowCount() > 0) {
        return false;
    }

    // IGNORE : si un double clic a déjà ajouté la ligne, pas d'erreur de clé en double
    $req = $pdo->prepare('INSERT IGNORE INTO aime (idUtilisateur, idCreation) VALUES (?, ?)');
    $req->execute([$idUtilisateur, $idCreation]);
    return $req->rowCount() > 0;
}
