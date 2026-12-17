<?php
require_once __DIR__ . '/enregistrerBlocs.php';
require_once __DIR__ . '/enregistrerCaptures.php';

/**
 * Met à jour une création existante de l'utilisateur, en une seule transaction.
 *
 * $creation : colonnes modifiables de la table `creation`
 * $blocs    : nouvelle liste [nom => quantité], ou null pour garder l'ancienne
 *             (quand aucun nouveau fichier .nbt n'a été déposé)
 * $captures : liste COMPLÈTE et ordonnée des captures à garder (miniature en premier) ;
 *             elle remplace l'ancienne liste.
 */
function mettreAJourCreation(
    PDO $pdo,
    int $idCreation,
    int $idUtilisateur,
    array $creation,
    ?array $blocs,
    array $captures
): void {
    $pdo->beginTransaction();

    try {
        $req = $pdo->prepare('
            UPDATE creation
            SET titre = ?, description = ?, fichierNbt = ?, categorie = ?, dimension = ?,
                difficulte = ?, taille = ?, tempsEstime = ?, lienVideo = ?, statut = ?
            WHERE idCreation = ? AND idUtilisateur = ?
        ');
        $req->execute([
            $creation['titre'],
            $creation['description'],
            $creation['fichierNbt'],
            $creation['categorie'],
            $creation['dimension'],
            $creation['difficulte'],
            $creation['taille'],
            $creation['tempsEstime'],
            $creation['lienVideo'],
            $creation['statut'],
            $idCreation,
            $idUtilisateur,
        ]);

        if ($blocs !== null) {
            $pdo->prepare('DELETE FROM contient WHERE idCreation = ?')->execute([$idCreation]);
            enregistrerBlocs($pdo, $idCreation, $blocs);
        }

        // On réécrit toutes les captures pour garder la miniature en premier
        $pdo->prepare('DELETE FROM capture WHERE idCreation = ?')->execute([$idCreation]);
        enregistrerCaptures($pdo, $idCreation, $captures);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
