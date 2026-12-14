<?php
/**
 * Nombre de créations d'un utilisateur pour chaque statut.
 * Renvoie par exemple ['publie' => 3, 'brouillon' => 2].
 */
function compterCreationsParStatut(PDO $pdo, int $idUtilisateur): array
{
    $req = $pdo->prepare('
        SELECT statut, COUNT(*) AS nb
        FROM creation
        WHERE idUtilisateur = ?
        GROUP BY statut
    ');
    $req->execute([$idUtilisateur]);

    $compteurs = [STATUT_PUBLIE => 0, STATUT_BROUILLON => 0, STATUT_MASQUE => 0];
    foreach ($req->fetchAll() as $ligne) {
        $compteurs[$ligne['statut']] = (int) $ligne['nb'];
    }
    return $compteurs;
}
