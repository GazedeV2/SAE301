<?php
/**
 * Règlement de la communauté (lien « Règlement » du pied de page).
 */
require_once __DIR__ . '/fonctions/demarrerSession.php';
demarrerSession();
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/constantes.php';
require_once __DIR__ . '/fonctions/chargerPreferences.php';
require_once __DIR__ . '/fonctions/afficherDebutPageTexte.php';
require_once __DIR__ . '/fonctions/afficherFinPageTexte.php';

$idUtilisateur = isset($_SESSION['idUtilisateur']) ? (int) $_SESSION['idUtilisateur'] : null;
$preferences   = chargerPreferences($pdo, $idUtilisateur);

afficherDebutPageTexte($pdo, $idUtilisateur, $preferences, 'Règlement de la communauté', '17 décembre 2026');
?>
    <p class="texte__intro">
      Cubarium est un espace de partage entre joueurs de Minecraft. Pour que chacun s'y sente bien,
      merci de respecter ces quelques règles. Elles s'appliquent aux tutoriels, aux titres,
      aux descriptions, aux captures, aux vidéos et aux pseudos.
    </p>

    <h2>1. Respecter les autres</h2>
    <ul>
      <li>Pas d'insultes, de harcèlement, de moqueries ou de propos discriminatoires.</li>
      <li>Pas de contenu violent, choquant, sexuel ou interdit aux mineurs : le site est ouvert à tous les âges.</li>
      <li>Pas de publicité, de spam ni de liens vers des sites douteux.</li>
    </ul>

    <h2>2. Partager ses propres créations</h2>
    <ul>
      <li>Ne publie que des constructions que tu as réalisées toi-même, ou dont tu as l'accord de l'auteur.</li>
      <li>Si tu t'inspires du travail de quelqu'un d'autre, cite-le dans la description.</li>
      <li>Les vidéos intégrées doivent être les tiennes ou concerner directement ta construction.</li>
    </ul>

    <h2>3. Publier des tutoriels utiles</h2>
    <ul>
      <li>Donne un titre clair et une description qui aide à reproduire la construction.</li>
      <li>Indique honnêtement la difficulté, la taille et le temps de construction.</li>
      <li>Les fichiers <code>.nbt</code> doivent correspondre à la construction présentée
          (<?= TAILLE_MAX_NBT / 1024 / 1024 ?> Mo maximum).</li>
      <li>Les captures doivent montrer ta construction (<?= TAILLE_MAX_IMAGE / 1024 / 1024 ?> Mo maximum chacune).</li>
    </ul>

    <h2>4. Signaler plutôt que répondre</h2>
    <p>
      Si un tutoriel ou un membre ne respecte pas ce règlement, utilise le bouton <strong>Signaler</strong>
      plutôt que de répondre toi-même. Un tutoriel signalé <?= SEUIL_MASQUAGE ?> fois est masqué
      automatiquement, le temps qu'un administrateur l'examine.
    </p>

    <h2>5. Sanctions</h2>
    <p>Selon la gravité, l'équipe de modération peut :</p>
    <ul>
      <li>masquer ou supprimer un tutoriel ;</li>
      <li>envoyer un avertissement (tu le reçois dans tes notifications) ;</li>
      <li>suspendre un compte : ses tutoriels ne sont alors plus visibles.</li>
    </ul>
    <p>
      Si tu penses qu'une décision est une erreur, écris-nous depuis la page <a href="contact.php">Contact</a>.
    </p>
<?php
afficherFinPageTexte();
