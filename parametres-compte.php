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
require_once __DIR__ . '/fonctions/afficherErreurChamp.php';
require_once __DIR__ . '/fonctions/listesChoix.php';
require_once __DIR__ . '/fonctions/chargerNomsCategories.php';
require_once __DIR__ . '/fonctions/chargerUtilisateur.php';
require_once __DIR__ . '/fonctions/estPseudoValide.php';
require_once __DIR__ . '/fonctions/pseudoDisponible.php';
require_once __DIR__ . '/fonctions/emailDisponible.php';
require_once __DIR__ . '/fonctions/estMotDePasseValide.php';
require_once __DIR__ . '/fonctions/verifierMotDePasseActuel.php';
require_once __DIR__ . '/fonctions/noterEchecConnexion.php';
require_once __DIR__ . '/fonctions/delaiConnexion.php';
require_once __DIR__ . '/fonctions/limitesConnexion.php';
require_once __DIR__ . '/fonctions/mettreAJourPseudo.php';
require_once __DIR__ . '/fonctions/mettreAJourEmail.php';
require_once __DIR__ . '/fonctions/mettreAJourMotDePasse.php';
require_once __DIR__ . '/fonctions/enregistrerPreferences.php';
require_once __DIR__ . '/fonctions/chargerThemesFavoris.php';
require_once __DIR__ . '/fonctions/enregistrerThemesFavoris.php';
require_once __DIR__ . '/fonctions/enregistrerImage.php';
require_once __DIR__ . '/fonctions/mettreAJourPhotoProfil.php';
require_once __DIR__ . '/fonctions/supprimerFichiers.php';
require_once __DIR__ . '/fonctions/supprimerCompte.php';

//ENLEVER LE COMMENTAIRE DU IF EN DESSOUS AVANT DE TERMINER HAHA

// Il faut être connecté
//if (!isset($_SESSION['idUtilisateur'])) {
    //header('Location: connexion.php?retour=parametres-compte.php');
    //exit;
//}
$idUtilisateur = (int) $_SESSION['idUtilisateur'];
$listes = listesChoix();
$listes['categories'] = chargerNomsCategories($pdo); // gérées dans l'espace admin

$erreurs = [];  // erreurs par champ du formulaire envoyé
$ouvert  = null; // formulaire à laisser ouvert (celui qui a des erreurs)
$saisie  = [];  // valeurs à réafficher

/**
- Vérifie le mot de passe actuel, avec la même limite d'essais que la connexion.
- Renvoie un message d'erreur, ou null si c'est bon.
 */
$controlerMotDePasse = function (string $motDePasse) use ($pdo, $idUtilisateur): ?string {
    $limites = limitesConnexion('id:' . $idUtilisateur);
    $attente = delaiConnexion($pdo, $limites);
    if ($attente > 0) {
        return "Trop d'essais. Réessaie dans $attente secondes.";
    }
    if (!verifierMotDePasseActuel($pdo, $idUtilisateur, $motDePasse)) {
        noterEchecConnexion($pdo, $limites);
        return 'Mot de passe incorrect.';
    }
    return null;
};

