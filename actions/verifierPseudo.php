<?php
/**
 * Petite adresse appelée par js/connexion.js pendant la saisie du pseudo.
 * Exemple : actions/verifierPseudo.php?pseudo=Steve
 * Réponse JSON : {"valide": true, "disponible": false}
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../fonctions/estPseudoValide.php';
require_once __DIR__ . '/../fonctions/pseudoDisponible.php';

header('Content-Type: application/json; charset=utf-8');

$pseudo = trim((string) ($_GET['pseudo'] ?? ''));
$valide = estPseudoValide($pseudo);

echo json_encode([
    'valide'     => $valide,
    'disponible' => $valide && pseudoDisponible($pdo, $pseudo),
]);
