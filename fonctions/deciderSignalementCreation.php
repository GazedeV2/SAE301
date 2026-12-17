<?php
require_once __DIR__ . '/traiterSignalements.php';
require_once __DIR__ . '/enregistrerDecision.php';

/**
 * Applique la décision d'un admin sur un tutoriel signalé.
 * 'retablir', 'ignorer' et 'supprimer' passent par traiterSignalements() ;
 * 'modifier' change le titre et la description, puis le tutoriel est de nouveau publié.
 * Renvoie false si le tutoriel n'existe plus ou si le titre est invalide.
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
            SELECT c.titre, c.statut, u.pseudo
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

        // Historique (avec l'ancien titre) et clôture des signalements
        enregistrerDecision($pdo, $idAdmin, 'modifier', 'creation',
            $creation['titre'] . ' · par ' . $creation['pseudo'], 'idCreation', $idCreation);

        $pdo->prepare('UPDATE creation SET titre = ?, description = ?, statut = ? WHERE idCreation = ?')
            ->execute([
                $titre,
                $description !== '' ? $description : null,
                $creation['statut'] === STATUT_MASQUE ? STATUT_PUBLIE : $creation['statut'],
                $idCreation,
            ]);

        $pdo->commit();
    } catch (Throwable $erreur) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $erreur;
    }
    return true;
}
