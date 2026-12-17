<?php
require_once __DIR__ . '/supprimerFichiers.php';

/**
 * Supprime définitivement un compte et tous ses fichiers.
 * Les ON DELETE CASCADE de la base effacent ses créations, captures, j'aime,
 * favoris, préférences, thèmes, notifications et signalements.
 */
function supprimerCompte(PDO $pdo, int $idUtilisateur): void
{
    // On relève les fichiers à effacer avant que les lignes disparaissent
    $req = $pdo->prepare('
        SELECT c.fichierNbt AS chemin FROM creation c WHERE c.idUtilisateur = ?
        UNION ALL
        SELECT cap.url FROM capture cap
        JOIN creation c ON c.idCreation = cap.idCreation
        WHERE c.idUtilisateur = ?
        UNION ALL
        SELECT photoProfil FROM utilisateur WHERE idUtilisateur = ? AND photoProfil IS NOT NULL
    ');
    $req->execute([$idUtilisateur, $idUtilisateur, $idUtilisateur]);
    $fichiers = $req->fetchAll(PDO::FETCH_COLUMN);

    $pdo->prepare('DELETE FROM utilisateur WHERE idUtilisateur = ?')->execute([$idUtilisateur]);

    supprimerFichiers($fichiers);
}
