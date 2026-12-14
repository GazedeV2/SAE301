<?php
require_once __DIR__ . '/estPseudoValide.php';
require_once __DIR__ . '/estMotDePasseValide.php';
require_once __DIR__ . '/pseudoDisponible.php';
require_once __DIR__ . '/emailDisponible.php';

/**
 * Vérifie le formulaire d'inscription.
 * Renvoie les erreurs par champ : ['pseudo' => 'Ce pseudo est déjà pris…', …]
 * (tableau vide si tout est correct).
 */
function validerInscription(PDO $pdo, string $email, string $pseudo, string $motDePasse, bool $cgu): array
{
    $erreurs = [];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
        $erreurs['email'] = 'Adresse e-mail invalide.';
    } elseif (!emailDisponible($pdo, $email)) {
        $erreurs['email'] = 'Un compte existe déjà avec cette adresse. Connecte-toi à gauche.';
    }

    if (!estPseudoValide($pseudo)) {
        $erreurs['pseudo'] = '3 à 20 caractères : lettres sans accent, chiffres et _ uniquement.';
    } elseif (!pseudoDisponible($pdo, $pseudo)) {
        $erreurs['pseudo'] = 'Ce pseudo est déjà pris. Essaie-en un autre.';
    }

    if (!estMotDePasseValide($motDePasse)) {
        $erreurs['motDePasse'] = '8 caractères minimum, avec au moins une lettre et un chiffre.';
    }

    if (!$cgu) {
        $erreurs['cgu'] = 'Tu dois accepter les CGU et la politique de confidentialité.';
    }

    return $erreurs;
}
