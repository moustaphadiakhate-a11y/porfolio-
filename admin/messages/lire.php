<?php
require_once '../../config/connexion.php';
require_once '../../functions.php';

if (empty($_SESSION['admin_id'])) { header('Location: ../connexion.php'); exit(); }

$id = (int)($_GET['id'] ?? 0);

$pdo->prepare("UPDATE messages_contact SET lu = 1 WHERE id = ?")->execute([$id]);

$stmt = $pdo->prepare("SELECT * FROM messages_contact WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();

if (!$msg) { die("Message introuvable."); }
?>
<!DOCTYPE html>
<html lang="fr">
<body style="background:#0d1117; color:#fff; padding:40px;">
    <h1>Message de <?= echapper($msg['nom']) ?></h1>
    <p><strong>Email :</strong> <?= echapper($msg['email']) ?></p>
    <div style="background:#161b22; padding:20px; border-radius:8px;">
        <?= nl2br(echapper($msg['message'])) ?>
    </div>
    <br>
    <a href="index.php">Retour</a>
</body>
</html>