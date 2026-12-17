<?php
/**
 * Supprime du disque des fichiers envoyés par les utilisateurs.
 * Par sécurité, seuls les fichiers rangés dans nos dossiers d'envoi sont effacés.
 *
 * $chemins : chemins relatifs, ex. « uploads/captures/ab12….png »
 */
function supprimerFichiers(array $chemins): void
{
    foreach ($chemins as $chemin) {
        if (!is_string($chemin) || str_contains($chemin, '..')) {
            continue;
        }
        $dansNosDossiers = str_starts_with($chemin, DOSSIER_NBT . '/')
                        || str_starts_with($chemin, DOSSIER_CAPTURES . '/')
                        || str_starts_with($chemin, DOSSIER_AVATARS . '/');
        if ($dansNosDossiers) {
            @unlink(__DIR__ . '/../' . $chemin);
        }
    }
}
