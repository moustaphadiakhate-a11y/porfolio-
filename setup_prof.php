<?php
require_once 'config/connexion.php';

$email = 'el.hadji.ahmadou.cherif.diouf@gmail.com';
$plain_password = 'ESTM_Prof_2026!';

// Hash the password
$hashed_password = password_hash($plain_password, PASSWORD_BCRYPT);

try {
    $sql = "UPDATE administrateurs SET mot_de_passe = :mot_de_passe WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':mot_de_passe' => $hashed_password,
        ':email' => $email
    ]);
    
    if ($stmt->rowCount() > 0) {
        echo "✅ Mot de passe mis à jour avec succès!<br>";
        echo "Email: <code>$email</code><br>";
        echo "Mot de passe: <code>$plain_password</code><br>";
        echo "<p style='color:red;'><b>IMPORTANT:</b> Supprimez ce fichier immédiatement après lecture.</p>";
    } else {
        echo "❌ Administrateur non trouvé.";
    }
} catch (PDOException $e) {
    die("Erreur: " . $e->getMessage());
}
?>
