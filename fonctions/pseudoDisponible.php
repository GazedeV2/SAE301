<?php
/**
 * Le pseudo est-il libre ? La comparaison ignore les majuscules
 * (collation utf8mb4_unicode_ci) : « steve » et « Steve » sont le même pseudo.
 */
function pseudoDisponible(PDO $pdo, string $pseudo): bool
{
    $req = $pdo->prepare('SELECT 1 FROM utilisateur WHERE pseudo = ?');
    $req->execute([$pseudo]);
    return $req->fetchColumn() === false;
}
