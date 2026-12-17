<?php
require_once __DIR__ . '/enregistrerDecision.php';
require_once __DIR__ . '/supprimerFichiers.php';

/**
 * Applique la décision d'un admin sur un tutoriel signalé :
 * - 'retablir'  : le tutoriel masqué est de nouveau publié ;
 * - 'ignorer'   : les signalements sont écartés, rien ne change ;
 * - 'modifier'  : nouveau titre / description, puis le tutoriel est publié ;
 * - 'supprimer' : le tutoriel et ses fichiers sont effacés.
 * Renvoie false si le tutoriel n'existe plus.
 */
function deciderSignalementCreation(
    PDO $pdo,
    int $idAdmin,
    int $idCreation,
    string $action,
    string $titre = '',
    string $description = ''
): bool {
    $req = $pdo->prepare('
        SELECT c.titre, c.statut, c.fichierNbt, u.pseudo
        FROM creation c JOIN utilisateur u ON u.idUtilisateur = c.idUtilisateur
        WHERE c.idCreation = ?
    ');
    $req->execute([$idCreation]);
    $creation = $req->fetch();
    if (!$creation) {
        return false;
    }

    $fichiers = [];
    $pdo->beginTransaction();
    try {
        enregistrerDecision($pdo, $idAdmin, $action, 'creation',
            $creation['titre'] . ' · par ' . $creation['pseudo'], 'idCreation', $idCreation);

        switch ($action) {
            case 'retablir':
                $pdo->prepare('UPDATE creation SET statut = ? WHERE idCreation = ? AND statut = ?')
                    ->execute([STATUT_PUBLIE, $idCreation, STATUT_MASQUE]);
                break;

            case 'modifier':
                $pdo->prepare('UPDATE creation SET titre = ?, description = ?, statut = ? WHERE idCreation = ?')
                    ->execute([$titre, $description ?: null,
                               $creation['statut'] === STATUT_MASQUE ? STATUT_PUBLIE : $creation['statut'],
                               $idCreation]);
                break;

            case 'supprimer':
                $req = $pdo->prepare('SELECT url FROM capture WHERE idCreation = ?');
                $req->execute([$idCreation]);
                $fichiers = array_merge([$creation['fichierNbt']], $req->fetchAll(PDO::FETCH_COLUMN));
                $pdo->prepare('DELETE FROM creation WHERE idCreation = ?')->execute([$idCreation]);
                break;

            // 'ignorer' : rien d'autre à faire
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    supprimerFichiers($fichiers); // après la validation, pour ne rien perdre en cas d'erreur
    return true;
}
