<?php
/**
 * Noms des catégories, par ordre alphabétique (listes des formulaires).
 */
function chargerNomsCategories(PDO $pdo): array
{
    return $pdo->query('SELECT nom FROM categorie ORDER BY nom')->fetchAll(PDO::FETCH_COLUMN);
}
