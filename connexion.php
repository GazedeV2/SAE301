<?php
require_once __DIR__ . '/fonctions/demarrerSession.php';
require_once __DIR__ . '/fonctions/afficherLienEspaceAdmin.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/attributsPreferences.php';

require_once __DIR__ . '/fonctions/e.php';
require_once __DIR__ . '/fonctions/jetonCsrf.php';
require_once __DIR__ . '/fonctions/verifierJetonCsrf.php';
require_once __DIR__ . '/fonctions/adresseRetourSure.php';
require_once __DIR__ . '/fonctions/verifierIdentifiants.php';
require_once __DIR__ . '/fonctions/connecterUtilisateur.php';
require_once __DIR__ . '/fonctions/noterEchecConnexion.php';
require_once __DIR__ . '/fonctions/delaiConnexion.php';
require_once __DIR__ . '/fonctions/limitesConnexion.php';
require_once __DIR__ . '/fonctions/effacerEchecsConnexion.php';
require_once __DIR__ . '/fonctions/validerInscription.php';
require_once __DIR__ . '/fonctions/creerUtilisateur.php';
require_once __DIR__ . '/fonctions/afficherErreurChamp.php';

// Page où revenir après connexion (ex. connexion.php?retour=publier.php)
$retour = adresseRetourSure($_POST['retour'] ?? $_GET['retour'] ?? null);

// Déjà connecté : rien à faire ici
if (isset($_SESSION['idUtilisateur'])) {
    header('Location: ' . $retour);
    exit;
}
$idUtilisateur = null;

$erreurConnexion   = null;   // message général du formulaire de connexion
$erreursInscription = [];    // messages par champ du formulaire d'inscription
$valeurs = ['connexionEmail' => '', 'inscriptionEmail' => '', 'pseudo' => '', 'cgu' => false];

/* =========================================================
   Traitement des formulaires
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if (!verifierJetonCsrf($_POST['csrf'] ?? null)) {
        $message = 'La session a expiré, recharge la page et réessaie.';
        if ($action === 'inscription') {
            $erreursInscription['general'] = $message;
        } else {
            $erreurConnexion = $message;
        }

    /* ----- Connexion ----- */
    } elseif ($action === 'connexion') {
        $valeurs['connexionEmail'] = trim((string) ($_POST['email'] ?? ''));
        $motDePasse = (string) ($_POST['motDePasse'] ?? '');
        $limites = limitesConnexion($valeurs['connexionEmail']); // compte visé + adresse IP
        $attente = delaiConnexion($pdo, $limites);

        if ($attente > 0) {
            $erreurConnexion = "Trop d'essais. Réessaie dans $attente secondes.";
        } else {
            $utilisateur = verifierIdentifiants($pdo, $valeurs['connexionEmail'], $motDePasse);

            if (!$utilisateur) {
                noterEchecConnexion($pdo, $limites);
                // Message volontairement vague : on ne dit pas si l'adresse existe
                $erreurConnexion = 'Adresse e-mail ou mot de passe incorrect.';
            } elseif ($utilisateur['estSuspendu']) {
                $erreurConnexion = 'Ce compte est suspendu. Contacte-nous si tu penses que c\'est une erreur.';
            } else {
                effacerEchecsConnexion($pdo, $limites);
                connecterUtilisateur((int) $utilisateur['idUtilisateur'], $utilisateur['pseudo']);
                header('Location: ' . $retour);
                exit;
            }
        }

    /* ----- Inscription ----- */
    } elseif ($action === 'inscription') {
        $valeurs['inscriptionEmail'] = trim((string) ($_POST['email'] ?? ''));
        $valeurs['pseudo'] = trim((string) ($_POST['pseudo'] ?? ''));
        $valeurs['cgu'] = isset($_POST['cgu']);
        $motDePasse = (string) ($_POST['motDePasse'] ?? '');

        $erreursInscription = validerInscription(
            $pdo, $valeurs['inscriptionEmail'], $valeurs['pseudo'], $motDePasse, $valeurs['cgu']
        );

        if (!$erreursInscription) {
            try {
                $id = creerUtilisateur($pdo, $valeurs['inscriptionEmail'], $valeurs['pseudo'], $motDePasse);
                connecterUtilisateur($id, $valeurs['pseudo']);
                header('Location: ' . $retour);
                exit;
            } catch (PDOException $e) {
                // Ex. : le même pseudo vient d'être pris par quelqu'un d'autre
                $erreursInscription['general'] = 'L\'inscription a échoué, réessaie.';
            }
        }
    }
}

$preferences = chargerPreferences($pdo, $idUtilisateur);
$jeton = jetonCsrf();

// Attributs d'accessibilité d'un champ en erreur
$enErreur = fn(string $champ, string $idErreur, string $autres = '') =>
    isset($erreursInscription[$champ])
        ? 'aria-invalid="true" aria-describedby="' . trim("$idErreur $autres") . '"'
        : 'aria-describedby="' . trim("$idErreur $autres") . '"';
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Connexion / Inscription – Cubarium</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body class="page-connexion">
        <header>
            <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, ''); ?>
            <div class="identite_header">
                <img src="images/logo_simple.webp" alt="" class="logo_header">
                <span class="titre_header">CUBARIUM</span>
            </div>
            <div class="actions_header">
                <a class="bouton_connexion" href="connexion.php#formConnexion">Se connecter/S’inscrire</a>
                <span class="notification" role="img" aria-label="Notifications">
                    <img src="images/icone_cloche.webp" alt="">
                </span>
            </div>
        </header>
