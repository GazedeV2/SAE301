<?php
/**
 * Catégories avec le nombre de tutoriels qui les utilisent (espace admin).
 * Renvoie [['idCategorie' => 1, 'nom' => 'Maison', 'nbTutoriels' => 12], …]
 */
function chargerCategories(PDO $pdo): array
{
    return $pdo->query('
        SELECT cat.idCategorie, cat.nom,
               (SELECT COUNT(*) FROM creation c WHERE c.categorie = cat.nom) AS nbTutoriels
        FROM categorie cat
        ORDER BY cat.nom
    ')->fetchAll();
}
