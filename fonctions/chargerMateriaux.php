<?php
require_once __DIR__ . '/infosBloc.php';

/**
 * Liste des blocs d'un tutoriel, du plus utilisé au moins utilisé.
 * Chaque ligne : nom, texture, tailleStack, quantite.
 * La taille de stack vient des données du jeu (infosBloc), toujours à jour.
 */
function chargerMateriaux(PDO $pdo, int $idCreation): array
{
    $req = $pdo->prepare('
        SELECT b.nom, b.texture, b.tailleStack, ct.quantite
        FROM contient ct
        JOIN bloc b ON b.idBloc = ct.idBloc
        WHERE ct.idCreation = ?
        ORDER BY ct.quantite DESC, b.nom ASC
    ');
    $req->execute([$idCreation]);

    return array_map(
        fn($bloc) => ['tailleStack' => infosBloc($bloc['nom'])['stack']] + $bloc,
        $req->fetchAll()
    );
}
