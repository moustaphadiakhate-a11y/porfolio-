<?php
$hash = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT);
$sql = "INSERT INTO administrateurs (prenom, nom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
$pdo->prepare($sql)->execute([$prenom, $nom, $email, $hash]);
?>