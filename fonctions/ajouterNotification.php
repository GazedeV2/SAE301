<?php
/**
 * Ajoute une notification au compte d'un utilisateur, liée à une création.
 * (type : 'aime', 'favori', 'vues' — voir titreNotification.php)
 */
function ajouterNotification(PDO $pdo, string $type, string $message, int $idUtilisateur, int $idCreation): void
{
    $pdo->prepare('INSERT INTO notification (type, message, idUtilisateur, idCreation) VALUES (?, ?, ?, ?)')
        ->execute([$type, $message, $idUtilisateur, $idCreation]);
}
