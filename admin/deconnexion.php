<?php
// 1. Initialiser la session pour pouvoir la manipuler
session_start();

// 2. Vider toutes les variables de session actives
$_SESSION = array();

// 3. Détruire le cookie de session dans le navigateur (Sécurité ++ demandée par les standards)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Détruire définitivement la session sur le serveur
session_destroy();

// 5. Redirection immédiate vers la page de connexion publique de l'admin
header("Location: connexion.php");
exit();