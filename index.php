<?php 
require_once 'config/connexion.php';
require_once 'functions.php';
enregistrerVisite($pdo, 'Accueil (index.php)');

require 'composants/navigation.php'; 
?>

<main>
    <section class="hero">
        <div class="hero-text">
            <img src="images/image.png" alt="Moustapha Diakhate" class="profile-img">

            <h1>Bonjour, je suis <br> <span>Moustapha Diakhate</span></h1>
            <h2>Étudiant en Génie Logiciel et Administration Réseau</h2>
            
            <p>
                Passionné par le développement web et la cybersécurité, je conçois des applications
                modernes, performantes et sécurisées.
            </p>

            <p>
                Je travaille avec différentes technologies comme HTML, CSS, PHP, MySQL et Python,
                et je m'intéresse particulièrement à la sécurité des systèmes et des réseaux.
            </p>

            <p>
                Mon objectif est de devenir un expert capable de créer des solutions
                fiables, efficaces et adaptées aux besoins des utilisateurs.
            </p>

            <a href="pages/projets.php" class="btn-hero">Découvrir mon travail</a>
        </div>
    </section>
</main>

<?php 
require 'composants/pied-de-page.php'; 
?>