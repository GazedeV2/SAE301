<?php
/**
 * Garde une décision de modération dans l'historique (table `decision`),
 * puis supprime les signalements traités (ils peuvent ainsi être refaits plus tard).
 * À appeler à l'intérieur d'une transaction.
 */
function enregistrerDecision(
    PDO $pdo,
    int $idAdmin,
    string $action,
    string $typeCible,
    string $cible,
    string $colonneCible,   // 'idCreation' ou 'idUtilisateurSignale'
    int $idCible
): void {
    $req = $pdo->prepare("SELECT motif FROM signalement WHERE $colonneCible = ? AND etat = ?");
    $req->execute([$idCible, ETAT_SIGNALEMENT_ATTENTE]);
    $motifs = $req->fetchAll(PDO::FETCH_COLUMN);

    $pdo->prepare('
        INSERT INTO decision (action, typeCible, cible, nbSignalements, motifs, idAdmin)
        VALUES (?, ?, ?, ?, ?, ?)
    ')->execute([$action, $typeCible, mb_substr($cible, 0, 255), count($motifs), implode("\n", $motifs), $idAdmin]);

    $pdo->prepare("DELETE FROM signalement WHERE $colonneCible = ? AND etat = ?")
        ->execute([$idCible, ETAT_SIGNALEMENT_ATTENTE]);
}
