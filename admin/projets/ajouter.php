<?php
require_once '../../config/connexion.php';
require_once '../../functions.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Erreur de sécurité : Jeton CSRF invalide.');
    }

    $titre = nettoyer($_POST['titre'] ?? '');
    $description = nettoyer($_POST['description'] ?? '');
    $technologies = nettoyer($_POST['technologies'] ?? '');
    $lien = nettoyer($_POST['lien'] ?? '');

    if (!empty($_FILES['image']['name'])) {
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $nom_fichier = uniqid('proj_') . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../../images/projets/' . $nom_fichier)) {
                
                $sql = "INSERT INTO projets (titre, description, image, lien, technologies) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$titre, $description, $nom_fichier, $lien, $technologies]);
                
                $succes = "Projet ajouté avec succès ! <a href='index.php'>Retour à la liste</a>";
            } else {
                $erreur = "Erreur lors de l'upload du fichier.";
            }
        } else {
            $erreur = "Format d'image invalide (jpg, jpeg, png, webp, gif autorisés).";
        }
    } else {
        $erreur = "Veuillez sélectionner une image.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un projet</title>
    <style>
        body { background: #0d1117; color: #fff; font-family: sans-serif; padding: 40px; }
        .form-box { background: #161b22; padding: 25px; border-radius: 8px; max-width: 500px; margin: auto; border: 1px solid #30363d; }
        input, textarea { width: 100%; margin: 10px 0; padding: 8px; box-sizing: border-box; background: #0d1117; border: 1px solid #30363d; color: #fff; }
        .btn { background: #238636; color: #fff; border: none; padding: 10px; cursor: pointer; width: 100%; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h1>Ajouter un projet</h1>
        <?php if($erreur) echo "<p style='color:#ff4d4d;'>$erreur</p>"; ?>
        <?php if($succes) echo "<p style='color:#00ff88;'>$succes</p>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <input type="text" name="titre" placeholder="Titre" required>
            <textarea name="description" placeholder="Description" rows="4"></textarea>
            <input type="text" name="technologies" placeholder="Technologies (ex: PHP, MySQL)">
            <input type="url" name="lien" placeholder="Lien vers le projet (URL)">
            <label>Image du projet :</label>
            <input type="file" name="image" required>
            
            <button type="submit" class="btn">Enregistrer le projet</button>
        </form>
    </div>
</body>
</html>