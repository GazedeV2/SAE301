<?php
/**
 * Compte une visite par session et par tutoriel
 * (la clé unique idSession + idCreation empêche les doublons).
 * Renvoie true si c'est une nouvelle visite.
 */
function enregistrerVisite(PDO $pdo, int $idCreation, ?int $idUtilisateur): bool
{
    $req = $pdo->prepare('
        INSERT IGNORE INTO visite (idSession, idUtilisateur, idCreation)
        VALUES (?, ?, ?)
    ');
    $req->execute([session_id(), $idUtilisateur, $idCreation]);
    return $req->rowCount() > 0;
}
