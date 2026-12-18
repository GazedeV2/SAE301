<?php
require_once __DIR__ . '/supprimerCreation.php';
require_once __DIR__ . '/notifierModeration.php';

/**
 * Suppression par un admin (page « Tutoriels ») : preset officiel ou tutoriel de la communauté,
 * avec ses fichiers. L'auteur d'un tutoriel de la communauté est prévenu par une notification.
 * Renvoie false si la création n'existe plus.
 */
function supprimerTutorielAdmin(PDO $pdo, int $idCreation, int $idAdmin): bool
{
    $req = $pdo->prepare('SELECT idUtilisateur, titre, estPreset FROM creation WHERE idCreation = ?');
    $req->execute([$idCreation]);
    $creation = $req->fetch();

    if (!$creation || !supprimerCreation($pdo, $idCreation, (int) $creation['idUtilisateur'])) {
        return false;
    }
    if (!$creation['estPreset'] && (int) $creation['idUtilisateur'] !== $idAdmin) {
        notifierModeration($pdo, (int) $creation['idUtilisateur'],
            'Ta création « ' . $creation['titre'] . ' » a été supprimée par un administrateur.');
    }
    return true;
}
