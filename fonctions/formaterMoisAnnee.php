<?php
/**
 * Transforme une date SQL (« 2026-10-03 14:12:00 ») en « octobre 2026 ».
 */
function formaterMoisAnnee(string $date): string
{
    $mois = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];
    $horodatage = strtotime($date);

    return $mois[(int) date('n', $horodatage)] . ' ' . date('Y', $horodatage);
}
