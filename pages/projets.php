<?php 
require_once '../config/connexion.php'; 
require_once '../functions.php';

enregistrerVisite($pdo, 'Page Projets (pages/projets.php)');

$mot_cle = isset($_GET['q']) ? nettoyer($_GET['q']) : '';

try {
    if ($mot_cle !== '') {
        
        $sql = "SELECT * FROM projets WHERE titre LIKE :q_titre OR description LIKE :q_desc OR technologies LIKE :q_tech ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        
        $recherche = "%" . $mot_cle . "%";
        $stmt->execute([
            ':q_titre' => $recherche,
            ':q_desc'  => $recherche,
            ':q_tech'  => $recherche
        ]);
    } else {
        $sql = "SELECT * FROM projets ORDER BY id DESC";
        $stmt = $pdo->query($sql);
    }
    
    $resultats = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log("Erreur récupération projets : " . $e->getMessage());
    $resultats = [];
    $erreur_sql = "Impossible de charger les projets pour le moment.";
}

require '../composants/navigation.php'; 
?>

<main class="content">
    <h1>Mes Projets</h1>

    <p class="intro">
        Découvrez une sélection de mes travaux réalisés en génie logiciel, administration réseau et IoT.
    </p>

    <div class="search-section">
        <h2>Rechercher un projet</h2>
        <form action="projets.php" method="GET" style="flex-direction: row; align-items: center; max-width: 600px;">
            <input type="text" name="q" value="<?= echapper($mot_cle) ?>" placeholder="Ex: IoT, MySQL, Sécurité..." style="flex: 1;">
            <button type="submit" style="width: auto; padding: 12px 20px;">Filtrer</button>
            <?php if ($mot_cle !== ''): ?>
                <a href="projets.php" style="margin-left: 10px; color: #ff4d4d; text-decoration: none; font-size: 14px;">Annuler</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="cards">
        <?php if (isset($erreur_sql)): ?>
            <p class="erreur"><?= echapper($erreur_sql) ?></p>
        <?php elseif (!empty($resultats)): ?>
            <?php foreach ($resultats as $projet): ?>
                <div class="card">
                    <?php if (!empty($projet['image'])): ?>
                        <div class="card-img-container">
                            <img src="../images/projets/<?= echapper($projet['image']) ?>" alt="<?= echapper($projet['titre']) ?>" class="project-card-img" style="max-width:100%; height:auto; border-radius:4px;">
                        </div>
                    <?php endif; ?>

                    <h3><?= echapper($projet['titre']) ?></h3>
                    <p><?= echapper($projet['description']) ?></p>
                    
                    <div class="tech-tags">
                        <?php 
                        $techs = explode(',', $projet['technologies']);
                        foreach ($techs as $tech): 
                            if (trim($tech) !== ''):
                        ?>
                            <span class="badge"><?= echapper(trim($tech)) ?></span>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="margin-top: 30px;">Désolé, aucun projet ne correspond à "<strong><?= echapper($mot_cle) ?></strong>".</p>
        <?php endif; ?>
    </div>
</main>

<?php 
// Inclusion du pied de page
require '../composants/pied-de-page.php'; 
?>