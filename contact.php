<?php
/**
 * Contact (lien du pied de page).
 * Pas de formulaire : le site n'envoie pas d'e-mails, on donne donc directement l'adresse de l'équipe.
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/afficherDebutPageTexte.php';
require_once __DIR__ . '/fonctions/afficherFinPageTexte.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$preferences   = chargerPreferences($pdo, $idUtilisateur);

afficherDebutPageTexte($pdo, $idUtilisateur, $preferences, 'Contact');
?>
    <p class="texte__intro">Une question, un bug, une décision de modération à contester ? Écris-nous.</p>

    <h2>Par e-mail</h2>
    <p>matheo.lapierre07@gmail.com</p>

    <h2>Signaler un contenu</h2>
    <p>
      Pour un tutoriel ou un membre qui ne respecte pas le <a href="reglement.php">règlement</a>,
      utilise plutôt le bouton <strong>Signaler</strong> sur sa page : c'est plus rapide.
    </p>

    <h2>Tes données</h2>
    <p>
      Pour exercer tes droits sur tes données, consulte la
      <a href="confidentialite.php">politique de confidentialité</a>.
    </p>
<?php
afficherFinPageTexte();
