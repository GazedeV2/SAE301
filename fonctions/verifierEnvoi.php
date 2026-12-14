<?php
/**
 * Vérifie qu'un fichier a bien été reçu et qu'il ne dépasse pas la taille autorisée.
 * Lance une RuntimeException avec un message lisible sinon.
 */
function verifierEnvoi(array $fichier, int $tailleMax, string $libelle): void
{
    switch ($fichier['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException("$libelle : le fichier est trop lourd.");
        case UPLOAD_ERR_NO_FILE:
            throw new RuntimeException("$libelle : aucun fichier reçu.");
        default:
            throw new RuntimeException("$libelle : l'envoi du fichier a échoué, réessaie.");
    }

    if (!is_uploaded_file($fichier['tmp_name'])) {
        throw new RuntimeException("$libelle : fichier invalide.");
    }
    if ($fichier['size'] > $tailleMax) {
        $mo = round($tailleMax / 1024 / 1024, 1);
        throw new RuntimeException("$libelle : $mo Mo maximum.");
    }
}
