<?php
/**
 * Démarre la session avec des cookies mieux protégés. À utiliser à la place de session_start().
 * - httponly : le cookie n'est pas lisible en JavaScript (limite les vols de session) ;
 * - samesite=Lax : le cookie n'est pas envoyé par les formulaires d'autres sites ;
 * - secure : le cookie ne circule qu'en HTTPS (activé automatiquement si le site l'utilise) ;
 * - use_strict_mode : PHP refuse un identifiant de session inventé par quelqu'un.
 */
function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,      // le cookie disparaît à la fermeture du navigateur
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $https,
    ]);
    session_start();
}
