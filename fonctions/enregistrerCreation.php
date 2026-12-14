<?php
/**
 * Enregistre une création, ses blocs et ses captures en une seule transaction.
 *
 * $creation : colonnes de la table `creation`
 * $blocs    : [nom du bloc => quantité]
 * $captures : liste de ['url' => ..., 'texteAlt' => ..., 'vue' => ...]
 *             (la miniature en premier : c'est elle qui sert d'aperçu)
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
                 taille, tempsEstime, lienVideo, statut, idUtilisateur)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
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
            $creation['idUtilisateur'],
        ]);
        $idCreation = (int) $pdo->lastInsertId();

        if ($blocs) {
            // Ajoute le bloc s'il n'existe pas encore ; dans les deux cas,
            // LAST_INSERT_ID() renvoie son identifiant.
            $reqBloc = $pdo->prepare('
                INSERT INTO bloc (nom) VALUES (?)
                ON DUPLICATE KEY UPDATE idBloc = LAST_INSERT_ID(idBloc)
            ');
            $reqContient = $pdo->prepare(
                'INSERT INTO contient (idCreation, idBloc, quantite) VALUES (?, ?, ?)'
            );
            foreach ($blocs as $nom => $quantite) {
                $reqBloc->execute([$nom]);
                $reqContient->execute([$idCreation, (int) $pdo->lastInsertId(), $quantite]);
            }
        }

        $reqCapture = $pdo->prepare(
            'INSERT INTO capture (url, texteAlt, vue, idCreation) VALUES (?, ?, ?, ?)'
        );
        foreach ($captures as $capture) {
            $reqCapture->execute([$capture['url'], $capture['texteAlt'], $capture['vue'], $idCreation]);
        }

        $pdo->commit();
        return $idCreation;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
