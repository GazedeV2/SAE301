<?php
/**
 * L'adresse e-mail est-elle libre ?
 */
function emailDisponible(PDO $pdo, string $email): bool
{
    $req = $pdo->prepare('SELECT 1 FROM utilisateur WHERE email = ?');
    $req->execute([$email]);
    return $req->fetchColumn() === false;
}
