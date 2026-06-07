<?php 
require_once '../config/connexion.php'; 
require_once '../functions.php';        

enregistrerVisite($pdo, 'Page Contact (pages/contact.php)');


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token_session = $_SESSION['csrf_token'];

$erreurs = [];
$succes_contact = false;
$succes_projet = false;

$nom = $email = $message = "";
$nom_p = $email_p = $type_p = $desc_p = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $token_soumis = $_POST['csrf_token'] ?? '';
    
    if (empty($token_soumis) || !hash_equals($csrf_token_session, $token_soumis)) {
        $erreurs['csrf'] = "Erreur de sécurité : Jeton CSRF invalide ou expiré.";
    } else {

        if (isset($_POST['btn_contact'])) {
            $nom     = nettoyer($_POST['nom'] ?? '');
            $email   = nettoyer($_POST['email'] ?? '');
            $message = nettoyer($_POST['message'] ?? '');

            if (!champ_requis($nom))     $erreurs['nom'] = "Le nom est obligatoire.";
            if (!email_valide($email))   $erreurs['email'] = "L'adresse e-mail est invalide.";
            if (!champ_requis($message)) $erreurs['msg'] = "Veuillez saisir votre message.";

            if (empty($erreurs)) {
                try {
                    $sql = "INSERT INTO messages_contact (nom, email, message, lu, date_envoi) 
                            VALUES (:nom, :email, :message, 0, NOW())";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':nom'     => $nom,
                        ':email'   => $email,
                        ':message' => $message
                    ]);

                    $succes_contact = true;
                    $nom = $email = $message = ""; 
                    
                    
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    $csrf_token_session = $_SESSION['csrf_token'];
                } catch (PDOException $e) {
                    error_log("Erreur SQL messages_contact : " . $e->getMessage());
                    $erreurs['global'] = "Une erreur technique est survenue lors de l'enregistrement de votre message.";
                }
            }
        }

       
        if (isset($_POST['btn_projet'])) {
            $nom_p   = nettoyer($_POST['nom_projet'] ?? '');
            $email_p = nettoyer($_POST['email_projet'] ?? '');
            $type_p  = nettoyer($_POST['type_projet'] ?? '');
            $desc_p  = nettoyer($_POST['description'] ?? '');

            if (!champ_requis($nom_p))   $erreurs['nom_p'] = "Votre nom ou entreprise est requis.";
            if (!email_valide($email_p)) $erreurs['email_p'] = "Email de contact non valide.";
            if (empty($type_p))          $erreurs['type_p'] = "Merci de choisir un type de projet.";
            if (!champ_requis($desc_p))  $erreurs['desc_p'] = "La description technique est requise.";

            if (empty($erreurs)) {
                try {
                   
                    $sql = "INSERT INTO demandes_projet (nom, email, type_projet, description, budget, lu, date_demande) 
                            VALUES (:nom, :email, :type_projet, :description, :budget, 0, NOW())";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':nom'         => $nom_p,
                        ':email'       => $email_p,
                        ':type_projet' => $type_p,
                        ':description' => $desc_p,
                        ':budget'      => null
                    ]);

                    $succes_projet = true;
                    
                    $recap = [
                        'nom'  => $nom_p,
                        'type' => $type_p
                    ];
                    
                    $nom_p = $email_p = $type_p = $desc_p = ""; 
                    
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    $csrf_token_session = $_SESSION['csrf_token'];
                } catch (PDOException $e) {
                    error_log("Erreur SQL demandes_projet : " . $e->getMessage());
                    $erreurs['global'] = "Une erreur technique est survenue lors du dépôt de votre demande.";
                }
            }
        }
    }
}

require '../composants/navigation.php'; 
?>

