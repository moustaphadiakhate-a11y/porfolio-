<?php
if (!empty($_POST['mot_de_passe'])) {
    $hash = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT);
    $sql = "UPDATE administrateurs SET prenom=?, nom=?, email=?, mot_de_passe=? WHERE id=?";
    $pdo->prepare($sql)->execute([$prenom, $nom, $email, $hash, $id]);
} else {
    $sql = "UPDATE administrateurs SET prenom=?, nom=?, email=? WHERE id=?";
    $pdo->prepare($sql)->execute([$prenom, $nom, $email, $id]);
}
?>