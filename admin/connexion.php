<?php
require_once '../config/connexion.php'; 
require_once '../functions.php'; 

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$erreur = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $token_soumis = $_POST['csrf_token'] ?? '';
    if (empty($token_soumis) || !hash_equals($_SESSION['csrf_token'], $token_soumis)) {
        $erreur = "Erreur de sécurité : Jeton CSRF invalide ou expiré.";
    } else {
        
        $email = isset($_POST['email']) ? trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL)) : '';
        $mot_de_passe = $_POST['mot_de_passe'] ?? ''; 

        if (empty($email) || empty($mot_de_passe)) {
            $erreur = "Identifiants incorrects. Veuillez réessayer.";
        } else {
            try {
                $sql = "SELECT id, prenom, mot_de_passe FROM administrateurs WHERE email = :email";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':email' => $email]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
                    
                    session_regenerate_id(true);

                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_prenom'] = $admin['prenom'];
                    
                    unset($_SESSION['csrf_token']);

                    header('Location: dashboard.php');
                    exit();
                } else {
                    $erreur = "Identifiants incorrects. Veuillez réessayer.";
                }
            } catch (PDOException $e) {
                error_log("Erreur de connexion admin : " . $e->getMessage());
                $erreur = "Une erreur technique est survenue.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administration - Portfolio</title>
    <style>
        body { background-color: #121212; color: #ffffff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #1e1e1e; padding: 30px; border-radius: 8px; border: 1px solid #2d2d2d; width: 100%; max-width: 400px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        .login-box h2 { text-align: center; color: #00ff88; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 0.9em; color: #aaaaaa; }
        .form-group input { width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #333; background: #2a2a2a; color: #fff; box-sizing: border-box; }
        .form-group input:focus { border-color: #00ff88; outline: none; }
        .btn-login { width: 100%; padding: 10px; background: #00ff88; color: #000; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1em; margin-top: 10px; }
        .btn-login:hover { background: #00cc6e; }
        .error-msg { background: #ffe6e6; color: #ff4d4d; padding: 10px; border-radius: 4px; font-weight: bold; font-size: 0.9em; text-align: center; margin-bottom: 15px; border-left: 4px solid #ff4d4d; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Connexion Admin</h2>

    <?php if (!empty($erreur)): ?>
        <div class="error-msg"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form action="connexion.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token); ?>">

        <div class="form-group">
            <label for="email">Adresse E-mail</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email); ?>" placeholder="exemple@domaine.com" required>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-login">Se connecter</button>
    </form>
</div>

</body>
</html>