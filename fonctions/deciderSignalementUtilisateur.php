<?php
require_once __DIR__ . '/enregistrerDecision.php';

/**
 * Applique la décision d'un admin sur un utilisateur signalé :
 * - 'ignorer'   : les signalements sont écartés ;
 * - 'suspendre' : le compte est suspendu (connexion refusée, tutoriels cachés).
 * Un administrateur ne peut pas être suspendu depuis cette page.
 * Renvoie false si l'utilisateur n'existe plus ou est administrateur.
 */
function deciderSignalementUtilisateur(PDO $pdo, int $idAdmin, int $idUtilisateur, string $action): bool
{
    $req = $pdo->prepare('SELECT pseudo, role FROM utilisateur WHERE idUtilisateur = ?');
    $req->execute([$idUtilisateur]);
    $utilisateur = $req->fetch();
    if (!$utilisateur || ($action === 'suspendre' && $utilisateur['role'] === ROLE_ADMIN)) {
        return false;
    }

    $pdo->beginTransaction();
    try {
        enregistrerDecision($pdo, $idAdmin, $action, 'utilisateur',
            'Pseudo « ' . $utilisateur['pseudo'] . ' »', 'idUtilisateurSignale', $idUtilisateur);

        if ($action === 'suspendre') {
            $pdo->prepare('UPDATE utilisateur SET estSuspendu = 1 WHERE idUtilisateur = ?')
                ->execute([$idUtilisateur]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}
