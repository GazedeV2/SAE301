<?php
/**
 * Nom français officiel et taille de stack d'un bloc Minecraft.
 * Les données viennent de donnees/blocs-minecraft.json, tiré des fichiers du jeu
 * (dépôt misode/mcmeta, le même que celui des textures de Deepslate).
 *
 * infosBloc('minecraft:oak_sign') → ['nom' => 'Pancarte en chêne', 'stack' => 16]
 */
function infosBloc(string $identifiant): array
{
    static $blocs = null; // le fichier n'est lu qu'une fois par page
    if ($blocs === null) {
        $json = @file_get_contents(__DIR__ . '/../donnees/blocs-minecraft.json');
        $blocs = $json ? (json_decode($json, true) ?? []) : [];
    }

    $court = preg_replace('/^[a-z0-9_.\-]+:/', '', $identifiant);

    // Bloc inconnu (mod, version plus récente…) : nom tiré de l'identifiant
    return $blocs[$court] ?? ['nom' => ucfirst(str_replace('_', ' ', $court)), 'stack' => 64];
}
