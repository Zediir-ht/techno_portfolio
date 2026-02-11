<?php
/**
 * public/shop.php
 * Boutique merchandising
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/functions.php';

$products = [
    [
        'id' => 1,
        'name' => 'Casquette « Pulse »',
        'type' => 'Casquette',
        'price' => 29,
        'price_display' => '29€',
        'description' => 'Casquette noire premium, logo brodé minimaliste avec les fréquences du pulse.',
        'badge' => 'Best-seller',
        'color' => 'Noir',
        'image' => 'casquette.png',
        'rating' => 4.8,
        'reviews' => 24,
        'in_stock' => true,
        'features' => ['Logo brodé', 'Réglable', 'Coton premium']
    ],
    [
        'id' => 2,
        'name' => 'Casquette « Techno Shadow »',
        'type' => 'Casquette',
        'price' => 32,
        'price_display' => '32€',
        'description' => 'Finitions stealth, impression réfléchissante, dessin géométrique minimaliste.',
        'badge' => 'Nouveau',
        'color' => 'Noir/Argent',
        'image' => 'casquette.png',
        'rating' => 4.6,
        'reviews' => 12,
        'in_stock' => true,
        'features' => ['Impression réfléchissante', 'Confortable', 'Unisexe']
    ],
    [
        'id' => 3,
        'name' => 'Sweat « Nightwave »',
        'type' => 'Sweat',
        'price' => 65,
        'price_display' => '65€',
        'description' => 'Sweat épais premium, coupe oversize, impression sérigraphie haute densité avec motif d\'onde sonore.',
        'badge' => 'Édition limitée',
        'color' => 'Noir',
        'image' => 'sweat.png',
        'rating' => 4.9,
        'reviews' => 38,
        'in_stock' => true,
        'features' => ['Coton bio', 'Intérieur molletonné', 'Coupe oversize']
    ],
    [
        'id' => 4,
        'name' => 'Sweat « SubBass »',
        'type' => 'Sweat',
        'price' => 59,
        'price_display' => '59€',
        'description' => 'Sweat minimaliste, logo discret dos, douceur maximale et maintien premium.',
        'badge' => '',
        'color' => 'Noir',
        'image' => 'sweat.png',
        'rating' => 4.7,
        'reviews' => 19,
        'in_stock' => true,
        'features' => ['100% coton bio', 'Douceur maximale', 'Logo subtil']
    ],
    [
        'id' => 5,
        'name' => 'Tee « Frequencies »',
        'type' => 'T-shirt',
        'price' => 35,
        'price_display' => '35€',
        'description' => 'T-shirt noir premium avec impression graphique onde sonore. Coupe unisexe confortable.',
        'badge' => 'Nouveau',
        'color' => 'Noir',
        'image' => 'teeshirt.png',
        'rating' => 4.5,
        'reviews' => 28,
        'in_stock' => true,
        'features' => ['Coton 100%', 'Impression premium', 'Respirant']
    ],
    [
        'id' => 6,
        'name' => 'Tee « Hypnotic »',
        'type' => 'T-shirt',
        'price' => 32,
        'price_display' => '32€',
        'description' => 'T-shirt noir minimaliste, logo ZediiR poitrine, design épuré pour le quotidien.',
        'badge' => 'Classique',
        'color' => 'Noir',
        'image' => 'teeshirt.png',
        'rating' => 4.6,
        'reviews' => 45,
        'in_stock' => true,
        'features' => ['Logo poitrine', 'Léger', 'Couleur premium']
    ]
];

// Compter par catégorie
$categories = [
    'Tous' => count($products),
    'Casquettes' => 2,
    'Sweats' => 2,
    'T-shirts' => 2
];

?>

<?php require_once '../includes/header.php'; ?>

<main class="shop-section">
    <div class="container">
        <!-- Hero Section -->
        <section class="shop-hero scroll-animate">
            <div class="hero-content">
                <h1 class="shop-title">Merch Officiel</h1>
                <p class="shop-subtitle">Casquettes, sweats et t-shirts premium ZediiR. Style techno authentique.</p>
                <p class="shop-tagline">Chaque pièce, un manifeste</p>
            </div>
        </section>

        <!-- Stats Bar -->
        <section class="shop-stats scroll-animate">
            <div class="stat-item">
                <span class="stat-icon">📦</span>
                <div class="stat-text">
                    <p class="stat-number">6</p>
                    <p class="stat-label">Produits premium</p>
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">⭐</span>
                <div class="stat-text">
                    <p class="stat-number">4.7/5</p>
                    <p class="stat-label">Note clients</p>
                </div>
            </div>
            <div class="stat-item">
                <span class="stat-icon">🚀</span>
                <div class="stat-text">
                    <p class="stat-number">Express</p>
                    <p class="stat-label">Livraison rapide</p>
                </div>
            </div>
        </section>

        <!-- Category Filter -->
        <section class="category-filter scroll-animate">
            <?php foreach ($categories as $cat => $count): ?>
                <button class="category-btn <?php echo $cat === 'Tous' ? 'active' : ''; ?>" data-category="<?php echo $cat; ?>">
                    <?php echo $cat; ?> <span class="category-count">(<?php echo $count; ?>)</span>
                </button>
            <?php endforeach; ?>
        </section>

        <!-- Products Grid -->
        <section class="shop-grid scroll-animate">
            <?php foreach ($products as $product): ?>
                <article class="product-card scroll-animate" data-type="<?php echo $product['type']; ?>">
                    <div class="product-wrapper">
                        <!-- Badge -->
                        <?php if (!empty($product['badge'])): ?>
                            <div class="product-badge badge-<?php echo strtolower(str_replace(' ', '-', $product['badge'])); ?>">
                                <?php echo $product['badge']; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Image Section -->
                        <div class="product-image">
                            <?php if (file_exists('../assets/images/' . $product['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $product['image']; ?>" 
                                     alt="<?php echo $product['name']; ?>" class="product-img">
                            <?php else: ?>
                                <div class="image-placeholder">
                                    <span><?php echo $product['type']; ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="product-overlay">
                                <button class="btn-eye">👁️ Voir</button>
                            </div>
                        </div>

                        <!-- Info Section -->
                        <div class="product-info">
                            <div class="product-header">
                                <h2 class="product-name"><?php echo $product['name']; ?></h2>
                                <span class="product-type"><?php echo $product['type']; ?></span>
                            </div>

                            <p class="product-desc"><?php echo $product['description']; ?></p>

                            <!-- Rating -->
                            <div class="product-rating">
                                <div class="stars">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <?php if ($i < floor($product['rating'])): ?>
                                            <span class="star filled">★</span>
                                        <?php elseif ($i < $product['rating']): ?>
                                            <span class="star half">★</span>
                                        <?php else: ?>
                                            <span class="star">★</span>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <span class="review-count"><?php echo $product['reviews']; ?> avis</span>
                            </div>

                            <!-- Features -->
                            <ul class="product-features">
                                <?php foreach ($product['features'] as $feature): ?>
                                    <li>✓ <?php echo $feature; ?></li>
                                <?php endforeach; ?>
                            </ul>

                            <!-- Footer -->
                            <div class="product-footer">
                                <div class="price-stock">
                                    <span class="product-price"><?php echo $product['price_display']; ?></span>
                                    <?php if ($product['in_stock']): ?>
                                        <span class="stock-badge in-stock">En stock</span>
                                    <?php else: ?>
                                        <span class="stock-badge out-stock">Rupture</span>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-primary btn-add-cart">🛒 Ajouter</button>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <!-- CTA Section -->
        <section class="shop-cta scroll-animate">
            <h2>Pas assez de styles ?</h2>
            <p>Envoie-moi tes idées pour la collection suivante</p>
            <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-secondary">Proposer une idée</a>
        </section>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?>
