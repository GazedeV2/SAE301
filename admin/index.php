<?php
/**
 * Espace admin : tableau de bord.
 */
require_once __DIR__ . '/../fonctions/demarrerSession.php';
require_once __DIR__ . '/../fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../constantes.php';
require_once __DIR__ . '/../fonctions/chargerPreferences.php';
require_once __DIR__ . '/../fonctions/attributsPreferences.php';

require_once __DIR__ . '/../fonctions/e.php';
require_once __DIR__ . '/../fonctions/exigerAdmin.php';
require_once __DIR__ . '/../fonctions/afficherMenuAdmin.php';
require_once __DIR__ . '/../fonctions/afficherEnTete.php';
require_once __DIR__ . '/../fonctions/compterVisites.php';
require_once __DIR__ . '/../fonctions/compterContributions.php';
require_once __DIR__ . '/../fonctions/compterSignalementsEnAttente.php';
require_once __DIR__ . '/../fonctions/compterMembres.php';
require_once __DIR__ . '/../fonctions/formaterEvolution.php';
require_once __DIR__ . '/../fonctions/contributionsParSemaine.php';
require_once __DIR__ . '/../fonctions/creationsPlusVisitees.php';
require_once __DIR__ . '/../fonctions/creationsPlusAimees.php';
require_once __DIR__ . '/../fonctions/categoriesPlusConsultees.php';

$idUtilisateur = exigerAdmin($pdo);

/* =========================================================
   Périodes : les 7 derniers jours, et les 7 jours d'avant
   ========================================================= */
$maintenant = new DateTimeImmutable();
$format = 'Y-m-d H:i:s';
$finPeriode       = $maintenant->format($format);
$debutPeriode     = $maintenant->modify('-7 days')->format($format);
$debutPrecedente  = $maintenant->modify('-14 days')->format($format);

/* =========================================================
   Chiffres clés
   ========================================================= */
$visites          = compterVisites($pdo, $debutPeriode, $finPeriode);
$visitesAvant     = compterVisites($pdo, $debutPrecedente, $debutPeriode);
$evolutionVisites = formaterEvolution($visites, $visitesAvant);

$contributions    = compterContributions($pdo, $debutPeriode, $finPeriode);
$signalements     = compterSignalementsEnAttente($pdo);
$membres          = compterMembres($pdo);
$nouveauxMembres  = compterMembres($pdo, $debutPeriode);

/* =========================================================
   Graphiques et classements
   ========================================================= */
$semaines      = contributionsParSemaine($pdo, 8);
$maxSemaine    = max([1, ...array_column($semaines, 'nombre')]);
$plusVisitees  = creationsPlusVisitees($pdo, 4);
$plusAimees    = creationsPlusAimees($pdo, 3);
$categories    = categoriesPlusConsultees($pdo, 4);
$maxCategorie  = max([1, ...array_column($categories, 'pourcentage')]);

$preferences = chargerPreferences($pdo, $idUtilisateur);
$nombre = fn(int $n) => number_format($n, 0, ',', ' ');
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tableau de bord – Espace admin</title>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css', '../')) ?>">
    </head>
    <body class="admin">
        <?php afficherEnTete($pdo, $idUtilisateur, '../'); ?>

