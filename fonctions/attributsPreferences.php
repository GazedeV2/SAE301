<?php
require_once __DIR__ . '/e.php';

/**
 * Attributs à placer sur la balise <html> de CHAQUE page pour appliquer
 * les préférences d'affichage avec le CSS, par exemple :
 *   <html <?= attributsPreferences($preferences) ?>>
 *   html[data-mode="nuit"] { ... }   html[data-taille-texte="grande"] { font-size: 112.5%; }
 */
function attributsPreferences(array $preferences): string
{
    $attributs = [
        'lang'              => $preferences['langue'],
        'data-taille-texte' => $preferences['tailleTexte'],
        'data-mode'         => $preferences['modeNuit'] ? 'nuit' : 'jour',
        'data-contraste'    => $preferences['contrasteEleve'] ? 'eleve' : 'normal',
        'data-police'       => $preferences['policeDyslexie'] ? 'dyslexie' : 'normale',
        'data-animations'   => $preferences['reduireAnimations'] ? 'reduites' : 'normales',
    ];

    $html = [];
    foreach ($attributs as $nom => $valeur) {
        $html[] = $nom . '="' . e((string) $valeur) . '"';
    }
    return implode(' ', $html);
}