/* =========================================================
   Traitement des formulaires (un par réglage)
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $message = null;

    // Si l'image dépasse post_max_size, PHP vide $_POST
    if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $action = 'photo';
        $erreurs['photo'] = 'L\'image est trop lourde (5 Mo maximum).';
    } elseif (!verifierJetonCsrf($_POST['csrf'] ?? null)) {
        $erreurs['general'] = 'La session a expiré, recharge la page et réessaie.';
    } else {
        $utilisateurActuel = chargerUtilisateur($pdo, $idUtilisateur);

        switch ($action) {
            /* ----- Pseudo ----- */
            case 'pseudo':
                $pseudo = $saisie['pseudo'] = trim((string) ($_POST['pseudo'] ?? ''));
                if (!estPseudoValide($pseudo)) {
                    $erreurs['pseudo'] = '3 à 20 caractères : lettres sans accent, chiffres et _ uniquement.';
                } elseif (strcasecmp($pseudo, $utilisateurActuel['pseudo']) !== 0 && !pseudoDisponible($pdo, $pseudo)) {
                    $erreurs['pseudo'] = 'Ce pseudo est déjà pris. Essaie-en un autre.';
                } else {
                    mettreAJourPseudo($pdo, $idUtilisateur, $pseudo);
                    $_SESSION['pseudo'] = $pseudo;
                    $message = 'pseudo';
                }
                break;

            /* ----- E-mail (mot de passe demandé) ----- */
            case 'email':
                $email = $saisie['email'] = trim((string) ($_POST['email'] ?? ''));
                if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
                    $erreurs['email'] = 'Adresse e-mail invalide.';
                } elseif (strcasecmp($email, $utilisateurActuel['email']) === 0) {
                    $erreurs['email'] = 'C\'est déjà ton adresse actuelle.';
                } elseif (!emailDisponible($pdo, $email)) {
                    $erreurs['email'] = 'Un autre compte utilise déjà cette adresse.';
                }
                if ($probleme = $controlerMotDePasse((string) ($_POST['motDePasseActuel'] ?? ''))) {
                    $erreurs['emailMotDePasse'] = $probleme;
                }
                if (!$erreurs) {
                    mettreAJourEmail($pdo, $idUtilisateur, $email);
                    $message = 'email';
                }
                break;

            /* ----- Mot de passe ----- */
            case 'motDePasse':
                $nouveau = (string) ($_POST['nouveauMotDePasse'] ?? '');
                if ($probleme = $controlerMotDePasse((string) ($_POST['motDePasseActuel'] ?? ''))) {
                    $erreurs['mdpActuel'] = $probleme;
                }
                if (!estMotDePasseValide($nouveau)) {
                    $erreurs['mdpNouveau'] = '8 caractères minimum, avec au moins une lettre et un chiffre.';
                } elseif ($nouveau !== (string) ($_POST['confirmation'] ?? '')) {
                    $erreurs['mdpConfirmation'] = 'Les deux mots de passe ne sont pas identiques.';
                }
                if (!$erreurs) {
                    mettreAJourMotDePasse($pdo, $idUtilisateur, $nouveau);
                    session_regenerate_id(true);
                    $message = 'motDePasse';
                }
                break;

            /* ----- Niveau (sert aux recommandations) ----- */
            case 'niveau':
                $niveau = (string) ($_POST['niveau'] ?? '');
                $preferences = chargerPreferences($pdo, $idUtilisateur);
                $preferences['niveau'] = in_array($niveau, $listes['difficultes'], true) ? $niveau : null;
                enregistrerPreferences($pdo, $idUtilisateur, $preferences);
                $message = 'niveau';
                break;

            /* ----- Thèmes favoris ----- */
            case 'themes':
                $themes = array_values(array_intersect((array) ($_POST['themes'] ?? []), $listes['categories']));
                enregistrerThemesFavoris($pdo, $idUtilisateur, $themes);
                $message = 'themes';
                break;

            /* ----- Image de profil ----- */
            case 'photo':
                try {
                    $chemin = enregistrerImage($_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE],
                                               'Image de profil', DOSSIER_AVATARS, TAILLE_MAX_AVATAR);
                    supprimerFichiers([mettreAJourPhotoProfil($pdo, $idUtilisateur, $chemin)]);
                    $message = 'photo';
                } catch (PDOException $e) {
                    // À tester avant RuntimeException (PDOException en hérite)
                    $erreurs['photo'] = 'L\'image n\'a pas pu être enregistrée, réessaie.';
                } catch (RuntimeException $e) {
                    $erreurs['photo'] = $e->getMessage();
                }
                break;

            case 'retirerPhoto':
                supprimerFichiers([mettreAJourPhotoProfil($pdo, $idUtilisateur, null)]);
                $message = 'retirerPhoto';
                break;

            /* ----- Suppression du compte ----- */
            case 'supprimer':
                if ($probleme = $controlerMotDePasse((string) ($_POST['motDePasseActuel'] ?? ''))) {
                    $erreurs['supprimer'] = $probleme;
                } else {
                    supprimerCompte($pdo, $idUtilisateur);
                    $_SESSION = [];
                    session_destroy();
                    //header('Location: tutos.php');
                    //exit;
                }
                break;
        }
    }

    if ($message) {
        // Redirection pour éviter un double envoi en cas d'actualisation
        header('Location: parametres-compte.php?message=' . $message);
        exit;
    }
    $ouvert = $action;
}

/* =========================================================
   Données de la page
   ========================================================= */
$utilisateur = chargerUtilisateur($pdo, $idUtilisateur);
//if (!$utilisateur) {
    //session_destroy();
    //header('Location: connexion.php');
    //exit;
//}
$preferences = chargerPreferences($pdo, $idUtilisateur);
$themes = chargerThemesFavoris($pdo, $idUtilisateur);
$jeton = jetonCsrf();

