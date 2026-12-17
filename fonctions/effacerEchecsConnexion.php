<?php
/**
 * Après une connexion réussie, efface les échecs du compte
 * (ceux de l'adresse IP restent : ils peuvent viser d'autres comptes).
 *
 * $limites : voir limitesConnexion()
 */
function effacerEchecsConnexion(PDO $pdo, array $limites): void
{
    $cleCompte = array_key_first($limites);
    $pdo->prepare('DELETE FROM tentative_connexion WHERE cle = ?')->execute([hash('sha256', $cleCompte)]);
}
