<?php
/**
 * Vérifie le nom d'une catégorie. Renvoie un message d'erreur, ou null si c'est bon.
 * $idIgnore : catégorie en cours de renommage (elle peut garder son nom).
 */
function validerNomCategorie(PDO $pdo, string $nom, ?int $idIgnore = null): ?string
{
    if ($nom === '' || mb_strlen($nom) > 80) {
        return 'Le nom doit faire entre 1 et 80 caractères.';
    }
    $req = $pdo->prepare('SELECT idCategorie FROM categorie WHERE nom = ?');
    $req->execute([$nom]);
    $existante = $req->fetchColumn();

    if ($existante !== false && (int) $existante !== $idIgnore) {
        return 'Cette catégorie existe déjà.';
    }
    return null;
}
