<?php
require_once __DIR__ . '/enregistrerDecision.php';
require_once __DIR__ . '/notifierModeration.php';
require_once __DIR__ . '/supprimerFichiers.php';

/**
 * Applique une décision aux signalements en attente d'une seule cible.
 */
function traiterSignalements(PDO $pdo, int $idAdmin, string $action, string $typeCible, int $idCible): bool
{
    $actionsAutorisees = [
        'creation' => ['retablir', 'ignorer', 'supprimer'],
        'utilisateur' => ['ignorer', 'suspendre'],
    ];
    if ($idCible <= 0 || !in_array($action, $actionsAutorisees[$typeCible] ?? [], true)) {
        return false;
    }

    $pdo->beginTransaction();
    $fichiersASupprimer = [];

    try {
        if ($typeCible === 'creation') {
            $requete = $pdo->prepare('
                SELECT c.idCreation, c.titre, c.statut, c.fichierNbt, c.idUtilisateur, u.pseudo
                FROM creation c
                JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
                WHERE c.idCreation = ?
                FOR UPDATE
            ');
            $requete->execute([$idCible]);
            $cible = $requete->fetch();
            if (!$cible) {
                $pdo->rollBack();
                return false;
            }

            if (
                ($action === 'retablir' && $cible['statut'] !== STATUT_MASQUE)
                || ($action === 'ignorer' && $cible['statut'] === STATUT_MASQUE)
            ) {
                $pdo->rollBack();
                return false;
            }

            $requete = $pdo->prepare('
                SELECT motif
                FROM signalement
                WHERE idCreation = ? AND etat = ?
                FOR UPDATE
            ');
            $requete->execute([$idCible, ETAT_SIGNALEMENT_ATTENTE]);
            $motifs = $requete->fetchAll(PDO::FETCH_COLUMN);
            if (!$motifs) {
                $pdo->rollBack();
                return false;
            }

            $nomCible = $cible['titre'] . ' · par ' . $cible['pseudo'];
            if ($action === 'retablir') {
                $miseAJour = $pdo->prepare('
                    UPDATE creation
                    SET statut = ?
                    WHERE idCreation = ? AND statut = ?
                ');
                $miseAJour->execute([STATUT_PUBLIE, $idCible, STATUT_MASQUE]);
                if ($miseAJour->rowCount() !== 1) {
                    $pdo->rollBack();
                    return false;
                }
            } elseif ($action === 'supprimer') {
                $requete = $pdo->prepare('SELECT url FROM capture WHERE idCreation = ? FOR UPDATE');
                $requete->execute([$idCible]);
                $fichiersASupprimer = array_merge(
                    [$cible['fichierNbt']],
                    $requete->fetchAll(PDO::FETCH_COLUMN)
                );

                $suppression = $pdo->prepare('DELETE FROM creation WHERE idCreation = ?');
                $suppression->execute([$idCible]);
                if ($suppression->rowCount() !== 1) {
                    $pdo->rollBack();
                    return false;
                }
            }

            if ($action !== 'supprimer') {
                $etatFinal = $action === 'ignorer' ? 'ignore' : 'traite';
                $miseAJour = $pdo->prepare('
                    UPDATE signalement
                    SET etat = ?
                    WHERE idCreation = ? AND etat = ?
                ');
                $miseAJour->execute([$etatFinal, $idCible, ETAT_SIGNALEMENT_ATTENTE]);
                if ($miseAJour->rowCount() !== count($motifs)) {
                    $pdo->rollBack();
                    return false;
                }
            }

            enregistrerDecision(
                $pdo,
                $idAdmin,
                $action,
                'creation',
                $nomCible,
                count($motifs),
                $motifs
            );

            if ($action === 'retablir') {
                notifierModeration(
                    $pdo,
                    (int) $cible['idUtilisateur'],
                    'Ta création « ' . $cible['titre'] . ' » a été rétablie après examen des signalements.',
                    $idCible
                );
            } elseif ($action === 'supprimer') {
                notifierModeration(
                    $pdo,
                    (int) $cible['idUtilisateur'],
                    'Ta création « ' . $cible['titre'] . ' » a été supprimée après examen des signalements.'
                );
            }
        } else {
            $requete = $pdo->prepare('
                SELECT idUtilisateur, pseudo, role, estSuspendu
                FROM utilisateur
                WHERE idUtilisateur = ?
                FOR UPDATE
            ');
            $requete->execute([$idCible]);
            $cible = $requete->fetch();
            if (
                !$cible
                || ($action === 'suspendre' && ($cible['role'] === ROLE_ADMIN || (bool) $cible['estSuspendu']))
            ) {
                $pdo->rollBack();
                return false;
            }

            $requete = $pdo->prepare('
                SELECT motif
                FROM signalement
                WHERE idUtilisateurSignale = ? AND etat = ?
                FOR UPDATE
            ');
            $requete->execute([$idCible, ETAT_SIGNALEMENT_ATTENTE]);
            $motifs = $requete->fetchAll(PDO::FETCH_COLUMN);
            if (!$motifs) {
                $pdo->rollBack();
                return false;
            }

            if ($action === 'suspendre') {
                $miseAJour = $pdo->prepare('
                    UPDATE utilisateur
                    SET estSuspendu = 1
                    WHERE idUtilisateur = ? AND role <> ? AND estSuspendu = 0
                ');
                $miseAJour->execute([$idCible, ROLE_ADMIN]);
                if ($miseAJour->rowCount() !== 1) {
                    $pdo->rollBack();
                    return false;
                }
            }

            $etatFinal = $action === 'ignorer' ? 'ignore' : 'traite';
            $miseAJour = $pdo->prepare('
                UPDATE signalement
                SET etat = ?
                WHERE idUtilisateurSignale = ? AND etat = ?
            ');
            $miseAJour->execute([$etatFinal, $idCible, ETAT_SIGNALEMENT_ATTENTE]);
            if ($miseAJour->rowCount() !== count($motifs)) {
                $pdo->rollBack();
                return false;
            }

            enregistrerDecision(
                $pdo,
                $idAdmin,
                $action,
                'utilisateur',
                'Pseudo « ' . $cible['pseudo'] . ' »',
                count($motifs),
                $motifs
            );

            if ($action === 'suspendre') {
                notifierModeration(
                    $pdo,
                    $idCible,
                    'Ton compte a été suspendu après examen des signalements.'
                );
            }
        }

        $pdo->commit();
    } catch (Throwable $erreur) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erreur;
    }

    supprimerFichiers($fichiersASupprimer);
    return true;
}
