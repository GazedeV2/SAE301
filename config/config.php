<?php
    $host='localhost';
    $port=3306;
    $dbname='cubariumbdd';
    $user='root';
    $password='';
    $encodage='utf8mb4';

    // Data Source Name
    $dsn='mysql:host='.$host.';port='.$port.';dbname='.$dbname.';charset='.$encodage;

    // Options PDO
    $options = array(
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES '.$encodage,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,        // pour afficher les erreurs
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC    // fetch assoc par défaut
);

    // Connexion à la base, utilisée par toutes les pages ($pdo)
    $pdo = new PDO($dsn, $user, $password, $options);
?>
