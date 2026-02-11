/**
 * assets/js/script.js
 * Lecteur audio central et initialisation
 */

// ============================================
// PLAYER MANAGER
// ============================================

class PlayerManager {
    constructor() {
        this.activePlayer = null;
        this.playerState = 'stopped';
        this.allPlayers = [];
    }
    
    init() {
        const allAudios = document.querySelectorAll('audio');
        allAudios.forEach((audio, index) => {
            this.registerPlayer(audio, index);
        });
    }
    
    registerPlayer(audio, index) {
        this.allPlayers.push(audio);
        
        audio.addEventListener('play', (e) => this.handlePlayerPlay(e.target), true);
        audio.addEventListener('pause', (e) => this.handlePlayerPause(e.target), false);
        audio.addEventListener('ended', (e) => this.handlePlayerEnded(e.target), false);
    }
    
    handlePlayerPlay(audio) {
        // Arrêter tous les autres
        this.allPlayers.forEach(player => {
            if (player !== audio) {
                player.pause();
                player.currentTime = 0;
            }
        });
        
        this.activePlayer = audio;
        this.playerState = 'playing';
        this.updateUI();
    }
    
    handlePlayerPause(audio) {
        this.playerState = 'paused';
    }
    
    handlePlayerEnded(audio) {
        this.playerState = 'stopped';
        this.updateUI();
    }
    
    play(audio) {
        if (audio) {
            audio.play();
        }
    }
    
    pause() {
        if (this.activePlayer) {
            this.activePlayer.pause();
        }
    }
    
    stop() {
        if (this.activePlayer) {
            this.activePlayer.pause();
            this.activePlayer.currentTime = 0;
        }
        
        this.updateUI();
    }
    
    stopAllLocal() {
        this.allPlayers.forEach(audio => {
            audio.pause();
            audio.currentTime = 0;
        });
        
        this.updateUI();
    }
    
    updateUI() {
        const stopBtn = document.getElementById('stopMusicBtn');
        if (stopBtn) {
            stopBtn.style.display = this.playerState === 'playing' ? 'block' : 'none';
        }
    }
}

// ============================================
// INITIALISATION
// ============================================

let playerManager;
let carousel;

document.addEventListener('DOMContentLoaded', () => {
    playerManager = new PlayerManager();
    playerManager.init();
    
    carousel = new Carousel();
    initDatesCarousel();
    
    // Initialiser les animations de scroll
    initHeaderAnimation();
    animateScrollElements();
});

// ============================================
// DATES CAROUSEL
// ============================================

function initDatesCarousel() {
    const viewport = document.querySelector('.dates-viewport');
    const track = document.querySelector('.dates-track');
    const prevBtn = document.querySelector('.dates-prev');
    const nextBtn = document.querySelector('.dates-next');

    if (!viewport || !track || !prevBtn || !nextBtn) return;

    const cards = track.querySelectorAll('.date-card');
    if (cards.length === 0) return;

    const getStep = () => {
        const styles = getComputedStyle(track);
        const gap = parseFloat(styles.columnGap || styles.gap || 0);
        return cards[0].offsetWidth + gap;
    };

    prevBtn.addEventListener('click', () => {
        viewport.scrollBy({ left: -getStep(), behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
        viewport.scrollBy({ left: getStep(), behavior: 'smooth' });
    });
}

// ============================================
// HEADER SCROLL ANIMATION
// ============================================

function initHeaderAnimation() {
    const heroTitle = document.querySelector('.hero-title');
    const heroSubtitle = document.querySelector('.hero-subtitle');
    const heroDescription = document.querySelector('.hero-description');
    
    // Si pas d'éléments header, on continue quand même
    if (!heroTitle || !heroSubtitle || !heroDescription) return;
    
    // Utiliser Intersection Observer pour déclencher l'animation au scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            } else {
                entry.target.classList.remove('animate');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    });
    
    observer.observe(heroTitle);
    observer.observe(heroSubtitle);
    observer.observe(heroDescription);
}

// ============================================
// SCROLL ANIMATIONS (Body)
// ============================================

function animateScrollElements() {
    const scrollElements = document.querySelectorAll('.scroll-animate');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Élément visible - ajouter l'animation
                entry.target.classList.add('animate');
            } else {
                // Élément hors de l'écran - retirer l'animation pour redémarrer au prochain scroll
                entry.target.classList.remove('animate');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    });
    
    scrollElements.forEach(element => {
        observer.observe(element);
    });
}
