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
    <title>Paramètres du compte – Cubarium</title>
    <link rel="stylesheet" href="css/style.css">
    <noscript>
        <style>.page-parametres-compte .pc-formulaire[hidden] { display: block; }</style>
    </noscript>
</head>
<body class="page-parametres-compte">

    <header class="pc-entete">
        <a href="index.php" class="pc-entete__logo">
            <img src="images/logo_simple.webp" alt="" class="pc-entete__cube" width="32" height="32">
            <span class="pc-entete__nom">Cubarium</span>
        </a>

        <div class="pc-entete__actions">
            <?php afficherLienEspaceAdmin($pdo,$idUtilisateur, ''); ?>

            <?php if (!empty($utilisateur)): ?>
                <a href="deconnexion.php" class="pc-entete__bouton">Déconnexion</a>
            <?php else: ?>
                <a href="connexion.php" class="pc-entete__bouton">Se connecter/S'inscrire</a>
            <?php endif; ?>

            <a href="notifications.php" class="pc-entete__cloche" aria-label="Notifications">
                <img src="images/icone_cloche.webp" alt="" width="32" height="32">
            </a>
        </div>
    </header>

    <main class="pc-contenu" id="contenu">
        <div class="pc-grille">
            <div class="pc-colonne">

                <div class="pc-tete">
                    <div class="pc-tete__ligne">
                        <h1 class="pc-titre">Paramètres du compte</h1>
                        <?php if (!empty($utilisateur['photoProfil'])): ?>
                            <img src="<?= e($utilisateur['photoProfil']) ?>" alt="Photo de profil de <?= e($utilisateur['pseudo']) ?>" class="profil__avatar" id="apercuAvatar">
                        <?php else: ?>
                            <span class="profil__avatar profil__avatar--initiale" id="apercuAvatar" aria-hidden="true">
                                <?= e(mb_strtoupper(mb_substr($utilisateur['pseudo'] ?? 'U', 0, 1))) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($message): ?>
                    <p class="pc-alerte pc-alerte--succes" role="status"><?= e($message) ?></p>
                <?php endif; ?>
                <?php if (isset($erreurs['general'])): ?>
                    <p class="pc-alerte pc-alerte--erreur" role="alert"><?= e($erreurs['general']) ?></p>
                <?php endif; ?>

                <section class="pc-groupe" aria-labelledby="titreProfil">
                    <h2 class="pc-groupe__titre" id="titreProfil">Profil</h2>

                    <div class="pc-groupe__corps">
                        <div class="pc-ligne">
                            <span class="pc-ligne__libelle">Pseudo</span>
                            <span class="pc-ligne__valeur"><?= e($utilisateur['pseudo'] ?? '') ?></span>
                            <button type="button" class="pc-ligne__modifier" aria-controls="form-pseudo"
                                    aria-expanded="<?= $ouvert === 'pseudo' ? 'true' : 'false' ?>" aria-label="Modifier le pseudo">Modifier</button>
                        </div>
                        <form class="pc-formulaire" id="form-pseudo" method="post" action="parametres-compte.php" <?= $cache('pseudo') ?>>
                            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                            <input type="hidden" name="action" value="pseudo">
                            <div class="pc-champ">
                                <label for="pseudo">Nouveau pseudo</label>
                                <input type="text" id="pseudo" name="pseudo" required minlength="3" maxlength="20"
                                       pattern="[A-Za-z0-9_]{3,20}" autocomplete="username" spellcheck="false"
                                       value="<?= e($saisie['pseudo'] ?? $utilisateur['pseudo'] ?? '') ?>" <?= $aria('pseudo', 'erreur-pseudo') ?>>
                                <?php afficherErreurChamp($erreurs, 'pseudo', 'erreur-pseudo'); ?>
                            </div>
                            <div class="pc-actions">
                                <button type="submit" class="pc-btn pc-btn--principal">Enregistrer</button>
                                <button type="button" class="pc-btn pc-btn--secondaire" data-annuler>Annuler</button>
                            </div>
                        </form>

                        <div class="pc-ligne">
                            <span class="pc-ligne__libelle">E-mail</span>
                            <span class="pc-ligne__valeur"><?= e($utilisateur['email'] ?? '') ?></span>
                            <button type="button" class="pc-ligne__modifier" aria-controls="form-email"
                                    aria-expanded="<?= $ouvert === 'email' ? 'true' : 'false' ?>" aria-label="Modifier l'e-mail">Modifier</button>
                        </div>
                        <form class="pc-formulaire" id="form-email" method="post" action="parametres-compte.php" <?= $cache('email') ?>>
                            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                            <input type="hidden" name="action" value="email">
                            <div class="pc-champ">
                                <label for="email">Nouvelle adresse e-mail</label>
                                <input type="email" id="email" name="email" required maxlength="255" autocomplete="email"
                                       value="<?= e($saisie['email'] ?? '') ?>" <?= $aria('email', 'erreur-email') ?>>
                                <?php afficherErreurChamp($erreurs, 'email', 'erreur-email'); ?>
                            </div>
                            <div class="pc-champ">
                                <label for="email-mdp">Mot de passe actuel (pour confirmer)</label>
                                <input type="password" id="email-mdp" name="motDePasseActuel" required autocomplete="current-password"
                                       <?= $aria('emailMotDePasse', 'erreur-email-mdp') ?>>
                                <?php afficherErreurChamp($erreurs, 'emailMotDePasse', 'erreur-email-mdp'); ?>
                            </div>
                            <div class="pc-actions">
                                <button type="submit" class="pc-btn pc-btn--principal">Enregistrer</button>
                                <button type="button" class="pc-btn pc-btn--secondaire" data-annuler>Annuler</button>
                            </div>
                        </form>

                        <div class="pc-ligne">
                            <span class="pc-ligne__libelle">Mot de passe</span>
                            <span class="pc-ligne__valeur" aria-hidden="true">••••••••</span>
                            <button type="button" class="pc-ligne__modifier" aria-controls="form-mdp"
                                    aria-expanded="<?= $ouvert === 'motDePasse' ? 'true' : 'false' ?>" aria-label="Modifier le mot de passe">Modifier</button>
                        </div>
                        <form class="pc-formulaire" id="form-mdp" method="post" action="parametres-compte.php" <?= $cache('motDePasse') ?>>
                            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                            <input type="hidden" name="action" value="motDePasse">
                            <div class="pc-champ">
                                <label for="mdp-actuel">Mot de passe actuel</label>
                                <input type="password" id="mdp-actuel" name="motDePasseActuel" required autocomplete="current-password"
                                       <?= $aria('mdpActuel', 'erreur-mdp-actuel') ?>>
                                <?php afficherErreurChamp($erreurs, 'mdpActuel', 'erreur-mdp-actuel'); ?>
                            </div>
                            <div class="pc-champ">
                                <label for="mdp-nouveau">Nouveau mot de passe</label>
                                <input type="password" id="mdp-nouveau" name="nouveauMotDePasse" required minlength="8" autocomplete="new-password"
                                       <?= $aria('mdpNouveau', 'erreur-mdp-nouveau aide-mdp') ?>>
                                <p class="pc-champ__aide" id="aide-mdp">8 caractères min., avec au moins une lettre et un chiffre</p>
                                <?php afficherErreurChamp($erreurs, 'mdpNouveau', 'erreur-mdp-nouveau'); ?>
                            </div>
                            <div class="pc-champ">
                                <label for="mdp-confirmation">Confirme le nouveau mot de passe</label>
                                <input type="password" id="mdp-confirmation" name="confirmation" required autocomplete="new-password"
                                       <?= $aria('mdpConfirmation', 'erreur-mdp-confirmation') ?>>
                                <?php afficherErreurChamp($erreurs, 'mdpConfirmation', 'erreur-mdp-confirmation'); ?>
                            </div>
                            <div class="pc-actions">
                                <button type="submit" class="pc-btn pc-btn--principal">Enregistrer</button>
                                <button type="button" class="pc-btn pc-btn--secondaire" data-annuler>Annuler</button>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="pc-groupe" aria-labelledby="titrePreferences">
                    <h2 class="pc-groupe__titre" id="titrePreferences">Préférences</h2>

                    <div class="pc-groupe__corps">
                        <div class="pc-ligne">
                            <span class="pc-ligne__libelle">Niveau</span>
                            <span class="pc-ligne__valeur"><?= e($preferences['niveau'] ?? 'Non renseigné') ?></span>
                            <button type="button" class="pc-ligne__modifier" aria-controls="form-niveau"
                                    aria-expanded="<?= $ouvert === 'niveau' ? 'true' : 'false' ?>" aria-label="Modifier le niveau">Modifier</button>
                        </div>
                        <form class="pc-formulaire" id="form-niveau" method="post" action="parametres-compte.php" <?= $cache('niveau') ?>>
                            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                            <input type="hidden" name="action" value="niveau">
                            <div class="pc-champ">
                                <label for="niveau">Ton niveau (on te recommandera des tutos de cette difficulté)</label>
                                <select id="niveau" name="niveau">
                                    <option value="">Non renseigné</option>
                                    <?php foreach ($listes['difficultes'] as$difficulte): ?>
                                        <option value="<?= e($difficulte) ?>" <?= $difficulte === ($preferences['niveau'] ?? null) ? 'selected' : '' ?>>
                                            <?= e($difficulte) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="pc-actions">
                                <button type="submit" class="pc-btn pc-btn--principal">Enregistrer</button>
                                <button type="button" class="pc-btn pc-btn--secondaire" data-annuler>Annuler</button>
                            </div>
                        </form>

                        <div class="pc-ligne">
                            <span class="pc-ligne__libelle">Thèmes favoris</span>
                            <span class="pc-ligne__valeur"><?= e($themes ? implode(', ', $themes) : 'Aucun') ?></span>
                            <button type="button" class="pc-ligne__modifier" aria-controls="form-themes"
                                    aria-expanded="<?= $ouvert === 'themes' ? 'true' : 'false' ?>" aria-label="Modifier les thèmes favoris">Modifier</button>
                        </div>
                        <form class="pc-formulaire" id="form-themes" method="post" action="parametres-compte.php" <?= $cache('themes') ?>>
                            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                            <input type="hidden" name="action" value="themes">
                            <fieldset class="pc-champ">
                                <legend>Choisis les thèmes qui t'intéressent</legend>
                                <div class="pc-cases">
                                    <?php foreach ($listes['categories'] as$categorie): ?>
                                        <label class="pc-case">
                                            <input type="checkbox" name="themes[]" value="<?= e($categorie) ?>"
                                                   <?= in_array($categorie,$themes, true) ? 'checked' : '' ?>>
                                            <span><?= e($categorie) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>
                            <div class="pc-actions">
                                <button type="submit" class="pc-btn pc-btn--principal">Enregistrer</button>
                                <button type="button" class="pc-btn pc-btn--secondaire" data-annuler>Annuler</button>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="pc-photo" aria-labelledby="titrePhoto">
                    <h2 class="pc-sr-only" id="titrePhoto">Image de profil</h2>

                    <form method="post" action="parametres-compte.php" enctype="multipart/form-data" id="formPhoto" class="pc-photo__form">
                        <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                        <input type="hidden" name="action" value="photo">

                        <label for="photo" class="pc-photo__boite">
                            <span class="pc-photo__libelle">Changer l'image de profil</span>
                        </label>
                        <p class="pc-photo__aide" id="aide-photo">JPG, PNG ou WebP · 5 Mo max</p>

                        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="pc-sr-only"
                               data-taille-max="<?= TAILLE_MAX_AVATAR ?>" <?= $aria('photo', 'erreur-photo aide-photo') ?>>
                        <noscript><button type="submit" class="pc-btn pc-btn--secondaire">Envoyer</button></noscript>
                        <?php afficherErreurChamp($erreurs, 'photo', 'erreur-photo'); ?>
                    </form>

                    <?php if (!empty($utilisateur['photoProfil'])): ?>
                        <form method="post" action="parametres-compte.php" class="pc-photo__retirer">
                            <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                            <button type="submit" name="action" value="retirerPhoto" class="pc-lien-bouton">Retirer l'image</button>
                        </form>
                    <?php endif; ?>
                </section>

                <section class="pc-suppression" aria-labelledby="titreSupprimer">
                    <h2 class="pc-sr-only" id="titreSupprimer">Supprimer mon compte</h2>

                    <button type="button" class="pc-btn-supprimer" aria-controls="form-supprimer"
                            aria-expanded="<?= $ouvert === 'supprimer' ? 'true' : 'false' ?>">
                        <svg class="pc-btn-supprimer__icone" viewBox="0 -4 16 20" width="22" height="26" aria-hidden="true" shape-rendering="crispEdges">
                            <g class="pc-poubelle__couvercle">
                                <rect x="6" y="1" width="4" height="1" fill="#222222"/>
                                <rect x="2" y="2" width="12" height="3" fill="#222222"/>
                                <rect x="3" y="3" width="10" height="1" fill="#c7c7c7"/>
                            </g>
                            <rect x="3" y="5" width="10" height="10" fill="#222222"/>
                            <rect x="4" y="6" width="8" height="8" fill="#bdbdbd"/>
                            <rect x="4" y="6" width="1" height="8" fill="#d8d8d8"/>
                            <rect x="6" y="7" width="1" height="6" fill="#7d7d7d"/>
                            <rect x="9" y="7" width="1" height="6" fill="#7d7d7d"/>
                        </svg>
                        <span>Supprimer mon compte</span>
                    </button>

                    <form class="pc-formulaire pc-formulaire--danger" id="form-supprimer" method="post" action="parametres-compte.php" <?= $cache('supprimer') ?>>
                        <input type="hidden" name="csrf" value="<?= e($jeton) ?>">
                        <input type="hidden" name="action" value="supprimer">
                        <p class="pc-suppression__texte">
                            Tes tutoriels, likes et favoris seront effacés définitivement.
                        </p>
                        <div class="pc-champ">
                            <label for="supprimer-mdp">Mot de passe (pour confirmer)</label>
                            <input type="password" id="supprimer-mdp" name="motDePasseActuel" required autocomplete="current-password"
                                   <?= $aria('supprimer', 'erreur-supprimer') ?>>
                            <?php afficherErreurChamp($erreurs, 'supprimer', 'erreur-supprimer'); ?>
                        </div>
                        <div class="pc-actions">
                            <button type="submit" class="pc-btn pc-btn--danger">Supprimer définitivement</button>
                            <button type="button" class="pc-btn pc-btn--secondaire" data-annuler>Annuler</button>
                        </div>
                    </form>
                </section>

            </div>

            <div class="pc-illustration" aria-hidden="true"></div>
        </div>
    </main>

    <footer class="pc-pied">
        <div class="pc-pied__colonnes">
            <div>
                <h3 class="pc-pied__titre">Règles de la communauté</h3>
                <ul class="pc-pied__liens">
                    <li><a href="reglement.php">Règlement</a></li>
                </ul>
            </div>
            <div>
                <h3 class="pc-pied__titre">Informations légales</h3>
                <ul class="pc-pied__liens">
                    <li><a href="mentions-legales.php">Mentions légales</a></li>
                    <li><a href="cgu.php">Conditions générales d'utilisation</a></li>
                    <li><a href="confidentialite.php">Politique de confidentialité</a></li>
                </ul>
            </div>
            <div>
                <h3 class="pc-pied__titre">À propos</h3>
                <ul class="pc-pied__liens">
                    <li><a href="a-propos.php">Le Puy en Velay</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>

        <div class="pc-pied__bas">
            <p>Cubarium · projet étudiant non commercial</p>
            <p lang="en">Not an official Minecraft product. Not approved by or associated with Mojang or Microsoft</p>
        </div>
    </footer>

    <script src="js/parametres-compte.js"></script>
</body>
</html>