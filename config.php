<?php
/**
 * Connexion à la base de données cubariumbdd (PDO).
 * À inclure avec : require_once __DIR__ . '/bdd.php';
 */

$hote         = 'localhost';
$base         = 'cubariumbdd';
$utilisateur  = 'root';
$mot_de_passe = '';   // vide par défaut avec XAMPP

try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $mot_de_passe,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // vraies requêtes préparées côté MariaDB
        ]
    );
} catch (PDOException $e) {
    // En développement local uniquement : affiche l'erreur pour déboguer.
    // À ne jamais laisser ainsi une fois le site mis en ligne.
    die('Connexion à la base de données impossible : ' . $e->getMessage());
}