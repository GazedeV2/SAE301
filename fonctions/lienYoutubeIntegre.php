<?php
/**
 * Convertit un lien YouTube (watch?v=, youtu.be/, shorts/, embed/)
 * en adresse de lecteur intégrable. Renvoie null si le lien n'est pas reconnu.
 */
function lienYoutubeIntegre(?string $url): ?string
{
    if (!$url) {
        return null;
    }
    $parties = parse_url($url);
    $hote    = strtolower($parties['host'] ?? '');
    $chemin  = $parties['path'] ?? '';
    $idVideo = null;

    if ($hote === 'youtu.be') {
        $idVideo = ltrim($chemin, '/');
    } elseif (in_array($hote, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
        if (preg_match('#^/(shorts|embed)/([^/]+)#', $chemin, $m)) {
            $idVideo = $m[2];
        } else {
            parse_str($parties['query'] ?? '', $parametres);
            $idVideo = $parametres['v'] ?? null;
        }
    }

    if (!is_string($idVideo) || !preg_match('/^[A-Za-z0-9_-]{11}$/', $idVideo)) {
        return null;
    }
    return 'https://www.youtube-nocookie.com/embed/' . $idVideo;
}