<main class="rejoindre">
  <h1 class="rejoindre__titre">Rejoins Cubarium</h1>

  <div class="rejoindre__colonnes">

    <!-- ===== Connexion ===== -->
    <section class="carte-formulaire" aria-labelledby="titreConnexion">
      <h2 class="carte-formulaire__titre" id="titreConnexion">Connexion</h2>

      <?php if (isset($_GET['expiree']) && !$erreurConnexion): ?>
        <p class="alerte alerte--info" role="status">
          Ta session d'administration a expiré après 30 minutes sans activité. Reconnecte-toi pour continuer.
        </p>
      <?php endif; ?>
      <?php if ($erreurConnexion): ?>
        <p class="alerte alerte--erreur" role="alert"><?= e($erreurConnexion) ?></p>
      <?php endif; ?>

      <form method="post" action="connexion.php" id="formConnexion">
        <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
        <input type="hidden" name="action" value="connexion">
        <input type="hidden" name="retour" value="<?= e($retour) ?>">

        <div class="champ">
          <label for="connexion-email">Adresse e-mail *</label>
          <input type="email" id="connexion-email" name="email" required autocomplete="email"
                 placeholder="monadresse@gmail.com" value="<?= e($valeurs['connexionEmail']) ?>">
        </div>

        <div class="champ">
          <label for="connexion-mdp">Mot de passe *</label>
          <input type="password" id="connexion-mdp" name="motDePasse" required autocomplete="current-password">
          <a href="mot-de-passe-oublie.php" class="champ__lien">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="btn btn--principal">Se connecter</button>
      </form>

      <p class="carte-formulaire__bas">
        Pas encore de compte ? <a href="#inscription-email">Inscris-toi à droite →</a>
      </p>
    </section>

    <!-- ===== Inscription ===== -->
    <section class="carte-formulaire" aria-labelledby="titreInscription">
      <h2 class="carte-formulaire__titre" id="titreInscription">Inscription</h2>

      <?php if (isset($erreursInscription['general'])): ?>
        <p class="alerte alerte--erreur" role="alert"><?= e($erreursInscription['general']) ?></p>
      <?php endif; ?>

      <form method="post" action="connexion.php" id="formInscription">
        <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
        <input type="hidden" name="action" value="inscription">
        <input type="hidden" name="retour" value="<?= e($retour) ?>">

        <div class="champ">
          <label for="inscription-email">Adresse e-mail *</label>
          <input type="email" id="inscription-email" name="email" required maxlength="255" autocomplete="email"
                 placeholder="monadresse@gmail.com" value="<?= e($valeurs['inscriptionEmail']) ?>"
                 <?= $enErreur('email', 'erreur-email') ?>>
          <?php afficherErreurChamp($erreursInscription, 'email', 'erreur-email'); ?>
        </div>

        <div class="champ">
          <label for="inscription-pseudo">Pseudo *</label>
          <input type="text" id="inscription-pseudo" name="pseudo" required minlength="3" maxlength="20"
                 pattern="[A-Za-z0-9_]{3,20}" autocomplete="username" spellcheck="false"
                 value="<?= e($valeurs['pseudo']) ?>"
                 <?= $enErreur('pseudo', 'erreur-pseudo', 'aide-pseudo') ?>>
          <p class="champ__aide" id="aide-pseudo">3 à 20 caractères : lettres, chiffres et _</p>
          <?php afficherErreurChamp($erreursInscription, 'pseudo', 'erreur-pseudo'); ?>
        </div>

        <div class="champ">
          <label for="inscription-mdp">Mot de passe *</label>
          <input type="password" id="inscription-mdp" name="motDePasse" required minlength="8"
                 autocomplete="new-password" placeholder="Mot de passe"
                 <?= $enErreur('motDePasse', 'erreur-mdp', 'aide-mdp') ?>>
          <p class="champ__aide" id="aide-mdp">8 caractères min., avec au moins une lettre et un chiffre</p>
          <?php afficherErreurChamp($erreursInscription, 'motDePasse', 'erreur-mdp'); ?>
        </div>

        <div class="champ champ--case">
          <input type="checkbox" id="inscription-cgu" name="cgu" required <?= $valeurs['cgu'] ? 'checked' : '' ?>
                 <?= $enErreur('cgu', 'erreur-cgu') ?>>
          <label for="inscription-cgu">
            J'accepte les <a href="cgu.php">CGU</a> et la <a href="confidentialite.php">politique de confidentialité</a>
          </label>
          <?php afficherErreurChamp($erreursInscription, 'cgu', 'erreur-cgu'); ?>
        </div>

        <button type="submit" class="btn btn--secondaire">S'inscrire</button>
      </form>
    </section>
  </div>
</main>
        <footer>
            <div class="footer">
                <strong>Règles de la communauté</strong>
                <a href="tutos.php">Tutoriel</a>
            </div>
            <div class="footer">
                <strong>Informations légales</strong>
                <a href="mentions.php">Mentions légales</a>
                <a href="cgu.php">Conditions générales d'utilisation</a>
                <a href="confidentialite.php">Politique de confidentialité</a>
            </div>
            <div class="footer">
                <strong>À propos</strong>
                <a href="tutos.php">Le forum Vidéy</a>
                <a href="contact.php">Contact</a>
            </div>
            <p class="footer_bas">
                Cubarium - projet étudiant non commercial
            </p>
        </footer>

        <script src="js/connexion.js"></script>
    </body>
</html>
