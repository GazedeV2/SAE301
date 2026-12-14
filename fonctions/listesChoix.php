<?php
/**
 * Valeurs proposées dans les listes du formulaire de publication.
 * Les valeurs enregistrées en base sont exactement ces textes : garde-les
 * identiques à `preference.niveau` pour que les recommandations fonctionnent.
 */
function listesChoix(): array
{
    return [
        'categories' => [
            'Maison', 'Château', 'Village', 'Ferme', 'Redstone',
            'Décoration', 'Pixel art', 'Monument', 'Autre',
        ],
        'dimensions'  => ['Overworld', 'Nether', 'End'],
        'difficultes' => ['Facile', 'Moyen', 'Difficile', 'Expert'],
        // Calculée automatiquement à partir du fichier .nbt (voir js/analyserStructure.js)
        'tailles'     => ['Petite', 'Moyenne', 'Grande'],
        // clé = minutes enregistrées dans `tempsEstime`, valeur = texte affiché
        'temps' => [
            15  => '15 min',
            30  => '30 min',
            60  => '1 h',
            120 => '2 h',
            180 => '3 h',
            300 => '5 h',
            600 => '10 h et plus',
        ],
    ];
}
