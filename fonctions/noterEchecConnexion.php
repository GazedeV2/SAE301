<?php
/**
 * Enregistre un échec de connexion pour chaque clé (compte et IP).
 * Seule l'empreinte SHA-256 de la clé est stockée, jamais l'e-mail ou l'IP en clair.
 * Au passage, les échecs de plus d'un jour sont effacés.
 *
 * $limites : voir limitesConnexion()
 */
function noterEchecConnexion(PDO $pdo, array $limites): void
{
    $req = $pdo->prepare('INSERT INTO tentative_connexion (cle, dateTentative) VALUES (?, ?)');
    foreach (array_keys($limites) as $cle) {
        $req->execute([hash('sha256', $cle), date('Y-m-d H:i:s')]);
    }

    $pdo->prepare('DELETE FROM tentative_connexion WHERE dateTentative < ?')
        ->execute([date('Y-m-d H:i:s', time() - 86400)]);
}
