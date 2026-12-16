<?php
/**
 * Ajoute la date de modification du fichier à son adresse (ex. css/style.css?v=1765900000).
 * Le navigateur recharge ainsi le fichier dès qu'il change, au lieu de garder l'ancien en cache.
 * $chemin : chemin depuis la racine du site ; $racine : préfixe d'adresse ('' ou '../').
 */
function urlVersionnee(string $chemin, string $racine = ''): string
{
    $fichier = __DIR__ . '/../' . $chemin;
    $version = is_file($fichier) ? filemtime($fichier) : 0;
    return $racine . $chemin . '?v=' . $version;
}
