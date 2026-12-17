<?php
/**
 * Catégories les plus consultées : part des visites (en %) de chaque catégorie.
 * Renvoie [['categorie' => 'Maison', 'nbVisites' => 120, 'pourcentage' => 34], …]
 */
function categoriesPlusConsultees(PDO $pdo, int $limite = 4): array
{
    $total = (int) $pdo->query('SELECT COUNT(*) FROM visite')->fetchColumn();
    if ($total === 0) {
        return [];
    }

    $req = $pdo->query('
        SELECT c.categorie, COUNT(*) AS nbVisites
        FROM visite v
        JOIN creation c ON c.idCreation = v.idCreation
        WHERE c.categorie IS NOT NULL
        GROUP BY c.categorie
        ORDER BY nbVisites DESC
        LIMIT ' . (int) $limite);

    return array_map(fn($ligne) => $ligne + [
        'pourcentage' => (int) round($ligne['nbVisites'] / $total * 100),
    ], $req->fetchAll());
}
