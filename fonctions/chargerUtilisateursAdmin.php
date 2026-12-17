<?php
/**
 * Liste des comptes pour l'espace admin, avec recherche, filtres et pages.
 *
 * $recherche : texte cherché dans le pseudo ou l'e-mail
 * $role      : '' (tous), 'membre' ou ROLE_ADMIN
 * $suspendus : true pour ne voir que les comptes suspendus
 *
 * Renvoie ['lignes' => [...], 'total' => nombre de comptes correspondant aux filtres]
 */
function chargerUtilisateursAdmin(
    PDO $pdo,
    string $recherche,
    string $role,
    bool $suspendus,
    int $page,
    int $parPage = 50
): array {
    $conditions = [];
    $parametres = [];

    if ($recherche !== '') {
        $motif = '%' . addcslashes($recherche, '%_\\') . '%';
        $conditions[] = '(u.pseudo LIKE ? OR u.email LIKE ?)';
        array_push($parametres, $motif, $motif);
    }
    if ($role !== '') {
        $conditions[] = 'u.role = ?';
        $parametres[] = $role;
    }
    if ($suspendus) {
        $conditions[] = 'u.estSuspendu = 1';
    }
    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

    $req = $pdo->prepare("SELECT COUNT(*) FROM utilisateur u $where");
    $req->execute($parametres);
    $total = (int) $req->fetchColumn();

    $decalage = max(0, ($page - 1) * $parPage);
    $req = $pdo->prepare("
        SELECT u.idUtilisateur, u.pseudo, u.email, u.role, u.estSuspendu, u.dateInscription,
               (SELECT COUNT(*) FROM creation c WHERE c.idUtilisateur = u.idUtilisateur) AS nbTutoriels
        FROM utilisateur u
        $where
        ORDER BY u.dateInscription DESC, u.idUtilisateur DESC
        LIMIT " . (int) $parPage . ' OFFSET ' . (int) $decalage);
    $req->execute($parametres);

    return ['lignes' => $req->fetchAll(), 'total' => $total];
}
