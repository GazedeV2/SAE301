<?php
/**
 * Change le pseudo de l'utilisateur (déjà vérifié : règle et disponibilité).
 */
function mettreAJourPseudo(PDO $pdo, int $idUtilisateur, string $pseudo): void
{
    $pdo->prepare('UPDATE utilisateur SET pseudo = ? WHERE idUtilisateur = ?')
        ->execute([$pseudo, $idUtilisateur]);
}
