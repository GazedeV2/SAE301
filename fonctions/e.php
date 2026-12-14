<?php
/**
 * Échappe une valeur pour l'afficher sans risque dans le HTML.
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}