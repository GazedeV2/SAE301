<?php
require_once __DIR__ . '/aDejaSignale.php';
require_once __DIR__ . '/masquerSiTropDeSignalements.php';

/**
 * Enregistre le signalement d'un tutoriel (fenêtre « Signaler » de tuto3D.php).
 * $motif doit faire partie de MOTIFS_SIGNALEMENT ; la précision est obligatoire pour « Autre ».
 * À SEUIL_MASQUAGE signalements, le tutoriel est masqué en attendant un admin.
 * Renvoie 'envoye', 'deja' (déjà signalé par ce membre) ou 'erreur' (motif invalide).
 */
function signalerTutoriel(PDO $pdo, int $idUtilisateur, int $idCreation, string $motif, string $precision): string
{
    $motif     = trim($motif);
    $precision = trim($precision);

    if (!in_array($motif, MOTIFS_SIGNALEMENT, true)
        || mb_strlen($precision) > 500
        || ($motif === 'Autre' && $precision === '')) {
        return 'erreur';
    }
    if (aDejaSignale($pdo, $idUtilisateur, $idCreation)) {
        return 'deja';
    }

    // Le motif et la précision sont gardés ensemble (colonne `motif`, lue par l'admin)
    $texte = $precision === '' ? $motif : $motif . ' : ' . $precision;
    $req = $pdo->prepare('INSERT INTO signalement (type, motif, idUtilisateur, idCreation) VALUES (?, ?, ?, ?)');
    $req->execute(['creation', $texte, $idUtilisateur, $idCreation]);

    masquerSiTropDeSignalements($pdo, $idCreation);
    return 'envoye';
}
