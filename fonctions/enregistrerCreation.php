<?php
require_once __DIR__ . '/enregistrerBlocs.php';
require_once __DIR__ . '/enregistrerCaptures.php';

/**
 * Enregistre une nouvelle création, ses blocs et ses captures en une seule transaction.
 *
 * $creation : colonnes de la table `creation` (estPreset facultatif, 0 par défaut)
 * $blocs    : [nom du bloc => quantité]
 * $captures : liste de ['url' => ..., 'texteAlt' => ..., 'vue' => ...], miniature en premier
 *
 * Renvoie l'identifiant de la nouvelle création.
 */
function enregistrerCreation(PDO $pdo, array $creation, array $blocs, array $captures): int
{
    $pdo->beginTransaction();

    try {
        $req = $pdo->prepare('
            INSERT INTO creation
                (titre, description, fichierNbt, categorie, dimension, difficulte,
                 taille, tempsEstime, lienVideo, estPreset, statut, idUtilisateur)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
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
            (int) ($creation['estPreset'] ?? 0),
            $creation['statut'],
            $creation['idUtilisateur'],
        ]);
        $idCreation = (int) $pdo->lastInsertId();

        enregistrerBlocs($pdo, $idCreation, $blocs);
        enregistrerCaptures($pdo, $idCreation, $captures);

        $pdo->commit();
        return $idCreation;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
