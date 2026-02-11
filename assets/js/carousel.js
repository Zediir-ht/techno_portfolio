/**
 * Carousel - Version refactorisée (structure Nicepage style)
 * Approche standard: viewport + conteneur avec margin-left
 */

class Carousel {
    constructor() {
        this.container = document.getElementById('carouselContainer');
        this.viewport = document.getElementById('carouselViewport');
        this.carousel = document.getElementById('carousel');
        
        // Boutons de contrôle (style Nicepage)
        this.prevBtn = this.carousel?.querySelector('.u-carousel-control-prev');
        this.nextBtn = this.carousel?.querySelector('.u-carousel-control-next');
        this.indicatorsContainer = document.getElementById('indicators');
        
        if (!this.container || !this.viewport) {
            console.error('Carousel: éléments requis non trouvés');
            return;
        }
        
        this.cards = Array.from(this.container.querySelectorAll('.u-carousel-item'));
        this.realCount = this.cards.length; // Nombre de vraies cartes
        this.currentIndex = 0; // Index dans les cartes réelles
        this.isTransitioning = false;
        this.touchStartX = 0;
        this.cardWidth = 0; // Sera calculé après le chargement des images
        this.totalCardWidth = 0; // Largeur avec margins
        
        // Dupliquer première et dernière carte pour l'infini
        this.setupInfiniteCarousel();
        
        // Refetch cards après duplication
        this.cards = Array.from(this.container.querySelectorAll('.u-carousel-item'));
        
        this.init();
    }
    
    setupInfiniteCarousel() {
        if (this.cards.length === 0) return;
        
        const firstCard = this.cards[0].cloneNode(true);
        const lastCard = this.cards[this.cards.length - 1].cloneNode(true);
        
        // Retirer la classe u-active des clones
        firstCard.classList.remove('u-active');
        lastCard.classList.remove('u-active');
        
        this.container.insertBefore(lastCard, this.container.firstChild);
        this.container.appendChild(firstCard);
    }
    
