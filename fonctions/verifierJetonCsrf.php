<?php
/**
 * Vérifie que le jeton envoyé par le formulaire est celui de la session.
 */
function verifierJetonCsrf(?string $jeton): bool
{
    return is_string($jeton)
        && !empty($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $jeton);
}
