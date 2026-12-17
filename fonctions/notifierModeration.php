<?php
/**
 * Ajoute une notification de modération au compte concerné.
 */
function notifierModeration(PDO $pdo, int $idUtilisateur, string $message, ?int $idCreation = null): void
{
    $requete = $pdo->prepare("
        INSERT INTO notification (type, message, idUtilisateur, idCreation)
        VALUES ('moderation', ?, ?, ?)
    ");
    $requete->execute([$message, $idUtilisateur, $idCreation]);
}