<div class="admin__disposition">
  <?php afficherMenuAdmin('index.php', $signalements); ?>

  <main id="contenu" class="admin__contenu tableau-de-bord">
    <h1 class="admin__titre">Tableau de bord</h1>
    <p class="admin__sous-titre">
      Vue d'ensemble du site · 7 derniers jours (depuis le <?= $maintenant->modify('-7 days')->format('d/m/Y') ?>)
    </p>

    <!-- ===== Chiffres clés ===== -->
    <section class="chiffres" aria-label="Chiffres clés">
      <article class="chiffre">
        <h2 class="chiffre__titre">Visites cette semaine</h2>
        <p class="chiffre__valeur"><?= $nombre($visites) ?></p>
        <p class="chiffre__detail">
          <?= $evolutionVisites ? e($evolutionVisites) . ' vs semaine dernière' : 'Pas de comparaison possible' ?>
        </p>
      </article>

      <article class="chiffre">
        <h2 class="chiffre__titre">Contributions cette semaine</h2>
        <p class="chiffre__valeur"><?= $nombre($contributions) ?></p>
        <p class="chiffre__detail">tutoriel<?= $contributions > 1 ? 's' : '' ?> publié<?= $contributions > 1 ? 's' : '' ?></p>
      </article>

      <article class="chiffre<?= $signalements > 0 ? ' chiffre--alerte' : '' ?>">
        <h2 class="chiffre__titre">Signalements à traiter</h2>
        <p class="chiffre__valeur"><?= $nombre($signalements) ?></p>
        <p class="chiffre__detail">
          <?php if ($signalements > 0): ?>
            <a href="signalements.php">Voir les signalements →</a>
          <?php else: ?>
            Rien à traiter
          <?php endif; ?>
        </p>
      </article>

      <article class="chiffre">
        <h2 class="chiffre__titre">Membres inscrits</h2>
        <p class="chiffre__valeur"><?= $nombre($membres) ?></p>
        <p class="chiffre__detail">+<?= $nombre($nouveauxMembres) ?> cette semaine</p>
      </article>
    </section>

    <div class="tableau-de-bord__grille">

      <!-- ===== Contributions par semaine (histogramme en HTML/CSS) ===== -->
      <section class="bloc-admin" aria-labelledby="titreContributions">
        <h2 class="bloc-admin__titre" id="titreContributions">Contributions par semaine</h2>
        <ol class="histogramme">
          <?php foreach ($semaines as $i => $semaine):
              $derniere = $i === count($semaines) - 1; ?>
            <li class="histogramme__colonne<?= $derniere ? ' histogramme__colonne--actuelle' : '' ?>">
              <span class="histogramme__valeur" aria-hidden="true"><?= $semaine['nombre'] ?></span>
              <span class="histogramme__barre" style="--hauteur: <?= round($semaine['nombre'] / $maxSemaine * 100) ?>%"></span>
              <span class="histogramme__label" aria-hidden="true">S<?= $semaine['numero'] ?></span>
              <span class="sr-only">
                Semaine <?= $semaine['numero'] ?><?= $derniere ? ' (en cours)' : '' ?> :
                <?= $semaine['nombre'] ?> tutoriel<?= $semaine['nombre'] > 1 ? 's' : '' ?>
              </span>
            </li>
          <?php endforeach; ?>
        </ol>
      </section>

      <!-- ===== Lieux les plus visités ===== -->
      <section class="bloc-admin" aria-labelledby="titreVisites">
        <h2 class="bloc-admin__titre" id="titreVisites">Lieux les plus visités</h2>
        <?php if ($plusVisitees): ?>
          <ol class="classement">
            <?php foreach ($plusVisitees as $c): ?>
              <li class="classement__ligne">
                <a href="../tuto3D.php?id=<?= (int) $c['idCreation'] ?>" class="classement__titre"><?= e($c['titre']) ?></a>
                <span class="badge <?= $c['estPreset'] ? 'badge--preset' : 'badge--communaute' ?>">
                  <?= $c['estPreset'] ? 'preset' : 'communauté' ?>
                </span>
                <span class="classement__valeur classement__valeur--vues"><?= $nombre((int) $c['nbVisites']) ?><span class="sr-only"> vues</span></span>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php else: ?>
          <p class="bloc-admin__vide">Aucune visite pour l'instant.</p>
        <?php endif; ?>
      </section>

      <!-- ===== Créations les plus aimées ===== -->
      <section class="bloc-admin" aria-labelledby="titreAimees">
        <h2 class="bloc-admin__titre" id="titreAimees">Créations les plus aimées</h2>
        <?php if ($plusAimees): ?>
          <ol class="classement">
            <?php foreach ($plusAimees as $c): ?>
              <li class="classement__ligne">
                <a href="../tuto3D.php?id=<?= (int) $c['idCreation'] ?>" class="classement__titre"><?= e($c['titre']) ?></a>
                <span class="classement__valeur classement__valeur--aimes"><?= $nombre((int) $c['nbAimes']) ?><span class="sr-only"> j'aime</span></span>
                <span class="classement__valeur classement__valeur--favoris">
                  <?= $nombre((int) $c['nbFavoris']) ?> favori<?= $c['nbFavoris'] > 1 ? 's' : '' ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php else: ?>
          <p class="bloc-admin__vide">Aucun « j'aime » pour l'instant.</p>
        <?php endif; ?>
      </section>

      <!-- ===== Catégories les plus consultées ===== -->
      <section class="bloc-admin" aria-labelledby="titreCategories">
        <h2 class="bloc-admin__titre" id="titreCategories">Catégories les plus consultées</h2>
        <?php if ($categories): ?>
          <ul class="barres">
            <?php foreach ($categories as $categorie): ?>
              <li class="barres__ligne">
                <span class="barres__label"><?= e($categorie['categorie']) ?></span>
                <span class="barres__barre" style="--largeur: <?= round($categorie['pourcentage'] / $maxCategorie * 100) ?>%"></span>
                <span class="barres__valeur"><?= $categorie['pourcentage'] ?> %<span class="sr-only"> des visites</span></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="bloc-admin__vide">Aucune visite pour l'instant.</p>
        <?php endif; ?>
      </section>
    </div>
  </main>
</div>

    </body>
</html>
