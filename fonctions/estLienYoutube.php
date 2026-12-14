<?php
/**
 * Vérifie qu'une adresse est bien un lien de vidéo YouTube.
 */
function estLienYoutube(string $url): bool
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }
    $parties = parse_url($url);
    $hote    = strtolower($parties['host'] ?? '');

    return in_array($parties['scheme'] ?? '', ['http', 'https'], true)
        && in_array($hote, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true);
}
