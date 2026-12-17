<?php
/**
 * Dernières décisions de modération, les plus récentes d'abord.
 */
function chargerHistoriqueDecisions(PDO $pdo, int $limite = 100): array
{
    $req = $pdo->query('
        SELECT d.*, u.pseudo AS admin
        FROM decision d
        LEFT JOIN utilisateur u ON u.idUtilisateur = d.idAdmin
        ORDER BY d.dateDecision DESC, d.idDecision DESC
        LIMIT ' . (int) $limite);
    return $req->fetchAll();
}
