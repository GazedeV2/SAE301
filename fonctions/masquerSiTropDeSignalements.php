<?php
/**
 * À appeler juste après l'enregistrement d'un signalement sur un tutoriel
 * (future page signaler.php) : à partir de SEUIL_MASQUAGE signalements en attente,
 * le tutoriel publié est masqué en attendant la décision d'un admin.
 * Renvoie true s'il vient d'être masqué.
 */
function masquerSiTropDeSignalements(PDO $pdo, int $idCreation): bool
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM signalement WHERE idCreation = ? AND etat = ?');
    $req->execute([$idCreation, ETAT_SIGNALEMENT_ATTENTE]);

    if ((int) $req->fetchColumn() < SEUIL_MASQUAGE) {
        return false;
    }
    $req = $pdo->prepare('UPDATE creation SET statut = ? WHERE idCreation = ? AND statut = ?');
    $req->execute([STATUT_MASQUE, $idCreation, STATUT_PUBLIE]);
    return $req->rowCount() > 0;
}
