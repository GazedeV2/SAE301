<?php
/**
 * Remplace les thèmes favoris de l'utilisateur par ceux de la liste.
 */
function enregistrerThemesFavoris(PDO $pdo, int $idUtilisateur, array $themes): void
{
    $pdo->beginTransaction();
    try {
        $pdo->prepare('DELETE FROM themefavori WHERE idUtilisateur = ?')->execute([$idUtilisateur]);

        $req = $pdo->prepare('INSERT INTO themefavori (idUtilisateur, theme) VALUES (?, ?)');
        foreach (array_unique($themes) as $theme) {
            $req->execute([$idUtilisateur, $theme]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
