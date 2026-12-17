<?php
/**
 * Thèmes favoris de l'utilisateur (servent aux recommandations de la page tutoriels).
 */
function chargerThemesFavoris(PDO $pdo, int $idUtilisateur): array
{
    $req = $pdo->prepare('SELECT theme FROM themefavori WHERE idUtilisateur = ? ORDER BY theme');
    $req->execute([$idUtilisateur]);
    return $req->fetchAll(PDO::FETCH_COLUMN);
}
