<?php
/**
 * public/about.php
 * Page de biographie de l'artiste
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/functions.php';

?>

<?php require_once '../includes/header.php'; ?>

    <main class="about-section">
        <div class="container">
            <!-- Hero Bio -->
            <section class="bio-hero scroll-animate">
                <div class="bio-content">
                    <h1 class="bio-title">À propos</h1>
                    <p class="bio-subtitle"><?php echo ARTIST_NAME; ?></p>
                </div>
            </section>

            <!-- Bio Content -->
            <section class="bio-main scroll-animate">
                <div class="bio-grid">
                    <!-- Texte bio -->
                    <div class="bio-text scroll-animate">
                        <h2>Qui suis-je ?</h2>
                        <p>
                            Bienvenue dans mon univers sonore. Je suis un producteur de musique électronique passionné par les 
                            sonorités sombres, minimalistes et hypnotiques. Mon travail explore les frontières entre l'expérimental 
                            et le techno, créant des paysages sonores immersifs et captivants.
                        </p>
                        <p>
                            Depuis mes débuts, j'ai exploré différents genres tout en restant fidèle à ma vision : une musique 
                            pure, sans compromis, qui repousse les limites du possible. Chaque track est une exploration, 
                            une tentative de créer quelque chose d'unique et mémorable.
                        </p>
                    </div>

                    <!-- Infos Stats -->
                    <div class="bio-stats scroll-animate">
                        <div class="stat-item">
                            <div class="stat-number">5+</div>
                            <div class="stat-label">Années d'expérience</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Tracks produites</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">86</div>
                            <div class="stat-label">Abonnés SoundCloud</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Style & Influences -->
            <section class="bio-style scroll-animate">
                <h2>Style & Influences</h2>
                <div class="style-grid">
                    <div class="style-card scroll-animate">
                        <h3>Techno</h3>
                        <p>Explorations minimalistes et rituelles de la musique électronique pure.</p>
                    </div>
                    <div class="style-card scroll-animate">
                        <h3>Ambient</h3>
                        <p>Paysages sonores immersifs et atmosphériques pour la méditation.</p>
                    </div>
                    <div class="style-card scroll-animate">
                        <h3>Expérimental</h3>
                        <p>Fusion avant-gardiste de différents éléments pour créer l'inattendu.</p>
                    </div>
                </div>
            </section>

            <!-- CTA -->
            <section class="bio-cta scroll-animate">
                <h2>Écoutez mon travail</h2>
                <div class="cta-buttons">
                    <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">Découvrir les tracks</a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-secondary">Me contacter</a>
                </div>
            </section>
        </div>
    </main>

<?php require_once '../includes/footer.php'; ?>
