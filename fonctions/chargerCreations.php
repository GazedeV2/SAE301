<?php
/**
 * Charge les créations publiées qui respectent les filtres de la page,
 * avec une condition, un tri et une jointure optionnels.
 */
function chargerCreations(
    PDO $pdo,
    array $filtres,
    array $tranchesTemps,
    string $conditionSup = '',
    array $paramsSup = [],
    string $ordre = 'c.dateCreation DESC',
    string $jointure = ''
): array {
    $where  = ['c.statut = ?', 'u.estSuspendu = 0'];
    $params = [STATUT_PUBLIE];

    if ($filtres['q'] !== '') {
        $motif = '%' . addcslashes($filtres['q'], '%_\\') . '%';
        $where[] = '(c.titre LIKE ? OR c.description LIKE ? OR c.categorie LIKE ?)';
        array_push($params, $motif, $motif, $motif);
    }
    foreach (['dimension', 'difficulte', 'taille'] as $cle) {
        if ($filtres[$cle] !== '') {
            $where[]  = "c.$cle = ?";
            $params[] = $filtres[$cle];
        }
    }
    if ($filtres['temps'] !== '') {
        $where[] = $tranchesTemps[$filtres['temps']]['sql'];
    }
    if ($conditionSup !== '') {
        $where[] = $conditionSup;
        $params  = array_merge($params, $paramsSup);
    }

    $sql = "
        SELECT c.idCreation, c.titre, c.dimension, c.difficulte, c.taille,
               c.tempsEstime, c.estPreset, c.categorie,
               u.pseudo,
               (SELECT cap.url FROM capture cap
                 WHERE cap.idCreation = c.idCreation
                 ORDER BY cap.idCapture LIMIT 1)                       AS apercuUrl,
               (SELECT cap.texteAlt FROM capture cap
                 WHERE cap.idCreation = c.idCreation
                 ORDER BY cap.idCapture LIMIT 1)                       AS apercuAlt,
               (SELECT COUNT(*) FROM aime a   WHERE a.idCreation = c.idCreation) AS nbAimes,
               (SELECT COUNT(*) FROM visite v WHERE v.idCreation = c.idCreation) AS nbVisites
        FROM creation c
        JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
        $jointure
        WHERE " . implode(' AND ', $where) . "
        ORDER BY $ordre
        LIMIT " . (int) NB_PAR_SECTION;

    $req = $pdo->prepare($sql);
    $req->execute($params);
    return $req->fetchAll();
}