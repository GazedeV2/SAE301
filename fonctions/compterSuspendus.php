<?php
/**
 * Nombre de comptes suspendus.
 */
function compterSuspendus(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM utilisateur WHERE estSuspendu = 1')->fetchColumn();
}