$messages = [
    'pseudo'       => 'Ton pseudo a été modifié.',
    'email'        => 'Ton adresse e-mail a été modifiée.',
    'motDePasse'   => 'Ton mot de passe a été modifié.',
    'niveau'       => 'Ton niveau a été enregistré.',
    'themes'       => 'Tes thèmes favoris ont été enregistrés.',
    'photo'        => 'Ton image de profil a été changée.',
    'retirerPhoto' => 'Ton image de profil a été retirée.',
];
$message = $messages[$_GET['message'] ?? ''] ?? null;

// Un formulaire est affiché s'il vient d'être envoyé avec des erreurs
$cache = fn(string $nom) => $ouvert === $nom ? '' : 'hidden';
// Attributs d'accessibilité d'un champ, avec ou sans erreur
$aria = fn(string $champ, string $idErreur) =>
    (isset($erreurs[$champ]) ? 'aria-invalid="true" ' : '') . 'aria-describedby="' . $idErreur . '"';
?>
<!DOCTYPE html>
<html <?= attributsPreferences($preferences) ?>>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Paramètres du compte</title>
        <link rel="stylesheet" href="css/style.css">
        <!-- Sans JavaScript, tous les formulaires restent visibles -->
        <noscript><style>.reglage__formulaire[hidden] { display: block; }</style></noscript>
    </head>
    <body>
        <header>
            <?php afficherLienEspaceAdmin($pdo, $idUtilisateur, ''); ?>
        </header>
