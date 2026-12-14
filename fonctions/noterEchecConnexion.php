<?php
/**
 * Compte les échecs de connexion de la session (voir delaiConnexion()).
 */
function noterEchecConnexion(): void
{
    $echecs = $_SESSION['echecsConnexion'] ?? ['nombre' => 0, 'dernier' => 0];
    $_SESSION['echecsConnexion'] = ['nombre' => $echecs['nombre'] + 1, 'dernier' => time()];
}
