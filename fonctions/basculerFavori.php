<?php
/**
 * Ajoute le tutoriel aux favoris de l'utilisateur, ou l'en retire.
 */
function basculerFavori(PDO $pdo, int $idUtilisateur, int $idCreation): void
{
    $req = $pdo->prepare('DELETE FROM favori WHERE idUtilisateur = ? AND idCreation = ?');
    $req->execute([$idUtilisateur, $idCreation]);

    if ($req->rowCount() === 0) {
        $pdo->prepare('INSERT INTO favori (idUtilisateur, idCreation) VALUES (?, ?)')
            ->execute([$idUtilisateur, $idCreation]);
    }
}
