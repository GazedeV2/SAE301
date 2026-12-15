<?php
/**
 * Charge une création de l'utilisateur pour la modifier, avec ses captures
 * (miniature d'abord) et son nombre de types de blocs déjà enregistrés.
 * Renvoie null si elle n'existe pas ou n'appartient pas à l'utilisateur.
 */
function chargerCreationModifiable(PDO $pdo, int $idCreation, int $idUtilisateur): ?array
{
    $req = $pdo->prepare('
        SELECT c.*,
               (SELECT COUNT(*) FROM contient ct WHERE ct.idCreation = c.idCreation) AS nbTypesBlocs
        FROM creation c
        WHERE c.idCreation = ? AND c.idUtilisateur = ?
    ');
    $req->execute([$idCreation, $idUtilisateur]);
    $creation = $req->fetch();

    if (!$creation) {
        return null;
    }

    $req = $pdo->prepare('
        SELECT idCapture, url, texteAlt, vue
        FROM capture
        WHERE idCreation = ?
        ORDER BY idCapture ASC
    ');
    $req->execute([$idCreation]);
    $creation['captures'] = $req->fetchAll();

    return $creation;
}
