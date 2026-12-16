<?php
/**
 * Choix proposés et valeurs par défaut des préférences
 * (les valeurs par défaut sont celles de la table `preference`).
 */
function listesPreferences(): array
{
    return [
        'tailleTexte' => [
            'petite'      => 'Petite',
            'normale'     => 'Normale',
            'grande'      => 'Grande',
            'tres-grande' => 'Très grande',
        ],
        'langue' => [
            'fr' => 'Français',
            'en' => 'English',
        ],
        'cookies' => [
            'essentiels' => 'Essentiels uniquement',
            'tous'       => 'Tous les cookies',
        ],
        'defauts' => [
            'niveau'               => null,
            'reduireAnimations'    => 0,
            'tailleTexte'          => 'normale',
            'contrasteEleve'       => 0,
            'policeDyslexie'       => 0,
            'modeNuit'             => 0,
            'langue'               => 'fr',
            'economieDonnees'      => 0,
            'notificationsActives' => 1,
            'cookies'              => 'essentiels',
            'profilVisible'        => 1,
        ],
    ];
}
