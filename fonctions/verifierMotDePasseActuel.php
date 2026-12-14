<?php
/**
 * Vérifie le mot de passe actuel de l'utilisateur connecté
 * (demandé avant de changer d'e-mail, de mot de passe ou de supprimer le compte).
 */
function verifierMotDePasseActuel(PDO $pdo, int $idUtilisateur, string $motDePasse): bool
{
    $req = $pdo->prepare('SELECT mdp FROM utilisateur WHERE idUtilisateur = ?');
    $req->execute([$idUtilisateur]);
    $empreinte = $req->fetchColumn();

    return $empreinte !== false && password_verify($motDePasse, $empreinte);
}
