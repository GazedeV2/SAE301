<?php
/**
 * Clés à surveiller pour une tentative de connexion, avec leur nombre d'essais permis :
 * le compte visé (e-mail ou identifiant) et l'adresse IP de la personne.
 * Exemple : limitesConnexion('lilou@mail.fr')
 *   → ['compte:lilou@mail.fr' => 5, 'ip:127.0.0.1' => 20]
 */
function limitesConnexion(string $compte): array
{
    return [
        'compte:' . mb_strtolower(trim($compte)) => ESSAIS_MAX_COMPTE,
        'ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'inconnue') => ESSAIS_MAX_IP,
    ];
}
