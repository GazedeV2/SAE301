<?php
require_once __DIR__ . '/supprimerFichiers.php';

/**
 * Supprime une création de son auteur, puis ses fichiers (.nbt et captures).
 * Les tables liées (contient, capture, aime, favori, visite…) sont vidées
 * automatiquement par les ON DELETE CASCADE de la base.
 *
 * Renvoie false si la création n'existe pas ou n'appartient pas à l'utilisateur.
 */
function supprimerCreation(PDO $pdo, int $idCreation, int $idUtilisateur): bool
{
    $req = $pdo->prepare('SELECT fichierNbt FROM creation WHERE idCreation = ? AND idUtilisateur = ?');
    $req->execute([$idCreation, $idUtilisateur]);
    $fichierNbt = $req->fetchColumn();

    if ($fichierNbt === false) {
        return false;
    }

    $req = $pdo->prepare('SELECT url FROM capture WHERE idCreation = ?');
    $req->execute([$idCreation]);
    $fichiers = array_merge([$fichierNbt], $req->fetchAll(PDO::FETCH_COLUMN));

    $req = $pdo->prepare('DELETE FROM creation WHERE idCreation = ? AND idUtilisateur = ?');
    $req->execute([$idCreation, $idUtilisateur]);

    supprimerFichiers($fichiers);
    return true;
}
