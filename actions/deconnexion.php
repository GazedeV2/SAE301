<?php
/**
 * Déconnexion. Elle passe par un formulaire POST avec jeton anti-CSRF
 * (un simple lien pourrait déconnecter quelqu'un à son insu). Exemple dans l'en-tête :
 *
 * <form method="post" action="actions/deconnexion.php">
 *   <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">
 *   <button type="submit">Se déconnecter</button>
 * </form>
 */
require_once __DIR__ . '/../fonctions/demarrerSession.php';
require_once __DIR__ . '/../fonctions/verifierJetonCsrf.php';
demarrerSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifierJetonCsrf($_POST['csrf'] ?? null)) {
    $_SESSION = [];

    // Supprime aussi le cookie de session dans le navigateur
    $parametres = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $parametres['path'], $parametres['domain'],
              $parametres['secure'], $parametres['httponly']);

    session_destroy();
}

header('Location: ../index.php');
exit;
