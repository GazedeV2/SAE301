<?php
/**
 * Renvoie les valeurs distinctes d'une colonne de `creation`
 * parmi les tutoriels publiés (pour remplir les listes de filtres).
 *
 * $colonne doit venir d'une liste blanche, jamais de l'utilisateur.
 */
function valeursDistinctes(PDO $pdo, string $colonne): array
{
    $sql = "SELECT DISTINCT $colonne FROM creation
            WHERE statut = ? AND $colonne IS NOT NULL AND $colonne <> ''
            ORDER BY $colonne";
    $req = $pdo->prepare($sql);
    $req->execute([STATUT_PUBLIE]);
    return $req->fetchAll(PDO::FETCH_COLUMN);
}