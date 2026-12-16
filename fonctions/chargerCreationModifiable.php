<?php
/**
 * Charge une création pour la modifier, avec ses captures
 * (miniature d'abord) et son nombre de types de blocs déjà enregistrés.
 * On peut modifier ses propres créations ; un admin ($estAdmin) peut aussi
 * modifier tous les presets officiels, quel que soit l'admin qui les a créés.
 * Renvoie null si elle n'existe pas ou n'est pas modifiable par l'utilisateur.
 */
function chargerCreationModifiable(PDO $pdo, int $idCreation, int $idUtilisateur, bool $estAdmin = false): ?array
{
    $droits = $estAdmin ? '(c.idUtilisateur = ? OR c.estPreset = 1)' : 'c.idUtilisateur = ?';

    $req = $pdo->prepare('
        SELECT c.*,
               (SELECT COUNT(*) FROM contient ct WHERE ct.idCreation = c.idCreation) AS nbTypesBlocs
        FROM creation c
        WHERE c.idCreation = ? AND ' . $droits);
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
