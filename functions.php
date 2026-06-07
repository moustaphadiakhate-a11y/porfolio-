<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Nettoie les espaces inutiles
 * @param string $valeur
 * @return string
 */
function nettoyer(string $valeur): string {
    return trim($valeur);
}

/**
 * Sécurise l'affichage des données contre les failles XSS
 * @param string|null $donnee
 * @return string
 */
function echapper(?string $donnee): string {
    return htmlspecialchars($donnee ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Vérifie si un champ obligatoire n'est pas vide
 * @param string $valeur
 * @return bool
 */
function champ_requis(string $valeur): bool {
    return !empty(trim($valeur));
}

/**
 * Valide le format d'une adresse email
 * @param string $email
 * @return bool
 */
function email_valide(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Récupère la véritable adresse IP du visiteur 
 * @return string
 */
function obtenirAdresseIP(): string {
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $liste_ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($liste_ips[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Enregistre la visite en base de données de manière sécurisée
 * @param PDO $pdo
 * @param string $nomPage
 * @return bool
 */
function enregistrerVisite(PDO $pdo, string $nomPage): bool {
    try {
        $ip = obtenirAdresseIP();
        $sql = "INSERT INTO visites (adresse_ip, page) VALUES (:ip, :page)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':ip'   => $ip,
            ':page' => $nomPage
        ]);
    } catch (PDOException $e) {
        error_log("Erreur journalisation visite : " . $e->getMessage());
        return false;
    }
}

/**
 * Génère un jeton CSRF unique et le stocke en session
 * @return string
 */
function genererTokenCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie la validité du jeton CSRF soumis contre les attaques temporelles
 * @param string|null $tokenRecu
 * @return bool
 */
function verifierTokenCSRF(?string $tokenRecu): bool {
    if (empty($_SESSION['csrf_token']) || empty($tokenRecu)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $tokenRecu);
}
?>