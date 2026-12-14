<?php
require_once __DIR__ . '/estAdmin.php';

/**
 * À appeler en haut de chaque page de l'espace admin.
 * Visiteur : renvoyé vers la connexion. Membre : erreur 403.
 * Renvoie l'identifiant de l'admin.
 */
function exigerAdmin(PDO $pdo, string $pageAdmin = 'index.php'): int
{
    if (!isset($_SESSION['idUtilisateur'])) {
        header('Location: ../connexion.php?retour=' . urlencode('admin/' . $pageAdmin));
        exit;
    }
    if (!estAdmin($pdo, (int) $_SESSION['idUtilisateur'])) {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }
    return (int) $_SESSION['idUtilisateur'];
}
