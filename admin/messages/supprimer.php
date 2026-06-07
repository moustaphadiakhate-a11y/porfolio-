<?php
require_once '../../config/connexion.php';
require_once '../../functions.php';

if (empty($_SESSION['admin_id'])) { exit('Accès refusé'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Erreur CSRF');
    }

    $id = (int)$_POST['id'];
    $pdo->prepare("DELETE FROM messages_contact WHERE id = ?")->execute([$id]);
}

header('Location: index.php');
exit();