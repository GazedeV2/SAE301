<?php
/**
 * Renvoie le jeton anti-CSRF de la session (le crée au besoin).
 * À placer dans un champ caché de chaque formulaire POST.
 */
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
