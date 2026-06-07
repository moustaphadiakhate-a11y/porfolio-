<footer>
        <div class="footer-content">
            <p>&copy; <?php echo date('Y'); ?> - <strong>Moustapha Diakhate</strong></p>
            <p>Étudiant en Génie Logiciel & Administration Réseau - ESTM Dakar</p>
            
            <?php if (basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
                <p><small>Portfolio dynamique - Projet Académique (Monsieur Diouf)</small></p>
            <?php endif; ?>
        </div>
    </footer>

</body>
</html>