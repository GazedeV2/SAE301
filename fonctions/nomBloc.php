<?php
require_once __DIR__ . '/infosBloc.php';

/**
 * Nom français d'un bloc : « minecraft:oak_planks » → « Planches de chêne ».
 */
function nomBloc(string $identifiant): string
{
    return infosBloc($identifiant)['nom'];
}
