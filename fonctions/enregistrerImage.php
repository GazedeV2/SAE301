<?php
require_once __DIR__ . '/verifierEnvoi.php';

/**
 * Contrôle puis enregistre une capture d'écran envoyée.
 * Le type est vérifié sur le contenu réel du fichier, pas sur son nom.
 * Renvoie son chemin relatif (à stocker dans `capture.url`).
 */
function enregistrerImage(array $fichier, string $libelle = 'Capture'): string
{
    verifierEnvoi($fichier, TAILLE_MAX_IMAGE, $libelle);

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
    if (!isset($extensions[$type])) {
        throw new RuntimeException("$libelle : seules les images JPG, PNG et WebP sont acceptées.");
    }

    $dossier = __DIR__ . '/../' . DOSSIER_CAPTURES;
    if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
        throw new RuntimeException('Impossible de créer le dossier des captures.');
    }

    $nom = bin2hex(random_bytes(16)) . '.' . $extensions[$type];
    if (!move_uploaded_file($fichier['tmp_name'], "$dossier/$nom")) {
        throw new RuntimeException("$libelle : enregistrement impossible.");
    }
    return DOSSIER_CAPTURES . '/' . $nom;
}
