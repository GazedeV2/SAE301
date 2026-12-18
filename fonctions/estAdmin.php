<?php
require_once __DIR__ . '/../config/constantes.php';
/**
 * L'utilisateur est-il administrateur (et non suspendu) ?
 * Le rôle est relu dans la base : un admin retiré perd l'accès immédiatement.
 */
function estAdmin(PDO $pdo, ?int $idUtilisateur): bool
{
    if ($idUtilisateur === null) {
        return false;
    }
    $req = $pdo->prepare('SELECT 1 FROM utilisateur WHERE idUtilisateur = ? AND role = ? AND estSuspendu = 0');
    $req->execute([$idUtilisateur, ROLE_ADMIN]);
    return $req->fetchColumn() !== false;
}
