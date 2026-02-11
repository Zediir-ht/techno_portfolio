<?php
/**
 * footer.php
 * Footer commun à toutes les pages
 */
?>
    <!-- ============================================
         FOOTER
         ============================================ -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo ARTIST_NAME; ?></h3>
                    <p><?php echo ARTIST_BIO_SHORT; ?></p>
                </div>
                
                <div class="footer-section">
                    <h4>Réseaux</h4>
                    <ul>
                        <li><a href="#" target="_blank">SoundCloud</a></li>
                        <li><a href="#" target="_blank">Spotify</a></li>
                        <li><a href="#" target="_blank">Instagram</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo ARTIST_NAME; ?>. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo BASE_URL; ?>assets/js/carousel.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/script.js?v=<?php echo time(); ?>"></script>
</body>
</html>
