<?php
require_once '../../config/connexion.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM projets WHERE id = ?";
    $pdo->prepare($sql)->execute([$id]);
}

header('Location: index.php');
exit();