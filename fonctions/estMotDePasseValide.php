<?php
/**
 * Règle des mots de passe : 8 caractères minimum, avec au moins une lettre et un chiffre.
 * (même règle que dans js/connexion.js)
 */
function estMotDePasseValide(string $motDePasse): bool
{
    return mb_strlen($motDePasse) >= 8
        && preg_match('/\p{L}/u', $motDePasse)
        && preg_match('/\d/', $motDePasse);
}