<main class="content">
    <h1>Contact</h1>
    
    <?php if (isset($erreurs['csrf'])): ?>
        <p class="erreur" style="display:block; text-align:center; font-weight:bold; padding:10px; background:#ffe6e6; border-radius:4px; color:#ff4d4d;"><?= echapper($erreurs['csrf']) ?></p>
    <?php endif; ?>
    <?php if (isset($erreurs['global'])): ?>
        <p class="erreur" style="display:block; text-align:center; font-weight:bold; padding:10px; background:#ffe6e6; border-radius:4px; color:#ff4d4d;"><?= echapper($erreurs['global']) ?></p>
    <?php endif; ?>
    
    <div class="contact-container">
        
        <div class="contact-section">
            <?php if ($succes_contact): ?>
                <p class="msg-succes" style="background:#00ff88; color:black; padding:10px; border-radius:4px; font-weight:bold;">Votre message a été envoyé et sauvegardé avec succès !</p>
            <?php endif; ?>

            <p>Pour toute information générale ou collaboration :</p>
            
            <form action="contact.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= echapper($csrf_token_session); ?>">

                <input type="text" name="nom" placeholder="Nom complet" value="<?= echapper($nom) ?>">
                <?php if (isset($erreurs['nom'])): ?>
                    <span class="erreur"><?= echapper($erreurs['nom']) ?></span>
                <?php endif; ?>

                <input type="email" name="email" placeholder="Email" value="<?= echapper($email) ?>">
                <?php if (isset($erreurs['email'])): ?>
                    <span class="erreur"><?= echapper($erreurs['email']) ?></span>
                <?php endif; ?>

                <textarea name="message" placeholder="Votre message"><?= echapper($message) ?></textarea>
                <?php if (isset($erreurs['msg'])): ?>
                    <span class="erreur"><?= echapper($erreurs['msg']) ?></span>
                <?php endif; ?>

                <button type="submit" name="btn_contact">Envoyer le message</button>
            </form>
        </div>

        <hr>

        <div class="contact-section">
            <h2>Demande de projet</h2>
            
            <?php if ($succes_projet): ?>
                <div class="recap-projet" style="background:#00ff88; color:black; padding:10px; border-radius:4px; font-weight:bold;">
                    <p><strong>Demande reçue et enregistrée !</strong></p>
                    <p>Client : <?= echapper($recap['nom']) ?> | Type : <?= echapper($recap['type']) ?></p>
                </div>
            <?php endif; ?>

            <p>Besoin d'une solution web, IoT ou d'une expertise réseau ?</p>
            
            <form action="contact.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= echapper($csrf_token_session); ?>">

                <input type="text" name="nom_projet" placeholder="Votre nom ou entreprise" value="<?= echapper($nom_p) ?>">
                <?php if (isset($erreurs['nom_p'])): ?>
                    <span class="erreur"><?= echapper($erreurs['nom_p']) ?></span>
                <?php endif; ?>

                <input type="email" name="email_projet" placeholder="Email de contact" value="<?= echapper($email_p) ?>">
                <?php if (isset($erreurs['email_p'])): ?>
                    <span class="erreur"><?= echapper($erreurs['email_p']) ?></span>
                <?php endif; ?>

                <select name="type_projet">
                    <option value="" disabled <?= ($type_p == '') ? 'selected' : '' ?>>Nature du projet</option>
                    <option value="Développement Web" <?= ($type_p == 'Développement Web') ? 'selected' : '' ?>>Développement Web Full-Stack</option>
                    <option value="Solution IoT" <?= ($type_p == 'Solution IoT') ? 'selected' : '' ?>>Solution IoT (ESP32/Arduino)</option>
                    <option value="Sécurité Réseau" <?= ($type_p == 'Sécurité Réseau') ? 'selected' : '' ?>>Audit & Sécurité Réseau</option>
                </select>
                <?php if (isset($erreurs['type_p'])): ?>
                    <span class="erreur"><?= echapper($erreurs['type_p']) ?></span>
                <?php endif; ?>

                <textarea name="description" placeholder="Objectifs techniques..."><?= echapper($desc_p) ?></textarea>
                <?php if (isset($erreurs['desc_p'])): ?>
                    <span class="erreur"><?= echapper($erreurs['desc_p']) ?></span>
                <?php endif; ?>

                <button type="submit" name="btn_projet">Envoyer la demande</button>
            </form>
        </div>
    </div>

    <div class="social-links">
        <h3>Coordonnées directes</h3>
        <p>Dakar, Sénégal</p>
        <p>diakhatemoustapha2002@gmail.com</p>
        <div class="links">
            <a href="https://linkedin.com/in/moustapha-diakhate" target="_blank">LinkedIn</a> | 
            <a href="https://github.com/moustaphadiakhate-a11y" target="_blank">GitHub</a>
        </div>
    </div>
</main>

<?php 
require '../composants/pied-de-page.php'; 
?>