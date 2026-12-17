<?php
require_once __DIR__ . '/enregistrerDecision.php';
require_once __DIR__ . '/notifierModeration.php';
require_once __DIR__ . '/supprimerFichiers.php';

/**
 * Applique la décision d'un admin sur une création signalée (page Signalements) :
 * - 'retablir'  : la création masquée est de nouveau publiée ;
 * - 'ignorer'   : les signalements sont écartés, rien ne change ;
 * - 'supprimer' : la création et ses fichiers sont effacés.
 * La décision est gardée dans l'historique (enregistrerDecision clôt aussi les signalements)
 * et l'auteur est prévenu par une notification si sa création est rétablie ou supprimée.
 * Les comptes signalés passent par deciderSignalementUtilisateur().
 * Renvoie false si la création n'existe plus, n'a plus de signalement en attente,
 * ou si l'action ne correspond pas à son état (ex. rétablir une création visible).
 */
function traiterSignalements(PDO $pdo, int $idAdmin, string $action, string $typeCible, int $idCible): bool
{
    if ($typeCible !== 'creation' || $idCible <= 0
        || !in_array($action, ['retablir', 'ignorer', 'supprimer'], true)) {
        return false;
    }

    $fichiersASupprimer = [];
    $pdo->beginTransaction();
    try {
        // Création verrouillée le temps de la décision (deux admins en même temps)
        $requete = $pdo->prepare('
            SELECT c.titre, c.statut, c.fichierNbt, c.idUtilisateur, u.pseudo
            FROM creation c
            JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
            WHERE c.idCreation = ?
            FOR UPDATE
        ');
        $requete->execute([$idCible]);
        $cible = $requete->fetch();

        // Signalements encore en attente (sinon, la décision a déjà été prise)
        $requete = $pdo->prepare('SELECT COUNT(*) FROM signalement WHERE idCreation = ? AND etat = ?');
        $requete->execute([$idCible, ETAT_SIGNALEMENT_ATTENTE]);
        $nbEnAttente = (int) $requete->fetchColumn();

        if (!$cible || $nbEnAttente === 0
            || ($action === 'retablir' && $cible['statut'] !== STATUT_MASQUE)
            || ($action === 'ignorer' && $cible['statut'] === STATUT_MASQUE)) {
            $pdo->rollBack();
            return false;
        }

        // Historique d'abord : la suppression de la création effacerait ses signalements
        enregistrerDecision($pdo, $idAdmin, $action, 'creation',
            $cible['titre'] . ' · par ' . $cible['pseudo'], 'idCreation', $idCible);

        if ($action === 'retablir') {
            $pdo->prepare('UPDATE creation SET statut = ? WHERE idCreation = ?')
                ->execute([STATUT_PUBLIE, $idCible]);
            notifierModeration($pdo, (int) $cible['idUtilisateur'],
                'Ta création « ' . $cible['titre'] . ' » a été rétablie après examen des signalements.', $idCible);
        } elseif ($action === 'supprimer') {
            $requete = $pdo->prepare('SELECT url FROM capture WHERE idCreation = ?');
            $requete->execute([$idCible]);
            $fichiersASupprimer = array_merge([$cible['fichierNbt']], $requete->fetchAll(PDO::FETCH_COLUMN));

            $pdo->prepare('DELETE FROM creation WHERE idCreation = ?')->execute([$idCible]);
            notifierModeration($pdo, (int) $cible['idUtilisateur'],
                'Ta création « ' . $cible['titre'] . ' » a été supprimée après examen des signalements.');
        }

        $pdo->commit();
    } catch (Throwable $erreur) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erreur;
    }

    // Après la validation, pour ne rien perdre en cas d'erreur
    supprimerFichiers($fichiersASupprimer);
    return true;
}
