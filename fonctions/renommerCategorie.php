<?php
/**
 * Renomme une catégorie, et reporte le nouveau nom sur les tutoriels
 * et les thèmes favoris qui l'utilisaient (ils stockent le nom en texte).
 * Renvoie false si la catégorie n'existe plus.
 */
function renommerCategorie(PDO $pdo, int $idCategorie, string $nouveauNom): bool
{
    $req = $pdo->prepare('SELECT nom FROM categorie WHERE idCategorie = ?');
    $req->execute([$idCategorie]);
    $ancienNom = $req->fetchColumn();
    if ($ancienNom === false) {
        return false;
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE categorie SET nom = ? WHERE idCategorie = ?')->execute([$nouveauNom, $idCategorie]);
        $pdo->prepare('UPDATE creation SET categorie = ? WHERE categorie = ?')->execute([$nouveauNom, $ancienNom]);
        $pdo->prepare('UPDATE themefavori SET theme = ? WHERE theme = ?')->execute([$nouveauNom, $ancienNom]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}
