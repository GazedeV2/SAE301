<?php
/**
 * Vérifie l'adresse où renvoyer l'utilisateur après connexion (paramètre « retour »).
 * Seules les pages du site sont acceptées (ex. « publier.php?id=3 » ou « admin/index.php »),
 * jamais un autre site : sinon on renvoie vers la page par défaut.
 */
function adresseRetourSure(?string $adresse, string $parDefaut = 'compte.php'): string
{
    if (is_string($adresse) && preg_match('#^([A-Za-z0-9_\-]+/)?[A-Za-z0-9_\-]+\.php(\?[A-Za-z0-9_\-=&%.]*)?$#', $adresse)) {
        return $adresse;
    }
    return $parDefaut;
}
