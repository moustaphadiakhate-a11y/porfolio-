<?php
require_once '../../config/connexion.php';
require_once '../../functions.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit();
}

try {
    $sql = "SELECT id, titre, description, image, lien, technologies FROM projets ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $projets = $stmt->fetchAll();
} catch (PDOException $e) {
    $erreur_technique = "Impossible de charger les projets.";
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des Projets</title>
    <style>
       
        body {
            background-color: #0d1117;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        .admin-nav {
            background: #161b22;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #30363d;
        }

        .admin-nav h2 {
            margin: 0;
            color: #00ff88;
            font-size: 20px;
        }

        .admin-nav a {
            color: #ff4d4d;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 15px;
            border: 1px solid #ff4d4d;
            border-radius: 4px;
            transition: 0.3s;
        }

        .admin-nav a:hover {
            background: #ff4d4d;
            color: #fff;
        }

        .admin-nav .a_bar {
            color: #00ff88;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            padding: 8px 15px;
            border: 1px solid #00ff88;
            border-radius: 4px;
            transition: 0.3s;
        }

        .admin-nav .a_bar:hover {
            background: #00ff88;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #161b22;
        }

        th,
        td {
            padding: 15px;
            border: 1px solid #30363d;
            text-align: left;
        }

        .btn-action {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
        }

        .btn-edit {
            background: #58a6ff;
            color: #000;
        }

        .btn-delete {
            background: #f85149;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="admin-nav">
        <h2>Espace Admin — Mon Portfolio</h2>
        <a class="a_bar" href="../dashboard.php">Tableau de bord</a>
        <a class="a_bar" href="../projets/index.php">Projets</a>
        <a class="a_bar" href="../messages/index.php">Messages</a>
        <a class="a_bar" href="../demandes/index.php">Demandes</a>
        <a class="a_bar" href="../utilisateurs/index.php">Utilisateurs</a>
        <a href="../deconnexion.php">Déconnexion sécurisée</a>
    </div>
    <div style="max-width: 1000px; margin: auto;">
        
        <h1>Liste des projets</h1>
        <a href="ajouter.php" style="color: #00ff88;">+ Ajouter un projet</a>
        <table>
            <tr>
                <th>Titre</th>
                <th>Technologies</th>
                <th>Lien</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($projets as $projet): ?>
                <tr>
                    <td><?= echapper($projet['titre']); ?></td>
                    <td><?= echapper($projet['technologies']); ?></td>
                    <td>
                        <?php if (!empty($projet['lien'])): ?>
                            <a href="<?= echapper($projet['lien']); ?>" target="_blank" style="color: #58a6ff;">Lien GitHub</a>
                        <?php else: ?> Aucun <?php endif; ?>
                    </td>
                    <td>
                        <a href="modifier.php?id=<?= (int)$projet['id']; ?>" class="btn-action btn-edit">Modifier</a>
                        <a href="supprimer.php?id=<?= (int)$projet['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Supprimer ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>

</html>