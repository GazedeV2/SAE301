<?php
/**
 * Vrai si ce membre a déjà un signalement en attente sur ce tutoriel
 * (on ne peut pas signaler deux fois le même tutoriel avant la décision d'un admin).
 */
function aDejaSignale(PDO $pdo, int $idUtilisateur, int $idCreation): bool
{
    $req = $pdo->prepare('SELECT 1 FROM signalement WHERE idUtilisateur = ? AND idCreation = ? AND etat = ? LIMIT 1');
    $req->execute([$idUtilisateur, $idCreation, ETAT_SIGNALEMENT_ATTENTE]);
    return (bool) $req->fetchColumn();
}
