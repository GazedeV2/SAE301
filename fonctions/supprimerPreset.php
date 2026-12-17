<?php
require_once __DIR__ . '/supprimerCreation.php';

/**
 * Supprime un preset officiel et ses fichiers, quel que soit l'admin qui l'a créé.
 * Renvoie false si ce n'est pas un preset (ou s'il n'existe plus).
 */
function supprimerPreset(PDO $pdo, int $idCreation): bool
{
    $req = $pdo->prepare('SELECT idUtilisateur FROM creation WHERE idCreation = ? AND estPreset = 1');
    $req->execute([$idCreation]);
    $proprietaire = $req->fetchColumn();

    return $proprietaire !== false && supprimerCreation($pdo, $idCreation, (int) $proprietaire);
}
