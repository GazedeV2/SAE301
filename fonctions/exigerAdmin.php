<?php
require_once __DIR__ . '/estAdmin.php';

/**
 * À appeler en haut de chaque page de l'espace admin.
 * - Visiteur : renvoyé vers la connexion.
 * - Admin inactif depuis plus de DUREE_INACTIVITE_ADMIN : déconnecté, puis renvoyé
 *   vers la connexion avec un message (un ordinateur resté ouvert ne donne pas accès à l'admin).
 * - Membre : erreur 403.
 * Renvoie l'identifiant de l'admin.
 */
function exigerAdmin(PDO $pdo, string $pageAdmin = 'index.php'): int
{
    $connexion = '../connexion.php?retour=' . urlencode('admin/' . $pageAdmin);

    if (!isset($_SESSION['idUtilisateur'])) {
        header('Location: ' . $connexion);
        exit;
    }

    $derniereActivite = $_SESSION['derniereActiviteAdmin'] ?? null;
    if ($derniereActivite !== null && time() - $derniereActivite > DUREE_INACTIVITE_ADMIN) {
        $_SESSION = [];
        session_regenerate_id(true);
        header('Location: ' . $connexion . '&expiree=1');
        exit;
    }

    if (!estAdmin($pdo, (int) $_SESSION['idUtilisateur'])) {
        http_response_code(403);
        exit('Accès réservé aux administrateurs.');
    }

    $_SESSION['derniereActiviteAdmin'] = time();
    return (int) $_SESSION['idUtilisateur'];
}