<main class="parametres parametres--compte">

  <div class="parametres__entete">
    <h1 class="parametres__titre">Paramètres du compte</h1>
    <a href="parametres.php" class="lien-aide">Personnaliser mon expérience (affichage, accessibilité…)</a>
  </div>

  <?php if ($message): ?>
    <p class="alerte alerte--succes" role="status"><?= e($message) ?></p>
  <?php endif; ?>
  <?php if (isset($erreurs['general'])): ?>
    <p class="alerte alerte--erreur" role="alert"><?= e($erreurs['general']) ?></p>
  <?php endif; ?>

  <div class="parametres__contenu">
    <div class="parametres__colonne">

      <!-- ===== Profil ===== -->
      <section class="groupe-reglages" aria-labelledby="titreProfil">
        <h2 class="groupe-reglages__titre" id="titreProfil">Profil</h2>

        <!-- Pseudo -->
        <div class="reglage">
          <span class="reglage__libelle">Pseudo</span>
          <span class="reglage__valeur"><?= e($utilisateur['pseudo']) ?></span>
          <button type="button" class="reglage__modifier" aria-controls="form-pseudo"
                  aria-expanded="<?= $ouvert === 'pseudo' ? 'true' : 'false' ?>" aria-label="Modifier le pseudo">Modifier</button>
        </div>
        <form class="reglage__formulaire" id="form-pseudo" method="post" action="parametres-compte.php" <?= $cache('pseudo') ?>>
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <input type="hidden" name="action" value="pseudo">
          <div class="champ">
            <label for="pseudo">Nouveau pseudo</label>
            <input type="text" id="pseudo" name="pseudo" required minlength="3" maxlength="20"
                   pattern="[A-Za-z0-9_]{3,20}" autocomplete="username" spellcheck="false"
                   value="<?= e($saisie['pseudo'] ?? $utilisateur['pseudo']) ?>" <?= $aria('pseudo', 'erreur-pseudo') ?>>
            <?php afficherErreurChamp($erreurs, 'pseudo', 'erreur-pseudo'); ?>
          </div>
          <div class="reglage__actions">
            <button type="submit" class="btn btn--principal">Enregistrer</button>
            <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
          </div>
        </form>

        <!-- E-mail -->
        <div class="reglage">
          <span class="reglage__libelle">E-mail</span>
          <span class="reglage__valeur"><?= e($utilisateur['email']) ?></span>
          <button type="button" class="reglage__modifier" aria-controls="form-email"
                  aria-expanded="<?= $ouvert === 'email' ? 'true' : 'false' ?>" aria-label="Modifier l'e-mail">Modifier</button>
        </div>
        <form class="reglage__formulaire" id="form-email" method="post" action="parametres-compte.php" <?= $cache('email') ?>>
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <input type="hidden" name="action" value="email">
          <div class="champ">
            <label for="email">Nouvelle adresse e-mail</label>
            <input type="email" id="email" name="email" required maxlength="255" autocomplete="email"
                   value="<?= e($saisie['email'] ?? '') ?>" <?= $aria('email', 'erreur-email') ?>>
            <?php afficherErreurChamp($erreurs, 'email', 'erreur-email'); ?>
          </div>
          <div class="champ">
            <label for="email-mdp">Mot de passe actuel (pour confirmer)</label>
            <input type="password" id="email-mdp" name="motDePasseActuel" required autocomplete="current-password"
                   <?= $aria('emailMotDePasse', 'erreur-email-mdp') ?>>
            <?php afficherErreurChamp($erreurs, 'emailMotDePasse', 'erreur-email-mdp'); ?>
          </div>
          <div class="reglage__actions">
            <button type="submit" class="btn btn--principal">Enregistrer</button>
            <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
          </div>
        </form>

        <!-- Mot de passe -->
        <div class="reglage">
          <span class="reglage__libelle">Mot de passe</span>
          <span class="reglage__valeur" aria-hidden="true">••••••••</span>
          <button type="button" class="reglage__modifier" aria-controls="form-mdp"
                  aria-expanded="<?= $ouvert === 'motDePasse' ? 'true' : 'false' ?>" aria-label="Modifier le mot de passe">Modifier</button>
        </div>
        <form class="reglage__formulaire" id="form-mdp" method="post" action="parametres-compte.php" <?= $cache('motDePasse') ?>>
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <input type="hidden" name="action" value="motDePasse">
          <div class="champ">
            <label for="mdp-actuel">Mot de passe actuel</label>
            <input type="password" id="mdp-actuel" name="motDePasseActuel" required autocomplete="current-password"
                   <?= $aria('mdpActuel', 'erreur-mdp-actuel') ?>>
            <?php afficherErreurChamp($erreurs, 'mdpActuel', 'erreur-mdp-actuel'); ?>
          </div>
          <div class="champ">
            <label for="mdp-nouveau">Nouveau mot de passe</label>
            <input type="password" id="mdp-nouveau" name="nouveauMotDePasse" required minlength="8" autocomplete="new-password"
                   <?= $aria('mdpNouveau', 'erreur-mdp-nouveau aide-mdp') ?>>
            <p class="champ__aide" id="aide-mdp">8 caractères min., avec au moins une lettre et un chiffre</p>
            <?php afficherErreurChamp($erreurs, 'mdpNouveau', 'erreur-mdp-nouveau'); ?>
          </div>
          <div class="champ">
            <label for="mdp-confirmation">Confirme le nouveau mot de passe</label>
            <input type="password" id="mdp-confirmation" name="confirmation" required autocomplete="new-password"
                   <?= $aria('mdpConfirmation', 'erreur-mdp-confirmation') ?>>
            <?php afficherErreurChamp($erreurs, 'mdpConfirmation', 'erreur-mdp-confirmation'); ?>
          </div>
          <div class="reglage__actions">
            <button type="submit" class="btn btn--principal">Enregistrer</button>
            <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
          </div>
        </form>
      </section>

      <!-- ===== Préférences ===== -->
      <section class="groupe-reglages" aria-labelledby="titrePreferences">
        <h2 class="groupe-reglages__titre" id="titrePreferences">Préférences</h2>

        <!-- Niveau -->
        <div class="reglage">
          <span class="reglage__libelle">Niveau</span>
          <span class="reglage__valeur"><?= e($preferences['niveau'] ?? 'Non renseigné') ?></span>
          <button type="button" class="reglage__modifier" aria-controls="form-niveau"
                  aria-expanded="<?= $ouvert === 'niveau' ? 'true' : 'false' ?>" aria-label="Modifier le niveau">Modifier</button>
        </div>
        <form class="reglage__formulaire" id="form-niveau" method="post" action="parametres-compte.php" <?= $cache('niveau') ?>>
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <input type="hidden" name="action" value="niveau">
          <div class="champ">
            <label for="niveau">Ton niveau (on te recommandera des tutos de cette difficulté)</label>
            <select id="niveau" name="niveau">
              <option value="">Non renseigné</option>
              <?php foreach ($listes['difficultes'] as $difficulte): ?>
                <option value="<?= e($difficulte) ?>" <?= $difficulte === $preferences['niveau'] ? 'selected' : '' ?>><?= e($difficulte) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="reglage__actions">
            <button type="submit" class="btn btn--principal">Enregistrer</button>
            <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
          </div>
        </form>

        <!-- Thèmes favoris -->
        <div class="reglage">
          <span class="reglage__libelle">Thèmes favoris</span>
          <span class="reglage__valeur"><?= e($themes ? implode(', ', $themes) : 'Aucun') ?></span>
          <button type="button" class="reglage__modifier" aria-controls="form-themes"
                  aria-expanded="<?= $ouvert === 'themes' ? 'true' : 'false' ?>" aria-label="Modifier les thèmes favoris">Modifier</button>
        </div>
        <form class="reglage__formulaire" id="form-themes" method="post" action="parametres-compte.php" <?= $cache('themes') ?>>
          <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
          <input type="hidden" name="action" value="themes">
          <fieldset class="champ">
            <legend>Choisis les thèmes qui t'intéressent</legend>
            <?php foreach ($listes['categories'] as $categorie): ?>
              <label class="case">
                <input type="checkbox" name="themes[]" value="<?= e($categorie) ?>"
                       <?= in_array($categorie, $themes, true) ? 'checked' : '' ?>>
                <?= e($categorie) ?>
              </label>
            <?php endforeach; ?>
          </fieldset>
          <div class="reglage__actions">
            <button type="submit" class="btn btn--principal">Enregistrer</button>
            <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
          </div>
        </form>
      </section>

      <div class="parametres__cartes">
        <!-- ===== Image de profil ===== -->
        <section class="carte-reglage" aria-labelledby="titrePhoto">
          <?php if ($utilisateur['photoProfil']): ?>
            <img src="<?= e($utilisateur['photoProfil']) ?>" alt="Ton image de profil" class="profil__avatar" id="apercuAvatar">
          <?php else: ?>
            <span class="profil__avatar profil__avatar--initiale" id="apercuAvatar" aria-hidden="true">
              <?= e(mb_strtoupper(mb_substr($utilisateur['pseudo'], 0, 1))) ?>
            </span>
          <?php endif; ?>

          <div>
            <h2 class="carte-reglage__titre" id="titrePhoto">Image de profil</h2>
            <p class="carte-reglage__texte" id="aide-photo">JPG, PNG ou WebP · 5 Mo max</p>

            <form method="post" action="parametres-compte.php" enctype="multipart/form-data" id="formPhoto">
              <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
              <input type="hidden" name="action" value="photo">
              <label for="photo" class="btn btn--secondaire">Changer l'image</label>
              <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="sr-only"
                     data-taille-max="<?= TAILLE_MAX_AVATAR ?>" <?= $aria('photo', 'erreur-photo aide-photo') ?>>
              <noscript><button type="submit" class="btn btn--secondaire">Envoyer</button></noscript>
              <?php afficherErreurChamp($erreurs, 'photo', 'erreur-photo'); ?>
            </form>

            <?php if ($utilisateur['photoProfil']): ?>
              <form method="post" action="parametres-compte.php">
                <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                <button type="submit" name="action" value="retirerPhoto" class="lien-bouton">Retirer l'image</button>
              </form>
            <?php endif; ?>
          </div>
        </section>

        <!-- ===== Suppression du compte ===== -->
        <section class="carte-reglage carte-reglage--danger" aria-labelledby="titreSupprimer">
          <h2 class="carte-reglage__titre" id="titreSupprimer">Supprimer mon compte</h2>
          <p class="carte-reglage__texte">Tes tutoriels, likes et favoris seront effacés définitivement.</p>

          <button type="button" class="btn btn--danger" aria-controls="form-supprimer"
                  aria-expanded="<?= $ouvert === 'supprimer' ? 'true' : 'false' ?>">Supprimer mon compte</button>

          <form class="reglage__formulaire" id="form-supprimer" method="post" action="parametres-compte.php" <?= $cache('supprimer') ?>>
            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
            <input type="hidden" name="action" value="supprimer">
            <div class="champ">
              <label for="supprimer-mdp">Mot de passe (pour confirmer)</label>
              <input type="password" id="supprimer-mdp" name="motDePasseActuel" required autocomplete="current-password"
                     <?= $aria('supprimer', 'erreur-supprimer') ?>>
              <?php afficherErreurChamp($erreurs, 'supprimer', 'erreur-supprimer'); ?>
            </div>
            <div class="reglage__actions">
              <button type="submit" class="btn btn--danger">Supprimer définitivement</button>
              <button type="button" class="btn btn--secondaire" data-annuler>Annuler</button>
            </div>
          </form>
        </section>
      </div>
    </div>

    <div class="parametres__illustration" aria-hidden="true"></div>
  </div>
</main>
        <footer>

        </footer>

        <script src="js/parametres-compte.js"></script>
    </body>
</html>