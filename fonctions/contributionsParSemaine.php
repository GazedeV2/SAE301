<?php
/**
 * Nombre de tutoriels publiés pour chacune des dernières semaines (semaine en cours comprise).
 * Renvoie une liste du plus ancien au plus récent :
 * [['numero' => 43, 'lundi' => '2026-10-19', 'nombre' => 5], …]
 */
function contributionsParSemaine(PDO $pdo, int $nbSemaines = 8): array
{
    // Lundi de la semaine la plus ancienne affichée
    $lundi = new DateTimeImmutable('monday this week');
    $depart = $lundi->modify('-' . ($nbSemaines - 1) . ' weeks');

    // Une case par semaine, clé « année-semaine » (norme ISO : semaines du lundi au dimanche)
    $semaines = [];
    for ($i = 0; $i < $nbSemaines; $i++) {
        $jour = $depart->modify("+$i weeks");
        $semaines[$jour->format('o-W')] = [
            'numero' => (int) $jour->format('W'),
            'lundi'  => $jour->format('Y-m-d'),
            'nombre' => 0,
        ];
    }

    $req = $pdo->prepare('SELECT dateCreation FROM creation WHERE statut = ? AND dateCreation >= ?');
    $req->execute([STATUT_PUBLIE, $depart->format('Y-m-d 00:00:00')]);

    foreach ($req->fetchAll(PDO::FETCH_COLUMN) as $date) {
        $cle = (new DateTimeImmutable($date))->format('o-W');
        if (isset($semaines[$cle])) {
            $semaines[$cle]['nombre']++;
        }
    }
    return array_values($semaines);
}
