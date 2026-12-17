<?php
/**
 * Signalements en attente, regroupés par contenu signalé (un tutoriel ou un utilisateur).
 * Les contenus masqués viennent en premier, puis les plus signalés.
 *
 * Chaque élément : typeCible ('creation' | 'utilisateur'), id, nom, auteur, statut,
 * titre / description (tutoriel), estSuspendu / estAdmin (utilisateur), signalements (liste détaillée).
 */
function chargerSignalementsATraiter(PDO $pdo): array
{
    $req = $pdo->prepare('
        SELECT s.idSignalement, s.motif, s.dateSignalement,
               auteur.pseudo  AS signalePar,
               c.idCreation, c.titre, c.description, c.statut, createur.pseudo AS createur,
               u.idUtilisateur AS idSignale, u.pseudo AS pseudoSignale, u.estSuspendu, u.role AS roleSignale
        FROM signalement s
        JOIN utilisateur auteur        ON auteur.idUtilisateur = s.idUtilisateur
        LEFT JOIN creation c           ON c.idCreation = s.idCreation
        LEFT JOIN utilisateur createur ON createur.idUtilisateur = c.idUtilisateur
        LEFT JOIN utilisateur u        ON u.idUtilisateur = s.idUtilisateurSignale
        WHERE s.etat = ?
        ORDER BY s.dateSignalement DESC, s.idSignalement DESC
    ');
    $req->execute([ETAT_SIGNALEMENT_ATTENTE]);

    $groupes = [];
    foreach ($req->fetchAll() as $s) {
        if ($s['idCreation'] !== null) {
            $cle = 'creation-' . $s['idCreation'];
            $groupes[$cle] ??= [
                'typeCible'   => 'creation',
                'id'          => (int) $s['idCreation'],
                'nom'         => $s['titre'] . ' · par ' . $s['createur'],
                'titre'       => $s['titre'],
                'description' => $s['description'],
                'statut'      => $s['statut'],
                'masque'      => $s['statut'] === STATUT_MASQUE,
                'signalements' => [],
            ];
        } elseif ($s['idSignale'] !== null) {
            $cle = 'utilisateur-' . $s['idSignale'];
            $groupes[$cle] ??= [
                'typeCible'   => 'utilisateur',
                'id'          => (int) $s['idSignale'],
                'nom'         => 'Pseudo « ' . $s['pseudoSignale'] . ' »',
                'estSuspendu' => (bool) $s['estSuspendu'],
                'estAdmin'    => $s['roleSignale'] === ROLE_ADMIN, // un admin ne peut pas être suspendu ici
                'masque'      => false,
                'signalements' => [],
            ];
        } else {
            continue; // signalement sans cible (ne devrait pas arriver)
        }
        $groupes[$cle]['signalements'][] = [
            'motif'      => $s['motif'],
            'date'       => $s['dateSignalement'],
            'signalePar' => $s['signalePar'],
        ];
    }

    $groupes = array_values($groupes);
    usort($groupes, fn($a, $b) =>
        [$b['masque'], count($b['signalements'])] <=> [$a['masque'], count($a['signalements'])]);
    return $groupes;
}
