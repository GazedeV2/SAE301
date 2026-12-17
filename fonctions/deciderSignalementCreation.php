<?php
require_once __DIR__ . '/traiterSignalements.php';
require_once __DIR__ . '/enregistrerDecision.php';

/**
 * Compatibilité avec l'ancien formulaire admin, qui permet aussi de modifier une création.
 */
function deciderSignalementCreation(
    PDO $pdo,
    int $idAdmin,
    int $idCreation,
    string $action,
    string $titre = '',
    string $description = ''
): bool {
    if ($action !== 'modifier') {
        return traiterSignalements($pdo, $idAdmin, $action, 'creation', $idCreation);
    }

    $titre = trim($titre);
    if ($titre === '' || mb_strlen($titre) > 150) {
        return false;
    }

    $pdo->beginTransaction();
    try {
        $requete = $pdo->prepare('
            SELECT c.titre, c.statut, c.idUtilisateur, u.pseudo
            FROM creation c
            JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
            WHERE c.idCreation = ?
            FOR UPDATE
        ');
        $requete->execute([$idCreation]);
        $creation = $requete->fetch();
        if (!$creation) {
            $pdo->rollBack();
            return false;
        }

        $requete = $pdo->prepare('
            SELECT motif
            FROM signalement
            WHERE idCreation = ? AND etat = ?
            FOR UPDATE
        ');
        $requete->execute([$idCreation, ETAT_SIGNALEMENT_ATTENTE]);
        $motifs = $requete->fetchAll(PDO::FETCH_COLUMN);
        if (!$motifs) {
            $pdo->rollBack();
            return false;
        }

        $miseAJour = $pdo->prepare('
            UPDATE creation
            SET titre = ?, description = ?, statut = ?
            WHERE idCreation = ?
        ');
        $miseAJour->execute([
            $titre,
            $description !== '' ? $description : null,
            $creation['statut'] === STATUT_MASQUE ? STATUT_PUBLIE : $creation['statut'],
            $idCreation,
        ]);

        $miseAJour = $pdo->prepare('
            UPDATE signalement
            SET etat = ?
            WHERE idCreation = ? AND etat = ?
        ');
        $miseAJour->execute([ETAT_SIGNALEMENT_TRAITE, $idCreation, ETAT_SIGNALEMENT_ATTENTE]);
        if ($miseAJour->rowCount() !== count($motifs)) {
            $pdo->rollBack();
            return false;
        }

        enregistrerDecision(
            $pdo,
            $idAdmin,
            'modifier',
            'creation',
            $creation['titre'] . ' · par ' . $creation['pseudo'],
            count($motifs),
            $motifs
        );
        $pdo->commit();
        return true;
    } catch (Throwable $erreur) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erreur;
    }
}
