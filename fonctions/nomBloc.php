<?php
/**
 * Transforme un identifiant Minecraft en nom lisible :
 * « minecraft:oak_planks » → « Oak planks ».
 */
function nomBloc(string $identifiant): string
{
    $nom = preg_replace('/^[a-z0-9_.\-]+:/', '', $identifiant);
    return ucfirst(str_replace('_', ' ', $nom));
}
