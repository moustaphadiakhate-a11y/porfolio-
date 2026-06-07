<?php
require_once '../config/connexion.php';
require_once '../functions.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: connexion.php');
    exit();
}

$admin_prenom = $_SESSION['admin_prenom'];

try {

    $totalProjets = $pdo->query("SELECT COUNT(*) FROM projets")->fetchColumn();

    $messagesNonLus = $pdo->query("SELECT COUNT(*) FROM messages_contact WHERE lu = 0")->fetchColumn();

    $demandesNonLues = $pdo->query("SELECT COUNT(*) FROM demandes_projet WHERE lu = 0")->fetchColumn();

    $totalVisites = $pdo->query("SELECT COUNT(*) FROM visites")->fetchColumn();

    $sqlDemandes = "SELECT id, nom, type_projet, date_demande, lu FROM demandes_projet ORDER BY id DESC LIMIT 5";
    $recentesDemandes = $pdo->query($sqlDemandes)->fetchAll();

    $sqlVisites = "SELECT id, adresse_ip, page, date_visite FROM visites ORDER BY id DESC LIMIT 5";
    $recentesVisites = $pdo->query($sqlVisites)->fetchAll();
} catch (PDOException $e) {
    error_log("Erreur de chargement du dashboard : " . $e->getMessage());
    $erreur_technique = "Impossible de charger l'intégralité des statistiques.";
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Administration</title>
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

        .container {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-msg {
            margin-bottom: 30px;
        }

        .welcome-msg h1 {
            font-size: 28px;
            margin: 0 0 5px 0;
        }

        .welcome-msg span {
            color: #00ff88;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #161b22;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #30363d;
            text-align: center;
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #8b949e;
            text-transform: uppercase;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #00ff88;
        }

        .stat-card .number.alert {
            color: #ff9900;
        }

        .dashboard-sections {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(480px, 1fr));
            gap: 30px;
        }

        .section-box {
            background: #161b22;
            border-radius: 8px;
            border: 1px solid #30363d;
            padding: 20px;
        }

        .section-box h2 {
            margin-top: 0;
            font-size: 18px;
            color: #ffffff;
            border-bottom: 1px solid #30363d;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #30363d;
        }

        th {
            color: #8b949e;
            font-weight: 600;
        }

        td {
            color: #c9d1d9;
        }

        .badge-status {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-unread {
            background: rgba(255, 153, 0, 0.15);
            color: #ff9900;
            border: 1px solid #ff9900;
        }

        .status-read {
            background: rgba(0, 255, 136, 0.15);
            color: #00ff88;
            border: 1px solid #00ff88;
        }
    </style>
</head>

<body>

    <div class="admin-nav">
        <h2>Espace Admin — Mon Portfolio</h2>
        <a class="a_bar" href="dashboard.php">Tableau de bord</a>
        <a class="a_bar" href="projets/index.php">Projets</a>
        <a class="a_bar" href="messages/index.php">Messages</a>
        <a class="a_bar" href="demandes/index.php">Demandes</a>
        <a class="a_bar" href="utilisateurs/index.php">Utilisateurs</a>
        <a href="deconnexion.php">Déconnexion sécurisée</a>
    </div>

    <div class="container">

        <div class="welcome-msg">
            <h1>Bienvenue, <span><?= echapper($admin_prenom); ?></span> 👋</h1>
            <p style="color: #8b949e; margin: 0;">Voici l'état actuel de votre plateforme et de vos interactions de projet.</p>
        </div>

        <?php if (isset($erreur_technique)): ?>
            <p style="color: #ff4d4d; background: rgba(255,77,77,0.1); padding: 15px; border-radius: 5px; border: 1px solid #ff4d4d;"><?= echapper($erreur_technique) ?></p>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Projets Publiés</h3>
                <div class="number"><?= (int)$totalProjets; ?></div>
            </div>
            <div class="stat-card">
                <h3>Messages Contact</h3>
                <div class="number <?= $messagesNonLus > 0 ? 'alert' : ''; ?>"><?= (int)$messagesNonLus; ?> <span style="font-size: 14px; color:#8b949e;">non lus</span></div>
            </div>
            <div class="stat-card">
                <h3>Demandes de projet</h3>
                <div class="number <?= $demandesNonLues > 0 ? 'alert' : ''; ?>"><?= (int)$demandesNonLues; ?> <span style="font-size: 14px; color:#8b949e;">non lues</span></div>
            </div>
            <div class="stat-card">
                <h3>Visites Totales</h3>
                <div class="number" style="color: #58a6ff;"><?= (int)$totalVisites; ?></div>
            </div>
        </div>

        <div class="dashboard-sections">

            <div class="section-box">
                <h2>Demandes de projet récentes</h2>
                <?php if (!empty($recentesDemandes)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Client / Entreprise</th>
                                <th>Type</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentesDemandes as $demande): ?>
                                <tr>
                                    <td><?= echapper($demande['nom']); ?></td>
                                    <td><?= echapper($demande['type_projet']); ?></td>
                                    <td>
                                        <?php if ($demande['lu'] == 0): ?>
                                            <span class="badge-status status-unread">Nouveau</span>
                                        <?php else: ?>
                                            <span class="badge-status status-read">Traité</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #8b949e; font-size: 14px; margin-top: 15px;">Aucune demande déposée pour le moment.</p>
                <?php endif; ?>
            </div>

            <div class="section-box">
                <h2>Journal des dernières visites</h2>
                <?php if (!empty($recentesVisites)): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Adresse IP</th>
                                <th>Page consultée</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentesVisites as $visite): ?>
                                <tr>
                                    <td style="font-family: monospace; color: #58a6ff;"><?= echapper($visite['adresse_ip']); ?></td>
                                    <td><?= echapper($visite['page']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #8b949e; font-size: 14px; margin-top: 15px;">Aucun historique de visite enregistré.</p>
                <?php endif; ?>
            </div>

        </div>

    </div>

</body>

</html>