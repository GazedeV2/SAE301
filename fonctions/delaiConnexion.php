<?php
/**
 * Nombre de secondes à attendre avant de pouvoir réessayer (0 si c'est permis).
 * Au-delà du nombre d'échecs permis pour une clé (compte ou IP) pendant FENETRE_ECHECS,
 * il faut attendre ATTENTE_APRES_ECHECS secondes après le dernier échec.
 *
 * $limites : voir limitesConnexion()
 */
function delaiConnexion(PDO $pdo, array $limites): int
{
    $depuis = date('Y-m-d H:i:s', time() - FENETRE_ECHECS);
    $req = $pdo->prepare('
        SELECT COUNT(*) AS nb, MAX(dateTentative) AS dernier
        FROM tentative_connexion
        WHERE cle = ? AND dateTentative >= ?
    ');

    $attente = 0;
    foreach ($limites as $cle => $essaisMax) {
        $req->execute([hash('sha256', $cle), $depuis]);
        $echecs = $req->fetch();

        if ($echecs['nb'] >= $essaisMax) {
            $attente = max($attente, strtotime($echecs['dernier']) + ATTENTE_APRES_ECHECS - time());
        }
    }
    return max(0, $attente);
}
