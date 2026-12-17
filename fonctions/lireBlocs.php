<?php
/**
 * Lit la liste des blocs calculée dans le navigateur (champ caché « blocs »,
 * JSON du type {"minecraft:oak_planks": 120, ...}) et la valide.
 * Renvoie un tableau [nom => quantité], ou lance une RuntimeException.
 */
function lireBlocs(string $json): array
{
    if ($json === '') {
        return [];
    }

    $donnees = json_decode($json, true);
    if (!is_array($donnees) || count($donnees) > 2000) {
        throw new RuntimeException('La liste des blocs du fichier .nbt est invalide.');
    }

    $blocs = [];
    foreach ($donnees as $nom => $quantite) {
        $nomValide = is_string($nom)
            && strlen($nom) <= 120
            && preg_match('/^[a-z0-9_.\-]+:[a-z0-9_.\-\/]+$/', $nom);
        $quantiteValide = is_int($quantite) && $quantite > 0 && $quantite <= 10_000_000;

        if (!$nomValide || !$quantiteValide) {
            throw new RuntimeException('La liste des blocs du fichier .nbt est invalide.');
        }
        $blocs[$nom] = $quantite;
    }
    return $blocs;
}
