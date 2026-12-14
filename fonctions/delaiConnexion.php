<?php
/**
 * Après 5 échecs de connexion, il faut attendre 60 secondes.
 * Renvoie le nombre de secondes à attendre (0 si on peut réessayer).
 */
function delaiConnexion(int $essaisMax = 5, int $attente = 60): int
{
    $echecs = $_SESSION['echecsConnexion'] ?? null;
    if (!$echecs || $echecs['nombre'] < $essaisMax) {
        return 0;
    }

    $restant = $echecs['dernier'] + $attente - time();
    if ($restant <= 0) {
        unset($_SESSION['echecsConnexion']); // délai écoulé : nouveaux essais
        return 0;
    }
    return $restant;
}
