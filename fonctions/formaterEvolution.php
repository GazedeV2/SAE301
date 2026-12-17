<?php
/**
 * Compare deux valeurs : « +12 % », « -5 % », « = » ou null si la période
 * précédente est vide (pas de pourcentage possible).
 */
function formaterEvolution(int $actuel, int $precedent): ?string
{
    if ($precedent === 0) {
        return null;
    }
    $pourcentage = (int) round(($actuel - $precedent) / $precedent * 100);

    if ($pourcentage === 0) {
        return '=';
    }
    return ($pourcentage > 0 ? '+' : '') . $pourcentage . ' %';
}
