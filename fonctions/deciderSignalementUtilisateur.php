<?php
require_once __DIR__ . '/traiterSignalements.php';

/**
 * Applique la décision d'un admin sur un utilisateur signalé :
 * - 'ignorer'   : les signalements sont écartés ;
 * - 'suspendre' : le compte est suspendu (connexion refusée, tutoriels cachés).
 * Un administrateur ne peut pas être suspendu depuis cette page.
 * Renvoie false si l'utilisateur n'existe plus ou est administrateur.
 */
function deciderSignalementUtilisateur(PDO $pdo, int $idAdmin, int $idUtilisateur, string $action): bool
{
    return traiterSignalements($pdo, $idAdmin, $action, 'utilisateur', $idUtilisateur);
}
