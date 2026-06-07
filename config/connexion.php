<?php

define('DB_HOST', 'sql210.infinityfree.com'); // En local, l'hôte est toujours localhost
define('DB_NAME', 'if0_41923488_portfolio'); // Le nom que tu as donné à ta base dans phpMyAdmin
define('DB_USER', 'if0_41923488');      // L'utilisateur par défaut de XAMPP
define('DB_PASS', 'Tivaone87213');          // Le mot de passe par défaut de XAMPP est vide

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
        PDO::ATTR_EMULATE_PREPARES   => false,                    
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    error_log("Erreur PDO : " . $e->getMessage());
    
    die("Désolé, un problème technique est survenu. Veuillez réessayer plus tard.");
}
?>