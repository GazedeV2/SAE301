<?php
/**
 * Transforme un champ $_FILES « multiple » (name="captures[]")
 * en une liste de fichiers, chacun avec name, type, tmp_name, error, size.
 * Les emplacements laissés vides sont ignorés.
 */
function reorganiserFichiers(?array $champ): array
{
    if (!$champ || !is_array($champ['name'] ?? null)) {
        return [];
    }
    $fichiers = [];
    foreach ($champ['name'] as $i => $nom) {
        if ($champ['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $fichiers[] = [
            'name'     => $nom,
            'type'     => $champ['type'][$i],
            'tmp_name' => $champ['tmp_name'][$i],
            'error'    => $champ['error'][$i],
            'size'     => $champ['size'][$i],
        ];
    }
    return $fichiers;
}
