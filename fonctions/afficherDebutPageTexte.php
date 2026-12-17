<?php
require_once __DIR__ . '/e.php';
require_once __DIR__ . '/urlVersionnee.php';
require_once __DIR__ . '/attributsPreferences.php';
require_once __DIR__ . '/afficherEnTete.php';

/**
 * Début d'une page de texte du pied de page (règlement, mentions légales, CGU, confidentialité,
 * à propos, contact) : <head>, en-tête du site, puis colonne de texte avec le titre et le logo.
 * Mise en page du wireframe : texte à gauche, grand build à droite (voir afficherFinPageTexte()).
 * $miseAJour : date de dernière mise à jour affichée sous le titre (ou null).
 */
function afficherDebutPageTexte(
    PDO $pdo,
    ?int $idUtilisateur,
    array $preferences,
    string $titre,
    ?string $miseAJour = null
): void {
    ?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($titre) ?> – Cubarium</title>
        <link rel="preload" href="fonts/PixelifySans-VariableFont_wght.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="stylesheet" href="<?= e(urlVersionnee('css/style.css')) ?>">
    </head>
    <body class="page-texte">
        <?php afficherEnTete($pdo, $idUtilisateur); ?>

<main class="texte" id="contenu">
  <article class="texte__contenu">
    <div class="texte__entete">
      <h1 class="texte__titre"><?= e($titre) ?></h1>
      <img class="texte__logo" src="<?= e(urlVersionnee('images/logo_simple.webp')) ?>" alt="" width="72" height="72">
    </div>
    <?php if ($miseAJour !== null): ?>
      <p class="texte__mise-a-jour">Dernière mise à jour : <?= e($miseAJour) ?></p>
    <?php endif; ?>
    <?php
}
