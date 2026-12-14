<?php
/**
 * À appeler en haut de chaque page de l'espace admin.
 * Le rôle est relu dans la base à chaque fois : un admin retiré ou suspendu
 * perd l'accès immédiatement. Renvoie l'identifiant de l'admin.
 */
function exigerAdmin(PDO $pdo): int
{
    if (!isset($_SESSION['idUtilisateur'])) {
        header('Location: ../connexion.php?retour=' . urlencode('admin/index.php'));
        exit;
    }

    $req = $pdo->prepare('SELECT role, estSuspendu FROM utilisateur WHERE idUtilisateur = ?');
    $req->execute([(int) $_SESSION['idUtilisateur']]);
    $utilisateur = $req->fetch();

    if (!$utilisateur || $utilisateur['role'] !== ROLE_ADMIN || $utilisateur['estSuspendu']) {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
    return (int) $_SESSION['idUtilisateur'];
}
