<?php
/**
 * Captures d'un tutoriel, la miniature en premier.
 */
function chargerCaptures(PDO $pdo, int $idCreation): array
{
    $req = $pdo->prepare('
        SELECT url, texteAlt, vue
        FROM capture
        WHERE idCreation = ?
        ORDER BY idCapture ASC
    ');
    $req->execute([$idCreation]);
    return $req->fetchAll();
}
