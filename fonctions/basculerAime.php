<?php
/**
 * Ajoute le « j'aime » de l'utilisateur, ou le retire s'il existait déjà.
 */
function basculerAime(PDO $pdo, int $idUtilisateur, int $idCreation): void
{
    $req = $pdo->prepare('DELETE FROM aime WHERE idUtilisateur = ? AND idCreation = ?');
    $req->execute([$idUtilisateur, $idCreation]);

    if ($req->rowCount() === 0) {
        // IGNORE : si un double clic a déjà ajouté la ligne, pas d'erreur de clé en double
        $pdo->prepare('INSERT IGNORE INTO aime (idUtilisateur, idCreation) VALUES (?, ?)')
            ->execute([$idUtilisateur, $idCreation]);
    }
}
