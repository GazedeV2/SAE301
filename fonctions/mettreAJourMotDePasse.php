<?php
/**
 * Change le mot de passe : seule son empreinte (password_hash) est enregistrée.
 */
function mettreAJourMotDePasse(PDO $pdo, int $idUtilisateur, string $motDePasse): void
{
    $pdo->prepare('UPDATE utilisateur SET mdp = ? WHERE idUtilisateur = ?')
        ->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $idUtilisateur]);
}
