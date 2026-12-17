<?php
/**
 * Politique de confidentialité (lien du pied de page).
 * Décrit les données réellement enregistrées par le site (voir BDD/cubariumbdd.sql).
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/afficherDebutPageTexte.php';
require_once __DIR__ . '/fonctions/afficherFinPageTexte.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$preferences   = chargerPreferences($pdo, $idUtilisateur);

afficherDebutPageTexte($pdo, $idUtilisateur, $preferences, 'Politique de confidentialité', '17 décembre 2026');
?>
    <p class="texte__intro">
      Cubarium enregistre le moins de données possible, uniquement pour faire fonctionner le site.
      Elles ne sont ni vendues, ni partagées, ni utilisées pour de la publicité.
    </p>

    <h2>Données enregistrées</h2>
    <ul>
      <li><strong>Ton compte</strong> : pseudo, adresse e-mail, mot de passe (enregistré sous forme
          chiffrée, jamais en clair), photo de profil si tu en ajoutes une, date d'inscription.</li>
      <li><strong>Tes contenus</strong> : tutoriels, captures, fichiers <code>.nbt</code>,
          « j'aime », favoris et signalements.</li>
      <li><strong>Tes paramètres</strong> : mode nuit, contraste, police, taille du texte, animations.</li>
      <li><strong>Les visites des tutoriels</strong> : identifiant de session et date, pour compter les vues.</li>
      <li><strong>Les échecs de connexion</strong> : une empreinte anonymisée du compte ou de l'adresse IP
          et la date, pour bloquer les tentatives répétées. Elles sont effacées automatiquement.</li>
    </ul>

    <h2>Cookies</h2>
    <p>
      Le site n'utilise qu'un cookie de session, indispensable pour rester connecté.
      Il n'y a ni cookie publicitaire ni outil de mesure d'audience.
    </p>

    <h2>Services extérieurs</h2>
    <ul>
      <li>La vue 3D charge les textures et modèles de blocs de Minecraft depuis GitHub et jsDelivr.</li>
      <li>Les vidéos intégrées sont lues depuis YouTube en mode « confidentialité renforcée » (youtube-nocookie.com).</li>
    </ul>

    <h2>Durée de conservation</h2>
    <p>
      Tes données sont gardées tant que ton compte existe. Le projet étant étudiant,
      la base pourra être entièrement effacée à la fin de la SAÉ.
    </p>

    <h2>Tes droits</h2>
    <p>
      Tu peux consulter et corriger tes données depuis
      <a href="compte.php">Mon compte</a> et les <a href="parametres.php">Paramètres</a>. Pour supprimer ton compte, écris à l'équipe depuis la page
      <a href="contact.php">Contact</a>. Tu peux aussi saisir la CNIL (cnil.fr).
    </p>
<?php
afficherFinPageTexte();
