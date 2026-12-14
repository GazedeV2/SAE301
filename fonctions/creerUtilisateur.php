<?php
/**
 * Crée un compte. Le mot de passe n'est jamais stocké tel quel :
 * on enregistre son empreinte (password_hash).
 * Renvoie l'identifiant du nouvel utilisateur.
 */
function creerUtilisateur(PDO $pdo, string $email, string $pseudo, string $motDePasse): int
{
    $req = $pdo->prepare('INSERT INTO utilisateur (pseudo, email, mdp) VALUES (?, ?, ?)');
    $req->execute([$pseudo, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);

    return (int) $pdo->lastInsertId();
}
