<?php
/**
 * Presets officiels pour l'espace admin (tous statuts), avec leur miniature
 * et leur nombre de visites. $recherche filtre sur le titre.
 */
function chargerPresets(PDO $pdo, string $recherche = ''): array
{
    $filtre = '';
    $parametres = [];
    if ($recherche !== '') {
        $filtre = 'AND c.titre LIKE ?';
        $parametres[] = '%' . addcslashes($recherche, '%_\\') . '%';
    }

    $req = $pdo->prepare('
        SELECT c.idCreation, c.titre, c.dimension, c.difficulte, c.lienVideo, c.statut,
               (SELECT cap.url FROM capture cap
                 WHERE cap.idCreation = c.idCreation
                 ORDER BY cap.idCapture LIMIT 1)                                 AS apercuUrl,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites
        FROM creation c
        WHERE c.estPreset = 1 ' . $filtre . '
        ORDER BY c.titre ASC
    ');
    $req->execute($parametres);
    return $req->fetchAll();
}
