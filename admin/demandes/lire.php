<?php
require_once '../../config/connexion.php';
$pdo->prepare("UPDATE demandes_projet SET lu = 1 WHERE id = ?")->execute([(int)$_GET['id']]);
$stmt = $pdo->prepare("SELECT * FROM demandes_projet WHERE id = ?");
$stmt->execute([(int)$_GET['id']]);
$d = $stmt->fetch();
?>