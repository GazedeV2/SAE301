<?php
/**
 * Compte une visite par session et par tutoriel
 * (la clé unique idSession + idCreation empêche les doublons).
 */
function enregistrerVisite(PDO $pdo, int $idCreation, ?int $idUtilisateur): void
{
    $req = $pdo->prepare('
        INSERT IGNORE INTO visite (idSession, idUtilisateur, idCreation)
        VALUES (?, ?, ?)
    ');
    $req->execute([session_id(), $idUtilisateur, $idCreation]);
}
