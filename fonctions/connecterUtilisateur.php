<?php
/**
 * Ouvre la session de l'utilisateur.
 * Un nouvel identifiant de session est créé pour éviter qu'un identifiant
 * connu à l'avance (fixation de session) donne accès au compte.
 */
function connecterUtilisateur(int $idUtilisateur, string $pseudo): void
{
    session_regenerate_id(true);
    $_SESSION['idUtilisateur'] = $idUtilisateur;
    $_SESSION['pseudo'] = $pseudo;
    unset($_SESSION['derniereActiviteAdmin']); // nouvelle connexion : le délai admin repart de zéro
}