    init() {
        // Attendre que les images soient chargées pour avoir les bonnes dimensions
        window.addEventListener('load', () => {
            // Largeur du viewport (le .u-carousel-inner)
            this.cardWidth = this.viewport.offsetWidth;
            this.totalCardWidth = this.cardWidth;
            
            // Setter la largeur de chaque carte
            this.cards.forEach(card => {
                card.style.width = this.cardWidth + 'px';
                card.style.minWidth = this.cardWidth + 'px';
                card.style.maxWidth = this.cardWidth + 'px';
            });
            
            console.log(`Viewport width: ${this.cardWidth}px, Cards set to this width`);
            
            // Aller à la première vraie carte (index 0)
            this.goToIndex(0, false);
        });
        
        // Événements boutons
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.prev();
            });
        } else {
            console.error('prevBtn non trouvé');
        }
        
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                this.next();
            });
        }
        
        // Événements cartes
        this.cards.forEach((card, idx) => {
            card.addEventListener('click', (e) => {
                if (e.target.closest('iframe')) return;
                e.stopPropagation();
                
                // Calculer l'index réel (soustraire 1 pour le clone au début)
                const realIdx = idx - 1;
                if (realIdx >= 0 && realIdx < this.realCount) {
                    this.playTrackAtIndex(realIdx);
                }
            });
        });
        
        // Swipe
        this.container?.addEventListener('touchstart', (e) => this.handleTouchStart(e), false);
        this.container?.addEventListener('touchend', (e) => this.handleTouchEnd(e), false);
        
        // Créer indicateurs
        this.createIndicators();
        
        // Événement transitionend pour nettoyer
        this.container?.addEventListener('transitionend', () => this.onTransitionEnd(), false);
    }
    
    goToIndex(realIndex, animate = true) {
        if (this.isTransitioning && animate) return;
        if (this.totalCardWidth === 0) return; // Pas encore chargé
        
        // Index dans l'array avec clones (ajouter 1 pour clone au début)
        const indexWithClones = realIndex + 1;
        
        // Calculer margin-left avec la largeur TOTALE (incl. margins)
        const marginLeft = -indexWithClones * this.totalCardWidth;
        
        if (animate) {
            this.isTransitioning = true;
            this.container.classList.add('transition');
        } else {
            this.container.classList.remove('transition');
        }
        
        this.container.style.marginLeft = marginLeft + 'px';
        this.currentIndex = realIndex;
        
        this.updateBlur();
        this.updateIndicators();
    }
    
    onTransitionEnd() {
        this.container?.classList.remove('transition');
        this.isTransitioning = false;
        
        // Vérifier si on est sur un clone et repositionner
        const marginLeft = parseInt(this.container?.style.marginLeft || '0');
        const maxMargin = -(this.cards.length - 1) * this.totalCardWidth;
        
        if (marginLeft < maxMargin) {
            // On est trop loin à droite, revenir au début
            this.container.style.marginLeft = (-1 * this.totalCardWidth) + 'px';
            this.currentIndex = 0;
        } else if (marginLeft > 0) {
            // On est trop loin à gauche, revenir à la fin
            const newMargin = -this.realCount * this.totalCardWidth;
            this.container.style.marginLeft = newMargin + 'px';
            this.currentIndex = this.realCount - 1;
        }
        
        this.updateBlur();
    }
    
    prev() {
        const newIndex = this.currentIndex - 1;
        if (newIndex < 0) {
            this.goToIndex(this.realCount - 1, true);
        } else {
            this.goToIndex(newIndex, true);
        }
    }
    
    next() {
        const newIndex = this.currentIndex + 1;
        if (newIndex >= this.realCount) {
            this.goToIndex(0, true);
        } else {
            this.goToIndex(newIndex, true);
        }
    }
    
    updateBlur() {
        const indexWithClones = this.currentIndex + 1;
        this.cards.forEach((card, idx) => {
            card.classList.remove('blur');
            card.classList.remove('u-active');
            // Carte centrale
            if (idx === indexWithClones) {
                card.classList.add('u-active');
            }
            // Ajouter le blur seulement aux cartes adjacentes (gauche et droite)
            else if (idx === indexWithClones - 1 || idx === indexWithClones + 1) {
                card.classList.add('blur');
            }
        });
    }
    
    updateIndicators() {
        const indicators = this.indicatorsContainer?.querySelectorAll('li');
        indicators?.forEach((ind, idx) => {
            ind.classList.toggle('u-active', idx === this.currentIndex);
        });
    }
    
    createIndicators() {
        if (!this.indicatorsContainer) return;
        this.indicatorsContainer.innerHTML = '';
        for (let i = 0; i < this.realCount; i++) {
            const indicator = document.createElement('li');
            if (i === 0) indicator.classList.add('u-active');
            indicator.setAttribute('data-u-slide-to', i);
            indicator.setAttribute('role', 'tab');
            indicator.addEventListener('click', () => this.goToIndex(i, true));
            this.indicatorsContainer?.appendChild(indicator);
        }
    }
    
    playTrackAtIndex(index) {
        const realCard = this.cards[index + 1]; // +1 pour le clone au début
        const audio = realCard?.querySelector('audio');
        
        if (audio && playerManager) {
            playerManager.play(audio);
        }
    }
    
    stopAllAudio() {
        if (playerManager) {
            playerManager.stop();
        }
    }
    
    handleTouchStart(e) {
        this.touchStartX = e.changedTouches[0].screenX;
    }
    
    handleTouchEnd(e) {
        const touchEndX = e.changedTouches[0].screenX;
        const diff = this.touchStartX - touchEndX;
        
        if (Math.abs(diff) > 50) {
            if (diff > 0) {
                this.next();
            } else {
                this.prev();
            }
        }
    }
}
