<?php
require_once __DIR__ . '/verifierEnvoi.php';

/**
 * Contrôle puis enregistre un fichier .nbt envoyé.
 * Renvoie son chemin relatif (à stocker dans `creation.fichierNbt`).
 */
function enregistrerNbt(array $fichier): string
{
    verifierEnvoi($fichier, TAILLE_MAX_NBT, 'Fichier .nbt');

    if (strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION)) !== 'nbt') {
        throw new RuntimeException('Fichier .nbt : seule l\'extension .nbt est acceptée.');
    }

    // Un .nbt commence soit par la signature gzip (1F 8B),
    // soit, non compressé, par un TAG_Compound (0A).
    $debut = file_get_contents($fichier['tmp_name'], false, null, 0, 2);
    if ($debut !== "\x1f\x8b" && ($debut[0] ?? '') !== "\x0a") {
        throw new RuntimeException('Fichier .nbt : ce fichier n\'est pas au format NBT.');
    }

    $dossier = __DIR__ . '/../' . DOSSIER_NBT;
    if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
        throw new RuntimeException('Impossible de créer le dossier des fichiers .nbt.');
    }

    $nom = bin2hex(random_bytes(16)) . '.nbt';
    if (!move_uploaded_file($fichier['tmp_name'], "$dossier/$nom")) {
        throw new RuntimeException('Fichier .nbt : enregistrement impossible.');
    }
    return DOSSIER_NBT . '/' . $nom;
}
