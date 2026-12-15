<?php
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

    // On ne supprime que des fichiers rangés dans nos dossiers d'envoi
    foreach ($fichiers as $chemin) {
        $dansNosDossiers = str_starts_with($chemin, DOSSIER_NBT . '/')
                        || str_starts_with($chemin, DOSSIER_CAPTURES . '/');
        if ($dansNosDossiers && !str_contains($chemin, '..')) {
            @unlink(__DIR__ . '/../' . $chemin);
        }
    }
    return true;
}
