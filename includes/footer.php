<?php
// Fermeture du main ouvert dans header.php
?>
    </main>
    
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>TechMarket</h3>
                <p>Votre partenaire high-tech depuis 2024</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 avenue de la Tech, 75000 Paris</p>
                <p><i class="fas fa-phone"></i> 01 23 45 67 89</p>
            </div>
            
            <div class="footer-section">
                <h4>Liens rapides</h4>
                <a href="/techmarket/index.php">Accueil</a>
                <a href="#">À propos</a>
                <a href="#">Contact</a>
                <a href="#">CGV</a>
                <a href="#">Mentions légales</a>
            </div>
            
            <div class="footer-section">
                <h4>Catégories</h4>
                <a href="/techmarket/index.php?categorie=smartphone">Smartphones</a>
                <a href="/techmarket/index.php?categorie=gaming">Gaming</a>
                <a href="/techmarket/index.php?categorie=composant">Composants</a>
                <a href="/techmarket/index.php?categorie=ecran">Écrans</a>
            </div>
            
            <div class="footer-section">
                <h4>Newsletter</h4>
                <form method="POST" action="/techmarket/newsletter.php" class="newsletter-form">
                    <input type="email" name="email" placeholder="Votre email" required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 TechMarket - Tous droits réservés</p>
        </div>
    </footer>
    
    <script>
        // Animation pour les messages flash
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 3000);
    </script>
</body>
</html>