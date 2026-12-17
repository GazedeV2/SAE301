<?php
/**
 * Enregistre les captures d'une création, dans l'ordre donné.
 * La première de la liste doit être la miniature : c'est elle qui sert d'aperçu.
 * À appeler à l'intérieur d'une transaction.
 *
 * $captures : liste de ['url' => ..., 'texteAlt' => ..., 'vue' => ...]
 */
function enregistrerCaptures(PDO $pdo, int $idCreation, array $captures): void
{
    $req = $pdo->prepare(
        'INSERT INTO capture (url, texteAlt, vue, idCreation) VALUES (?, ?, ?, ?)'
    );
    foreach ($captures as $capture) {
        $req->execute([$capture['url'], $capture['texteAlt'], $capture['vue'], $idCreation]);
    }
}
