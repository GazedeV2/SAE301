<?php
/**
 * Change l'adresse e-mail de l'utilisateur (déjà vérifiée : format et disponibilité).
 */
function mettreAJourEmail(PDO $pdo, int $idUtilisateur, string $email): void
{
    $pdo->prepare('UPDATE utilisateur SET email = ? WHERE idUtilisateur = ?')
        ->execute([$email, $idUtilisateur]);
}
