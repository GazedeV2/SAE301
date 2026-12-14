<?php
require_once __DIR__ . '/listesPreferences.php';
require_once __DIR__ . '/chargerPreferences.php';
require_once __DIR__ . '/enregistrerPreferences.php';

/**
 * Remet les préférences d'affichage par défaut.
 * Le niveau (utilisé pour les recommandations) est conservé.
 */
function reinitialiserPreferences(PDO $pdo, int $idUtilisateur): void
{
    $preferences = listesPreferences()['defauts'];
    $preferences['niveau'] = chargerPreferences($pdo, $idUtilisateur)['niveau'];

    enregistrerPreferences($pdo, $idUtilisateur, $preferences);
}
