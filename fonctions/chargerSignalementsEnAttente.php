<?php
/**
 * Charge les signalements en attente regroupés par création ou utilisateur.
 */
function chargerSignalementsEnAttente(PDO $pdo): array
{
    $requete = $pdo->prepare('
        SELECT s.idSignalement, s.motif,
               c.idCreation, c.titre, c.description, c.statut,
               createur.pseudo AS pseudoCreateur,
               u.idUtilisateur AS idUtilisateurSignale, u.pseudo AS pseudoSignale,
               u.estSuspendu, u.role AS roleSignale
        FROM signalement s
        LEFT JOIN creation c ON c.idCreation = s.idCreation
        LEFT JOIN utilisateur createur ON createur.idUtilisateur = c.idUtilisateur
        LEFT JOIN utilisateur u ON u.idUtilisateur = s.idUtilisateurSignale
        WHERE s.etat = ?
    ');
    $requete->execute([ETAT_SIGNALEMENT_ATTENTE]);

    $groupes = [];
    foreach ($requete->fetchAll() as $ligne) {
        if ($ligne['idCreation'] !== null) {
            if ($ligne['titre'] === null || $ligne['pseudoCreateur'] === null) {
                continue;
            }

            $idCible = (int) $ligne['idCreation'];
            $cle = 'creation-' . $idCible;
            if (!isset($groupes[$cle])) {
                $etat = (string) $ligne['statut'];
                $groupes[$cle] = [
                    'typeCible' => 'creation',
                    'idCible' => $idCible,
                    'nom' => $ligne['titre'] . ' · par ' . $ligne['pseudoCreateur'],
                    'contenu' => $ligne['titre'],
                    'typeLibelle' => 'Construction',
                    'etat' => $etat,
                    'etatLibelle' => $etat === STATUT_MASQUE
                        ? 'Masqué'
                        : ($etat === STATUT_BROUILLON ? 'Brouillon' : 'Visible'),
                    'nbSignalements' => 0,
                    'raisons' => [],
                    'estSuspendu' => false,
                    'estAdmin' => false,
                ];
            }
        } elseif ($ligne['idUtilisateurSignale'] !== null) {
            if ($ligne['pseudoSignale'] === null) {
                continue;
            }

            $idCible = (int) $ligne['idUtilisateurSignale'];
            $cle = 'utilisateur-' . $idCible;
            if (!isset($groupes[$cle])) {
                $estSuspendu = (bool) $ligne['estSuspendu'];
                $groupes[$cle] = [
                    'typeCible' => 'utilisateur',
                    'idCible' => $idCible,
                    'nom' => 'Pseudo « ' . $ligne['pseudoSignale'] . ' »',
                    'contenu' => $ligne['pseudoSignale'],
                    'typeLibelle' => 'Utilisateur',
                    'etat' => $estSuspendu ? 'suspendu' : 'visible',
                    'etatLibelle' => $estSuspendu ? 'Suspendu' : 'Visible',
                    'nbSignalements' => 0,
                    'raisons' => [],
                    'estSuspendu' => $estSuspendu,
                    'estAdmin' => $ligne['roleSignale'] === ROLE_ADMIN,
                ];
            }
        } else {
            continue;
        }

        $groupes[$cle]['nbSignalements']++;
        $raison = (string) $ligne['motif'];
        if (!in_array($raison, $groupes[$cle]['raisons'], true)) {
            $groupes[$cle]['raisons'][] = $raison;
        }
    }

    foreach ($groupes as &$groupe) {
        $groupe['raisonsTexte'] = implode(', ', $groupe['raisons']);
        unset($groupe['raisons']);
    }
    unset($groupe);

    $groupes = array_values($groupes);
    usort($groupes, static function (array $a, array $b): int {
        return $b['nbSignalements'] <=> $a['nbSignalements']
            ?: strcmp($a['nom'], $b['nom']);
    });

    return $groupes;
}
