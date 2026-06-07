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

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Erreur de sécurité : Jeton CSRF invalide.');
    }

    $titre = nettoyer($_POST['titre']);
    $description = nettoyer($_POST['description']);
    $technologies = nettoyer($_POST['technologies']);
    $lien = nettoyer($_POST['lien']);

    $stmt = $pdo->prepare("SELECT image FROM projets WHERE id = ?");
    $stmt->execute([$id]);
    $projetActuel = $stmt->fetch();

    if (!empty($_FILES['image']['name'])) {
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $nom_fichier = uniqid('proj_') . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../../images/projets/' . $nom_fichier)) {
                if ($projetActuel && file_exists('../../images/projets/' . $projetActuel['image'])) {
                    unlink('../../images/projets/' . $projetActuel['image']);
                }

                $sql = "UPDATE projets SET titre=?, description=?, technologies=?, lien=?, image=? WHERE id=?";
                $pdo->prepare($sql)->execute([$titre, $description, $technologies, $lien, $nom_fichier, $id]);
            }
        }
    } else {
        $sql = "UPDATE projets SET titre=?, description=?, technologies=?, lien=? WHERE id=?";
        $pdo->prepare($sql)->execute([$titre, $description, $technologies, $lien, $id]);
    }
    
    header('Location: index.php?succes=1');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
$stmt->execute([$id]);
$projet = $stmt->fetch();

if (!$projet) {
    die("Projet introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le projet</title>
    <style>
        body { background: #0d1117; color: #fff; font-family: sans-serif; padding: 40px; }
        .form-box { background: #161b22; padding: 25px; border-radius: 8px; max-width: 600px; margin: auto; border: 1px solid #30363d; }
        input, textarea { width: 100%; margin: 10px 0; padding: 10px; background: #0d1117; border: 1px solid #30363d; color: #fff; box-sizing: border-box; }
        .btn { background: #58a6ff; color: #000; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-weight: bold; width: 100%; }
    </style>
</head>
<body>
    <div class="form-box">
        <h1>Modifier : <?= echapper($projet['titre']) ?></h1>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            <input type="text" name="titre" value="<?= echapper($projet['titre']) ?>" required>
            <textarea name="description" rows="5"><?= echapper($projet['description']) ?></textarea>
            <input type="text" name="technologies" value="<?= echapper($projet['technologies']) ?>">
            <input type="url" name="lien" value="<?= echapper($projet['lien']) ?>">
            
            <p>Image actuelle : <br><img src="../../images/projets/<?= echapper($projet['image']) ?>" width="100"></p>
            <input type="file" name="image">
            
            <button type="submit" class="btn">Enregistrer les modifications</button>
        </form>
    </div>
</body>
</html>