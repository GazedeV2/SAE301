<?php
/**
 * Conditions générales d'utilisation (lien « CGU » du pied de page).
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

afficherDebutPageTexte($pdo, $idUtilisateur, $preferences, "Conditions d'utilisation", '17 décembre 2026');
?>
    <p class="texte__intro">
      En utilisant Cubarium, tu acceptes les conditions ci-dessous. Elles complètent le
      <a href="reglement.php">règlement de la communauté</a>.
    </p>

    <h2>1. Objet du site</h2>
    <p>
      Cubarium permet de consulter et de partager des tutoriels de constructions Minecraft,
      avec une vue 3D couche par couche. C'est un projet étudiant, gratuit et sans publicité.
    </p>

    <h2>2. Compte</h2>
    <ul>
      <li>Tu peux consulter les tutoriels sans compte. Un compte est nécessaire pour publier,
          aimer, mettre en favori ou signaler.</li>
      <li>Tu es responsable de ton mot de passe et de ce qui est publié depuis ton compte.</li>
      <li>Ton pseudo ne doit pas usurper l'identité de quelqu'un ni enfreindre le règlement.</li>
    </ul>

    <h2>3. Contenus publiés</h2>
    <ul>
      <li>Tu restes propriétaire de tes tutoriels, captures et fichiers <code>.nbt</code>.</li>
      <li>En les publiant, tu autorises Cubarium à les afficher gratuitement sur le site
          tant qu'ils y sont en ligne.</li>
      <li>Tu garantis avoir le droit de publier ces contenus (création personnelle ou accord de l'auteur).</li>
      <li>Les vidéos YouTube intégrées restent soumises aux conditions de YouTube.</li>
    </ul>

    <h2>4. Modération</h2>
    <p>
      Un contenu signalé <?= SEUIL_MASQUAGE ?> fois est masqué automatiquement en attendant
      d'être examiné. L'équipe peut supprimer un contenu ou suspendre un compte qui ne respecte
      pas ces conditions ou le règlement.
    </p>

    <h2>5. Disponibilité et responsabilité</h2>
    <p>
      Le site étant un projet étudiant, il peut être modifié, interrompu ou fermé à tout moment,
      sans préavis. Pense à garder une copie de tes fichiers. L'équipe n'est pas responsable
      des contenus publiés par les membres.
    </p>

    <h2>6. Marques</h2>
    <p>
      Minecraft est une marque de Mojang Studios et Microsoft.
      <span lang="en">Not an official Minecraft product. Not approved by or associated with Mojang or Microsoft.</span>
    </p>

    <h2>7. Questions</h2>
    <p>Pour toute question sur ces conditions, passe par la page <a href="contact.php">Contact</a>.</p>
<?php
afficherFinPageTexte();
