<?php
/**
 * Charge une création et ses captures pour son auteur ou un administrateur.
 */
function chargerCreationModifiable(PDO $pdo, int $idCreation, int $idUtilisateur, bool $estAdmin = false): ?array
{
    if ($idCreation <= 0) {
        return null;
    }

    $sql = 'SELECT * FROM creation WHERE idCreation = ?';
    $parametres = [$idCreation];
    if (!$estAdmin) {
        $sql .= ' AND idUtilisateur = ?';
        $parametres[] = $idUtilisateur;
    }

    $requete = $pdo->prepare($sql);
    $requete->execute($parametres);
    $creation = $requete->fetch();
    if (!$creation) {
        return null;
    }

    $requete = $pdo->prepare('
        SELECT idCapture, url, texteAlt, vue
        FROM capture
        WHERE idCreation = ?
        ORDER BY idCapture
    ');
    $requete->execute([$idCreation]);
    $creation['captures'] = $requete->fetchAll();

    return $creation;
}
