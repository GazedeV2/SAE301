<?php
require_once __DIR__ . '/infosBloc.php';

/**
 * Enregistre la liste des blocs d'une création (tables bloc et contient).
 * À appeler à l'intérieur d'une transaction.
 *
 * $blocs : [nom du bloc => quantité]
 */
function enregistrerBlocs(PDO $pdo, int $idCreation, array $blocs): void
{
    if (!$blocs) {
        return; // brouillon sans fichier analysé : rien à enregistrer
    }

    // Ajoute le bloc (avec sa taille de stack officielle) s'il n'existe pas encore ;
    // dans les deux cas, LAST_INSERT_ID() renvoie son identifiant.
    $reqBloc = $pdo->prepare('
        INSERT INTO bloc (nom, tailleStack) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE idBloc = LAST_INSERT_ID(idBloc), tailleStack = VALUES(tailleStack)
    ');
    $reqContient = $pdo->prepare(
        'INSERT INTO contient (idCreation, idBloc, quantite) VALUES (?, ?, ?)'
    );

    foreach ($blocs as $nom => $quantite) {
        $reqBloc->execute([$nom, infosBloc($nom)['stack']]);
        $reqContient->execute([$idCreation, (int) $pdo->lastInsertId(), $quantite]);
    }
}
