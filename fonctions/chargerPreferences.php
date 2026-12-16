<?php
require_once __DIR__ . '/listesPreferences.php';

/**
 * Préférences d'un utilisateur. S'il n'en a pas encore enregistré
 * (ou si c'est un visiteur : $idUtilisateur null), on renvoie les valeurs par défaut.
 */
function chargerPreferences(PDO $pdo, ?int $idUtilisateur): array
{
    $defauts = listesPreferences()['defauts'];
    if ($idUtilisateur === null) {
        return $defauts;
    }

    $req = $pdo->prepare('SELECT * FROM preference WHERE idUtilisateur = ?');
    $req->execute([$idUtilisateur]);
    $ligne = $req->fetch();

    if (!$ligne) {
        return $defauts;
    }
    unset($ligne['idUtilisateur']);
    return array_merge($defauts, $ligne);
}
