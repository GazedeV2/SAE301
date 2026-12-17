<?php
/**
 * Vérifie l'adresse e-mail et le mot de passe.
 * Renvoie l'utilisateur (idUtilisateur, pseudo, estSuspendu) ou null si c'est incorrect.
 */
function verifierIdentifiants(PDO $pdo, string $email, string $motDePasse): ?array
{
    $req = $pdo->prepare('SELECT idUtilisateur, pseudo, mdp, estSuspendu FROM utilisateur WHERE email = ?');
    $req->execute([$email]);
    $utilisateur = $req->fetch();

    if (!$utilisateur) {
        // On vérifie quand même un mot de passe factice : la réponse prend le même temps,
        // ce qui empêche de deviner quelles adresses ont un compte.
        password_verify($motDePasse, '$2y$10$7WFDxgW1ANyQ3gJZQKjamOwdwrHRhrFJ824VVkjiMAljy.uuv0XNu');
        return null;
    }
    if (!password_verify($motDePasse, $utilisateur['mdp'])) {
        return null;
    }

    // Si PHP utilise un algorithme plus récent, on met l'empreinte à jour
    if (password_needs_rehash($utilisateur['mdp'], PASSWORD_DEFAULT)) {
        $pdo->prepare('UPDATE utilisateur SET mdp = ? WHERE idUtilisateur = ?')
            ->execute([password_hash($motDePasse, PASSWORD_DEFAULT), $utilisateur['idUtilisateur']]);
    }

    unset($utilisateur['mdp']);
    return $utilisateur;
}
