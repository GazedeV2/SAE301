<?php
/**
 * Tutoriels pour la page « Tutoriels » de l'espace admin (tous statuts), avec leur
 * auteur, leur miniature et leur nombre de visites.
 * $presets : true pour les presets officiels, false pour les tutoriels de la communauté.
 * $recherche filtre sur le titre (et, pour la communauté, sur le pseudo de l'auteur).
 */
function chargerTutorielsAdmin(PDO $pdo, bool $presets, string $recherche = ''): array
{
    $parametres = [$presets ? 1 : 0];
    $filtre = '';
    if ($recherche !== '') {
        // Presets : titre seul ; communauté : titre ou pseudo de l'auteur
        $motif = '%' . addcslashes($recherche, '%_\\') . '%';
        if ($presets) {
            $filtre = 'AND c.titre LIKE ?';
            $parametres[] = $motif;
        } else {
            $filtre = 'AND (c.titre LIKE ? OR u.pseudo LIKE ?)';
            array_push($parametres, $motif, $motif);
        }
    }

    $req = $pdo->prepare('
        SELECT c.idCreation, c.titre, c.dimension, c.difficulte, c.lienVideo, c.statut, u.pseudo,
               (SELECT cap.url FROM capture cap
                 WHERE cap.idCreation = c.idCreation
                 ORDER BY cap.idCapture LIMIT 1)                                 AS apercuUrl,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites
        FROM creation c
        JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
        WHERE c.estPreset = ? ' . $filtre . '
        ORDER BY c.titre ASC
    ');
    $req->execute($parametres);
    return $req->fetchAll();
}
