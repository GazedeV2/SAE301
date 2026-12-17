<?php
require_once __DIR__ . '/enregistrerDecision.php';
require_once __DIR__ . '/notifierModeration.php';

/**
 * Applique la décision d'un admin sur un compte (page Signalements ou Utilisateurs) :
 * - 'ignorer'   : les signalements sont écartés ;
 * - 'suspendre' : le compte est suspendu (connexion refusée, tutoriels cachés) ;
 * - 'reactiver' : le compte suspendu retrouve l'accès et ses tutoriels réapparaissent.
 * La décision est gardée dans l'historique, et les signalements en attente sur ce compte sont clos.
 * La personne est prévenue par une notification si son compte est suspendu ou réactivé.
 * Un administrateur ne peut pas être suspendu.
 * Renvoie false si le compte n'existe plus, ou si on tente de suspendre un administrateur.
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

        if ($action === 'suspendre' || $action === 'reactiver') {
            $pdo->prepare('UPDATE utilisateur SET estSuspendu = ? WHERE idUtilisateur = ?')
                ->execute([$action === 'suspendre' ? 1 : 0, $idUtilisateur]);

            // Notification à la personne concernée (idée de Lilou)
            notifierModeration($pdo, $idUtilisateur, $action === 'suspendre'
                ? 'Ton compte a été suspendu après examen des signalements.'
                : 'Ton compte a été réactivé : tes tutoriels sont de nouveau visibles.');
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}
