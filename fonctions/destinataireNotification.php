<?php
require_once __DIR__ . '/chargerPreferences.php';

/**
 * Auteur (idUtilisateur) et titre d'une création, à prévenir d'une activité sur celle-ci.
 * Renvoie null si l'auteur est celui qui agit ($idActeur), ou s'il a désactivé
 * les notifications dans « Personnaliser mon expérience ».
 */
function destinataireNotification(PDO $pdo, int $idCreation, ?int $idActeur): ?array
{
    $req = $pdo->prepare('SELECT idUtilisateur, titre FROM creation WHERE idCreation = ?');
    $req->execute([$idCreation]);
    $creation = $req->fetch();

    if (!$creation || (int) $creation['idUtilisateur'] === $idActeur) {
        return null;
    }
    $preferences = chargerPreferences($pdo, (int) $creation['idUtilisateur']);
    return $preferences['notificationsActives'] ? $creation : null;
}
