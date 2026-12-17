<?php
// Page d'erreur 404 : le serveur renvoie bien le code 404 (pas 200)
http_response_code(404);

require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';

// Utilisateur connecté (null si visiteur)
$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$utilisateur   = $idUtilisateur;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Erreur 404 – Page introuvable | Cubarium</title>
  <meta name="robots" content="noindex">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Silkscreen:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="page-404">

<header class="pc-entete">
  <a href="index.php" class="pc-entete__logo">
    <img
      src="images/logo_simple.webp"
      alt=""
      class="pc-entete__cube"
      width="32"
      height="32"
    />
    <span class="pc-entete__nom">Cubarium</span>
  </a>

  <div class="pc-entete__actions">
    <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, ''); ?> <?php if
    (!empty($utilisateur)): ?>
    <a href="deconnexion.php" class="pc-entete__bouton">Déconnexion</a>
    <?php else: ?>
    <a href="connexion.php" class="pc-entete__bouton"
      >Se connecter/S'inscrire</a
    >
    <?php endif; ?>

    <a
      href="notifications.php"
      class="pc-entete__cloche"
      aria-label="Notifications"
    >
      <img src="images/icone_cloche.webp" alt="" width="32" height="32" />
    </a>
  </div>
</header>

  <main class="error">
    <div class="blocks" role="img" aria-label="Un bloc manque dans une rangée de blocs d’herbe">
      <img src="images/bloc_terre.webp">
      <img src="images/bloc_terre.webp">
      <img src="images/bloc_point_interrogation.webp">
      <img src="images/bloc_terre.webp">
      <img src="images/bloc_pierre.webp">
      <img src="images/bloc_pierre.webp">
      <img src="images/bloc_pierre.webp">
      <img src="images/bloc_pierre.webp">
    </div>

    <p class="error__code">Erreur 404</p>
    <h1 class="error__title">Page introuvable !</h1>
    <p class="error__text">Il manque un bloc ici : cette page n’existe pas ou a été déplacée.</p>
    <code class="error__url" id="url">cubarium.fr/creations/tour-de-mag</code>
  </main>

  <footer class="pc-pied">
    <div class="pc-pied__colonnes">
      <div>
        <h2 class="pc-pied__titre">Règles de la communauté</h2>
        <ul class="pc-pied__liens">
          <li><a href="reglement.php">Règlement</a></li>
        </ul>
      </div>
      <div>
        <h2 class="pc-pied__titre">Informations légales</h2>
        <ul class="pc-pied__liens">
          <li><a href="mentions-legales.php">Mentions légales</a></li>
          <li><a href="cgu.php">Conditions générales d'utilisation</a></li>
          <li><a href="confidentialite.php">Politique de confidentialité</a></li>
        </ul>
      </div>
      <div>
        <h2 class="pc-pied__titre">À propos</h2>
        <ul class="pc-pied__liens">
          <li><a href="a-propos.php">Le Puy en Velay</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>

    <div class="pc-pied__bas">
      <div class="pc-pied__bas-contenu">
        <p>Cubarium · projet étudiant non commercial</p>
        <p>Non affilié à Mojang ni Microsoft</p>
      </div>
    </div>
  </footer>

</body>
</html>