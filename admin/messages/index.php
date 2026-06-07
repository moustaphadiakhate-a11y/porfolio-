<?php
require_once '../../config/connexion.php';
require_once '../../functions.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ../connexion.php');
    exit();
}

$messages = $pdo->query("SELECT * FROM messages_contact ORDER BY lu ASC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des messages</title>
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
    <h1>Messages reçus</h1>
    <table border="1" style="border-collapse:collapse; width:100%; border-color:#30363d;">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
        <?php foreach ($messages as $m): ?>
            <tr>
                <td><?= echapper($m['nom']) ?></td>
                <td><?= echapper($m['email']) ?></td>
                <td><?= echapper($m['date_envoi']) ?></td>
                <td><?= $m['lu'] == 0 ? '<b>Nouveau</b>' : 'Lu' ?></td>
                <td>
                    <a href="lire.php?id=<?= $m['id'] ?>">Lire</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>