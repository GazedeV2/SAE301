<?php
/**
 * Ajoute une catégorie (nom déjà vérifié par validerNomCategorie).
 */
function ajouterCategorie(PDO $pdo, string $nom): void
{
    $pdo->prepare('INSERT INTO categorie (nom) VALUES (?)')->execute([$nom]);
}
