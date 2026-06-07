<?php
require_once '../../config/connexion.php';
require_once '../../functions.php';
if (empty($_SESSION['admin_id'])) { header('Location: ../connexion.php'); exit(); }

$demandes = $pdo->query("SELECT * FROM demandes_projet ORDER BY lu ASC, id DESC")->fetchAll();
?>