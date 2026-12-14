<?php
declare(strict_types=1);

/* ==========================================================
   config.php — connexion à la base de données
   À inclure dans chaque page avec : require_once __DIR__ . '/config.php';
   ========================================================== */

// --- À MODIFIER avec vos identifiants ---
const DB_HOST    = 'localhost';
const DB_NAME    = 'cubariumbdd.sql';
const DB_USER    = 'root';
const DB_PASS    = '';
const DB_CHARSET = 'utf8mb4';

/**
 * Retourne l'unique connexion PDO (créée à la première utilisation).
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // On journalise l'erreur sans l'afficher (elle pourrait révéler des identifiants)
            error_log('Erreur de connexion BDD : ' . $e->getMessage());
            http_response_code(500);
            exit('Connexion à la base de données impossible.');
        }
    }

    return $pdo;
}

/**
 * Échappe une valeur avant de l'afficher en HTML (protection XSS).
 */
function e(?string $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}