<?php
/**
 * index.php
 * Page d'accueil du portfolio avec carrousel
 */

require_once 'config.php';
require_once 'db.php';
require_once 'includes/functions.php';

// Récupère toutes les tracks
$tracks = getAllTracks($conn);
$tracks_count = count($tracks);

// Récupère les dates à venir
$dates = getAllDates($conn);

?>

<?php require_once 'includes/header.php'; ?>

    <!-- ============================================
         HEADER / HERO
         ============================================ -->
    <header class="hero">
        <div class="hero-content">
            <h1 class="hero-title"><?php echo ARTIST_NAME; ?></h1>
            <p class="hero-subtitle"><?php echo ARTIST_BIO_SHORT; ?></p>
            <p class="hero-description">Musique électronique sombre, minimaliste et hypnotique</p>
        </div>
        <div class="hero-visual">
            <!-- Animation ou décoration minimaliste -->
            <div class="pulse-ring"></div>
        </div>
    </header>

    <!-- ============================================
         WRAPPER TRACKS + DATES (DEUX COLONNES)
         ============================================ -->
    <div class="tracks-dates-wrapper">
        <!-- SECTION TRACKS AVEC CARROUSEL -->
        <section class="u-carousel u-slide scroll-animate tracks-column" id="carousel" data-interval="0">
        <div class="container">
            <h2 class="section-title">Tracks</h2>
            
            <!-- Bouton d'arrêt (apparaît quand une track joue) -->
            <div id="stopMusicBtn" style="display: none; margin-bottom: 20px; text-align: center;">
                <button onclick="playerManager.stop()" style="
                    background-color: #ff4444;
                    color: white;
                    border: none;
                    padding: 12px 30px;
                    border-radius: 5px;
                    cursor: pointer;
                    font-weight: bold;
                    font-size: 16px;
                ">
                    ⏹️ Arrêter la musique
                </button>
            </div>
            
            <?php if ($tracks_count > 0): ?>
                <!-- Indicateurs (carrousel de 3: prev | center | next) -->
                <ol class="u-carousel-indicators" id="indicators" role="tablist">
                    <!-- Rempli par JavaScript -->
                </ol>
                
                <!-- Wrapper avec boutons de chaque côté -->
                <div class="carousel-wrapper-with-controls">
                    <!-- Bouton Précédent -->
                    <a class="u-carousel-control u-carousel-control-prev" href="#carousel" role="button" aria-label="Précédent">
                        <svg viewBox="0 0 256 256" class="u-svg-content">
                            <g><polygon points="207.093,30.187 176.907,0 48.907,128 176.907,256 207.093,225.813 109.28,128"></polygon></g>
                        </svg>
                    </a>
                    
                    <!-- Carrousel Inner (viewport avec clipping) -->
                    <div class="u-carousel-inner" role="listbox" id="carouselViewport">
                        <!-- Conteneur (défilement) -->
                        <div class="carousel-container" id="carouselContainer">
                            <?php foreach ($tracks as $index => $track): ?>
                                <div class="u-carousel-item track-card <?php echo $index === 0 ? 'u-active' : ''; ?>" 
                                     data-track-id="<?php echo $track['id']; ?>" 
                                     role="option"
                                     aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                    
                                    <div class="track-card-inner">
                                        <!-- Image (optionnelle) -->
                                        <?php if (!empty($track['image']) && file_exists(UPLOADS_IMAGES . $track['image'])): ?>
                                            <div class="track-image">
                                                <img src="<?php echo BASE_URL; ?>assets/uploads/images/<?php echo safeOutput($track['image']); ?>" 
                                                     alt="<?php echo safeOutput($track['title']); ?>"
                                                     class="u-expanded-width u-image">
                                            </div>
                                        <?php elseif (!empty($track['soundcloud_link'])): ?>
                                            <?php $soundcloud_image = getSoundcloudImage($track['soundcloud_link']); ?>
                                            <?php if ($soundcloud_image): ?>
                                                <div class="track-image">
                                                    <img src="<?php echo $soundcloud_image; ?>" 
                                                         alt="<?php echo safeOutput($track['title']); ?>"
                                                         class="u-expanded-width u-image">
                                                </div>
                                            <?php else: ?>
                                                <div class="track-image placeholder">
                                                    <span>♪</span>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="track-image placeholder">
                                                <span>♪</span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Infos -->
                                        <div class="track-info">
                                            <h3 class="track-title"><?php echo safeOutput($track['title']); ?></h3>
                                            <p class="track-meta">
                                                <span class="track-year"><?php echo $track['year']; ?></span>
                                                <span class="track-style"><?php echo safeOutput($track['style']); ?></span>
                                            </p>
                                            
                                            <?php if (!empty($track['description'])): ?>
                                                <p class="track-desc"><?php echo safeOutput($track['description']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Player -->
                                        <div class="track-player">
                                            <?php if (!empty($track['soundcloud_link'])): ?>
                                                <!-- SoundCloud Embed -->
                                                <div class="soundcloud-player" onclick="if(typeof carousel !== 'undefined') carousel.stopAllAudio();">
                                                    <iframe width="100%" height="166" scrolling="no" frameborder="no" allow="autoplay" 
                                                         src="https://w.soundcloud.com/player/?url=<?php echo urlencode($track['soundcloud_link']); ?>&color=%2300d9ff&auto_play=false&hide_related=true&show_comments=false&show_user=false&show_reposts=false&show_teaser=false">
                                                    </iframe>
                                                </div>
                                            <?php elseif (!empty($track['local_audio']) && file_exists(UPLOADS_AUDIO . $track['local_audio'])): ?>
                                                <!-- Audio HTML5 local -->
                                                <audio controls class="track-audio">
                                                    <source src="<?php echo BASE_URL; ?>assets/uploads/audio/<?php echo safeOutput($track['local_audio']); ?>" 
                                                    type="audio/<?php echo pathinfo($track['local_audio'], PATHINFO_EXTENSION); ?>">
                                                    Votre navigateur ne supporte pas l'audio HTML5.
                                                </audio>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Bouton Suivant -->
                    <a class="u-carousel-control u-carousel-control-next" href="#carousel" role="button" aria-label="Suivant">
                        <svg viewBox="0 0 306 306" class="u-svg-content">
                            <g id="chevron-right"><polygon points="94.35,0 58.65,35.7 175.95,153 58.65,270.3 94.35,306 247.35,153"></polygon></g>
                        </svg>
                    </a>
                </div>
            <?php else: ?>
                <p class="no-tracks">Aucune track disponible pour le moment...</p>
            <?php endif; ?>
        </div>
    </section>
        </div>
    </section>

        <!-- SECTION DATES - SOIRÉES À VENIR -->
        <section class="dates-section scroll-animate dates-column">
            <div class="container">
                <h2 class="section-title">Prochaines Dates</h2>
                <p class="dates-subtitle">Retrouve-moi aux platines</p>
                
                <div class="dates-carousel" aria-label="Carrousel des dates">
                    <button class="dates-nav dates-prev" type="button" aria-label="Dates précédentes">
                        <svg viewBox="0 0 256 256" class="u-svg-content">
                            <g><polygon points="207.093,30.187 176.907,0 48.907,128 176.907,256 207.093,225.813 109.28,128"></polygon></g>
                        </svg>
                    </button>

                    <div class="dates-viewport">
                        <?php if (empty($dates)): ?>
                            <p class="no-dates">Aucune date programmée pour le moment. Reviens bientôt!</p>
                        <?php else: ?>
                            <div class="dates-track">
                                <?php foreach ($dates as $date): 
                                    $date_obj = new DateTime($date['event_date']);
                                    $day = $date_obj->format('d');
                                    $month = strtoupper($date_obj->format('M'));
                                ?>
                                    <article class="date-card scroll-animate">
                                        <div class="date-header">
                                            <div class="date-box">
                                                <span class="date-day"><?php echo $day; ?></span>
                                                <span class="date-month"><?php echo $month; ?></span>
                                            </div>
                                            <h3 class="date-venue"><?php echo safeOutput($date['venue']); ?></h3>
                                        </div>
                                        <div class="date-details">
                                            <p class="date-location">
                                                <?php echo safeOutput($date['location']); ?>
                                            </p>
                                            <p class="date-time">
                                                <?php echo substr($date['start_time'], 0, 5); ?> - <?php echo substr($date['end_time'], 0, 5); ?>
                                            </p>
                                            <p class="date-type"><?php echo safeOutput($date['event_type']); ?></p>
                                        </div>
                                        <a href="<?php echo BASE_URL; ?>contact.php" class="btn-small">Infos</a>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button class="dates-nav dates-next" type="button" aria-label="Dates suivantes">
                        <svg viewBox="0 0 306 306" class="u-svg-content">
                            <g id="chevron-right"><polygon points="94.35,0 58.65,35.7 175.95,153 58.65,270.3 94.35,306 247.35,153"></polygon></g>
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    </div>

    <!-- ============================================
         SECTION CTA - PARTAGE TA TRACK
         ============================================ -->
    <section class="share-track-section scroll-animate">
        <div class="container">
            <div class="share-track-card">
                <h2 class="share-track-title">Partage ta track</h2>
                <p class="share-track-subtitle">Tu as produit quelque chose de spécial ? Envoie-moi ta démo et peut-être qu'elle sera écoutée par le monde entier !</p>
                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-share">Me Contacter</a>
            </div>
        </div>
    </section>

    <!-- Passe le nombre de tracks au JavaScript -->
    <script>
        window.TRACKS_COUNT = <?php echo $tracks_count; ?>;
    </script>

<?php require_once 'includes/footer.php'; ?>