<?php
/**
 * Mentions légales (lien du pied de page).
 * Les informations repérées par « à compléter » ne peuvent être remplies que par l'équipe du projet.
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/afficherDebutPageTexte.php';
require_once __DIR__ . '/fonctions/afficherFinPageTexte.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$preferences   = chargerPreferences($pdo, $idUtilisateur);

afficherDebutPageTexte($pdo, $idUtilisateur, $preferences, 'Mentions légales', '17 décembre 2026');
?>
    <h2>Éditeur du site</h2>
    <p>
      Cubarium est un projet étudiant non commercial, réalisé dans le cadre d'une SAÉ du BUT
      à l'IUT du Puy-en-Velay (Université Clermont Auvergne).
    </p>
    <ul>
      <li>Équipe du projet : <p>Lapierre Mathéo, Herrero Mathys, Terris Lilou, Lenny Baremond et Loane Besson</p></li>
      <li>Directeur ou directrice de la publication : Lapierre Mathéo</mark></li>
      <li>Contact : voir la page <a href="contact.php">Contact</a></li>
    </ul>

    <h2>Hébergement</h2>
    <p>
      Le site n'est pour l'instant pas disponnible en ligne.
    </p>

    <h2>Propriété intellectuelle</h2>
    <p>
      Minecraft est une marque de Mojang Studios et Microsoft.
      <span lang="en">Not an official Minecraft product. Not approved by or associated with Mojang or Microsoft.</span>
    </p>
    <p>
      Les textures et modèles de blocs affichés dans la vue 3D proviennent des fichiers du jeu
      et restent la propriété de Mojang Studios. Ils sont chargés à la demande, sans être hébergés par Cubarium.
    </p>
    <p>
      Les tutoriels, descriptions et captures restent la propriété de leurs auteurs. En les publiant,
      ils autorisent Cubarium à les afficher sur le site (voir les <a href="cgu.php">conditions d'utilisation</a>).
    </p>
    <p>
      Polices utilisées : Poppins et Pixelify Sans (licence SIL Open Font License),
      OpenDyslexic (licence SIL Open Font License).
    </p>

    <h2>Données personnelles</h2>
    <p>
      Le traitement de tes données est décrit dans la
      <a href="confidentialite.php">politique de confidentialité</a>.
    </p>
<?php
afficherFinPageTexte();
