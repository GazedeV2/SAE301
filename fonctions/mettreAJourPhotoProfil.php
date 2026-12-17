<?php
/**
 * Enregistre la nouvelle image de profil (ou null pour la retirer).
 * Renvoie le chemin de l'ancienne image, à supprimer du disque (ou null).
 */
function mettreAJourPhotoProfil(PDO $pdo, int $idUtilisateur, ?string $chemin): ?string
{
    $req = $pdo->prepare('SELECT photoProfil FROM utilisateur WHERE idUtilisateur = ?');
    $req->execute([$idUtilisateur]);
    $ancienne = $req->fetchColumn() ?: null;

    $pdo->prepare('UPDATE utilisateur SET photoProfil = ? WHERE idUtilisateur = ?')
        ->execute([$chemin, $idUtilisateur]);

    return $ancienne;
}
