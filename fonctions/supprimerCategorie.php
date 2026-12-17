<?php
/**
 * Supprime une catégorie. Les tutoriels qui l'utilisaient n'ont plus de catégorie
 * (leur auteur pourra en choisir une autre) et elle disparaît des thèmes favoris.
 * Renvoie false si la catégorie n'existe plus.
 */
function supprimerCategorie(PDO $pdo, int $idCategorie): bool
{
    $req = $pdo->prepare('SELECT nom FROM categorie WHERE idCategorie = ?');
    $req->execute([$idCategorie]);
    $nom = $req->fetchColumn();
    if ($nom === false) {
        return false;
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare('UPDATE creation SET categorie = NULL WHERE categorie = ?')->execute([$nom]);
        $pdo->prepare('DELETE FROM themefavori WHERE theme = ?')->execute([$nom]);
        $pdo->prepare('DELETE FROM categorie WHERE idCategorie = ?')->execute([$idCategorie]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    return true;
}
