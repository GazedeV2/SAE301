<?php
declare(strict_types=1);
 
require_once __DIR__ . '/config.php';
 
$pdo = getPDO();
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>page tutos</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>

        </header>
<main class="tutos">

  <div class="tutos__entete">
    <h1 class="tutos__titre">Tutoriels de la communauté</h1>
    <button type="button" class="btn-partager">+ Partager un tutoriel</button>
  </div>

  <div class="filtres">
    <input type="search" class="filtres__recherche" placeholder="Recherche..." aria-label="Rechercher un tutoriel">
    <button type="button" class="filtre filtre--actif">Tout</button>
    <button type="button" class="filtre">Dimension ▾</button>
    <button type="button" class="filtre">Difficulté ▾</button>
    <button type="button" class="filtre">Taille ▾</button>
    <button type="button" class="filtre">Temps de construction ▾</button>
  </div>

    <!-- ===== Structures classiques ===== -->
  <section class="section">
    <h2 class="section__titre">Structures classiques</h2>
    <div class="grille">
      <article class="carte">
        <div class="carte__apercu">Capture / aperçu 3D</div>
        <div class="carte__corps">
          <span class="badge">preset</span>
          <h3 class="carte__titre">Village</h3>
          <p class="carte__meta">Overworld · Facile · ~1 h</p>
        </div>
      </article>
  </section>

  <!-- ===== Les plus populaires ===== -->
  <section class="section">
    <h2 class="section__titre">Les plus populaires</h2>
    <div class="grille">
      <article class="carte">
        <div class="carte__apercu">Capture / aperçu 3D</div>
        <div class="carte__corps">
          <span class="badge">preset</span>
          <h3 class="carte__titre">Village</h3>
          <p class="carte__meta">Overworld · Facile · ~1 h</p>
        </div>
      </article>
  </section>

   <!-- ===== Mes recommandations ===== -->
  <section class="section">
    <h2 class="section__titre">Mes recommandations</h2>
    <div class="grille">
      <article class="carte">
        <div class="carte__apercu">Capture / aperçu 3D</div>
        <div class="carte__corps">
          <span class="badge">preset</span>
          <h3 class="carte__titre">Village</h3>
          <p class="carte__meta">Overworld · Facile · ~1 h</p>
        </div>
      </article>
  </section>

  <!-- ===== Favoris ===== -->
  <section class="section">
    <h2 class="section__titre">Favoris</h2>
    <div class="grille">
      <article class="carte">
        <div class="carte__apercu">Capture / aperçu 3D</div>
        <div class="carte__corps">
          <span class="badge">preset</span>
          <h3 class="carte__titre">Village</h3>
          <p class="carte__meta">Overworld · Facile · ~1 h</p>
        </div>
      </article>
  </section>
</main>
        <footer>

        </footer>
    </body>
</html>