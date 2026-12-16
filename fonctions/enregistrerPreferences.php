<?php
/**
 * Enregistre les préférences d'un utilisateur :
 * met à jour sa ligne de la table `preference`, ou la crée si elle n'existe pas.
 *
 * $preferences : toutes les colonnes de `preference` sauf idUtilisateur
 */
function enregistrerPreferences(PDO $pdo, int $idUtilisateur, array $preferences): void
{
    $colonnes = [
        'niveau', 'reduireAnimations', 'tailleTexte', 'contrasteEleve', 'policeDyslexie',
        'modeNuit', 'langue', 'economieDonnees', 'notificationsActives', 'cookies', 'profilVisible',
    ];
    $valeurs = array_map(fn($colonne) => $preferences[$colonne], $colonnes);

    $pdo->beginTransaction();
    try {
        $req = $pdo->prepare('SELECT 1 FROM preference WHERE idUtilisateur = ?');
        $req->execute([$idUtilisateur]);

        if ($req->fetchColumn()) {
            $affectations = implode(', ', array_map(fn($c) => "$c = ?", $colonnes));
            $pdo->prepare("UPDATE preference SET $affectations WHERE idUtilisateur = ?")
                ->execute([...$valeurs, $idUtilisateur]);
        } else {
            $marques = implode(', ', array_fill(0, count($colonnes) + 1, '?'));
            $pdo->prepare('INSERT INTO preference (idUtilisateur, ' . implode(', ', $colonnes) . ") VALUES ($marques)")
                ->execute([$idUtilisateur, ...$valeurs]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
