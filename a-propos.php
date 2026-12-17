<?php
/**
 * À propos : le projet et Le Puy-en-Velay (lien du pied de page).
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/afficherDebutPageTexte.php';
require_once __DIR__ . '/fonctions/afficherFinPageTexte.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$preferences   = chargerPreferences($pdo, $idUtilisateur);

afficherDebutPageTexte($pdo, $idUtilisateur, $preferences, 'À propos');
?>
    <h2>Le projet</h2>
    <p>
      Cubarium est un site de tutoriels de constructions Minecraft. Chaque construction se
      découvre en 3D, couche par couche, avec la liste des blocs nécessaires, pour pouvoir la
      reproduire facilement dans son propre monde.
    </p>
    <p>
      C'est un projet étudiant non commercial : pas de publicité, pas d'abonnement.
    </p>

    <h2>Le Puy-en-Velay</h2>
    <p>
      Le site a été réalisé dans le cadre d'une SAÉ du BUT à l'IUT du Puy-en-Velay
      (Université Clermont Auvergne), en Haute-Loire.
    </p>

    <h2>L'équipe</h2>
    <p>Lapierre Mathéo, Herrero Mathys, Terris Lilou, Lenny Baremond et Loane Besson</p>

    <h2>Une question ?</h2>
    <p>Rendez-vous sur la page <a href="contact.php">Contact</a>.</p>
<?php
afficherFinPageTexte();
