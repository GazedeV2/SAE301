<?php
/**
 * Adresse appelée par js/notifications.js à l'ouverture de la fenêtre des notifications :
 * marque toutes les notifications de l'utilisateur comme lues.
 * Requête POST avec le champ « jeton ». Réponse JSON : {"ok": true}
 */
require_once __DIR__ . '/../fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/../fonctions/marquerNotificationsLues.php';

header('Content-Type: application/json; charset=utf-8');

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $idUtilisateur === null || !verifierJetonCsrf($_POST['jeton'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false]);
    exit;
}

marquerNotificationsLues($pdo, $idUtilisateur);
echo json_encode(['ok' => true]);
