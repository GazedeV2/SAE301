<?php
/**
 * Règle des pseudos : 3 à 20 caractères, lettres sans accent, chiffres et « _ »
 * (comme les pseudos Minecraft).
 */
function estPseudoValide(string $pseudo): bool
{
    return (bool) preg_match('/^[A-Za-z0-9_]{3,20}$/', $pseudo);
}
