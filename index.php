<?php
// ============================================
// Chargement avec chemin absolu garanti
// ============================================
define('BASEPATH', __DIR__);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Récupérer les produits actifs
$stmt = db()->query("SELECT * FROM digital_products WHERE is_active = 1 ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Hub - Biens Numériques Premium</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<!-- ======================== NAVBAR ======================== -->
<nav class="navbar glass">
    <div class="nav-container">
        <div class="nav-logo">
            <span class="logo-icon">⚡</span>
            <span class="logo-text">Digital<span class="gradient-text">Hub</span></span>
        </div>
        <div class="nav-links">
            <a href="#products">Produits</a>
            <a href="#how-it-works">Comment ça marche</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="nav-actions">
            <button class="theme-toggle" id="themeToggle" aria-label="Changer le thème">
                <span class="theme-icon">🌙</span>
            </button>
            <a href="admin/login.php" class="btn-admin">Admin</a>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
    </div>
</nav>

<!-- ======================== HERO ======================== -->
<section class="hero" id="home">
    <div class="hero-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="grid-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge glass">
                <span>✨</span> La marketplace des créateurs digitaux
            </div>
            <h1 class="hero-title">
                Téléchargez les <span class="gradient-text">meilleurs outils</span>
                digitaux du marché
            </h1>
            <p class="hero-subtitle">
                E-books, logiciels, templates, licences premium — Livraison instantanée
                par email. Paiement sécurisé. Satisfaction garantie.
            </p>
            <div class="hero-actions">
                <a href="#products" class="btn-primary">
                    <span>🛒</span> Explorer les produits
                </a>
                <a href="#how-it-works" class="btn-secondary glass">
                    <span>▶️</span> Comment ça marche
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number"><?= count($products) ?>+</span>
                    <span class="stat-label">Produits</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Clients</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">99%</span>
                    <span class="stat-label">Satisfaction</span>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="floating-card glass card-1">
                <span>📄</span>
                <div>
                    <p>E-book Marketing</p>
                    <small>Téléchargé il y a 2 min</small>
                </div>
            </div>
            <div class="floating-card glass card-2">
                <span>✅</span>
                <div>
                    <p>Paiement confirmé</p>
                    <small>Livraison instantanée</small>
                </div>
            </div>
            <div class="hero-mockup">
                <div class="mockup-screen glass">
                    <div class="mockup-bar">
                        <span></span><span></span><span></span>
                    </div>
                    <div class="mockup-content">
                        <div class="mockup-line"></div>
                        <div class="mockup-line short"></div>
                        <div class="mockup-cards">
                            <div class="mockup-card"></div>
                            <div class="mockup-card"></div>
                            <div class="mockup-card"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== PRODUITS ======================== -->
<section class="products-section" id="products">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Catalogue</span>
            <h2 class="section-title">Nos Produits <span class="gradient-text">Premium</span></h2>
            <p class="section-subtitle">Chaque produit est soigneusement sélectionné pour maximiser votre productivité</p>
        </div>

        <!-- Filtres -->
        <div class="filter-tabs">
            <button class="filter-btn active" data-filter="all">Tous</button>
            <button class="filter-btn" data-filter="E-book">📄 E-books</button>
            <button class="filter-btn" data-filter="Software">⚙️ Logiciels</button>
            <button class="filter-btn" data-filter="Design">🎨 Design</button>
            <button class="filter-btn" data-filter="Licence">🔑 Licences</button>
        </div>

        <!-- Grille Produits -->
        <div class="products-grid" id="productsGrid">
            <?php if (empty($products)): ?>
                <div class="no-products glass">
                    <span>📦</span>
                    <p>Aucun produit disponible pour le moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <?php 
                        $hasDiscount = $product['original_price'] && $product['original_price'] > $product['price'];
                        $discountPct = $hasDiscount 
                            ? round((1 - $product['price']/$product['original_price']) * 100) 
                            : 0;
                    ?>
                    <div class="product-card glass" 
                         data-category="<?= htmlspecialchars($product['category']) ?>"
                         data-id="<?= $product['id'] ?>">
                        
                        <div class="card-header">
                            <div class="product-cover">
                                <?php if (!empty($product['cover_image']) && file_exists('uploads/covers/' . $product['cover_image'])): ?>
                                    <img src="uploads/covers/<?= htmlspecialchars($product['cover_image']) ?>" 
                                         alt="<?= htmlspecialchars($product['title']) ?>">
                                <?php else: ?>
                                    <div class="cover-placeholder">
                                        <span class="product-icon"><?= $product['icon'] ?? '📄' ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($hasDiscount): ?>
                                <div class="discount-badge">-<?= $discountPct ?>%</div>
                            <?php endif; ?>
                            <div class="category-badge"><?= htmlspecialchars($product['category']) ?></div>
                        </div>

                        <div class="card-body">
                            <h3 class="product-title"><?= htmlspecialchars($product['title']) ?></h3>
                            <p class="product-desc"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                            
                            <div class="product-meta">
                                <span class="meta-item">⬇️ <?= $product['downloads'] ?> téléchargements</span>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="price-block">
                                <span class="price-current"><?= formatPrice($product['price']) ?></span>
                                <?php if ($hasDiscount): ?>
                                    <span class="price-original"><?= formatPrice($product['original_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="btn-buy" 
                                    onclick="openModal(<?= $product['id'] ?>, 
                                                       '<?= addslashes($product['title']) ?>', 
                                                       <?= $product['price'] ?>,
                                                       '<?= $product['icon'] ?? '📄' ?>')">
                                Acheter <span>→</span>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ======================== COMMENT ÇA MARCHE ======================== -->
<section class="how-section" id="how-it-works">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Simple</span>
            <h2 class="section-title">Achat en <span class="gradient-text">3 étapes</span></h2>
        </div>
        <div class="steps-grid">
            <div class="step-card glass">
                <div class="step-number">01</div>
                <div class="step-icon">🛒</div>
                <h3>Choisissez</h3>
                <p>Parcourez notre catalogue et sélectionnez le produit qui vous convient.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step-card glass">
                <div class="step-number">02</div>
                <div class="step-icon">💳</div>
                <h3>Payez</h3>
                <p>Paiement 100% sécurisé via PayTech, Wave, Orange Money ou carte bancaire.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step-card glass">
                <div class="step-number">03</div>
                <div class="step-icon">📧</div>
                <h3>Recevez</h3>
                <p>Votre lien de téléchargement arrive instantanément dans votre boîte mail.</p>
            </div>
        </div>
    </div>
</section>

<!-- ======================== MODALE ACHAT ======================== -->
<div class="modal-overlay" id="purchaseModal" style="display:none;">
    <div class="modal glass">
        <button class="modal-close" onclick="closeModal()">✕</button>
        
        <div class="modal-header">
            <span class="modal-icon" id="modalIcon">📄</span>
            <h2 id="modalTitle">Titre Produit</h2>
            <div class="modal-price">
                <span id="modalPrice">0 FCFA</span>
            </div>
        </div>

        <form class="modal-form" id="purchaseForm">
            <input type="hidden" id="productId" name="product_id">
            
            <div class="form-group">
                <label for="customerName">Votre prénom *</label>
                <input type="text" id="customerName" name="customer_name" 
                       placeholder="Ex: Amadou" required>
            </div>

            <div class="form-group">
                <label for="customerEmail">Votre email *</label>
                <input type="email" id="customerEmail" name="customer_email" 
                       placeholder="votre@email.com" required>
            </div>

            <div class="form-group">
                <label for="customerEmailConfirm">Confirmer l'email *</label>
                <input type="email" id="customerEmailConfirm" 
                       placeholder="Confirmez votre email" required>
            </div>

            <div class="form-group checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="newsletter_optin" id="newsletterOptin" value="1">
                    <span class="checkbox-custom"></span>
                    📧 Recevoir nos prochaines pépites digitales par mail
                </label>
            </div>

            <div class="security-badge">
                <span>🔒</span>
                <small>Paiement 100% sécurisé • Livraison instantanée • Satisfait ou remboursé</small>
            </div>

            <button type="submit" class="btn-primary btn-full" id="payBtn">
                <span>💳</span> Procéder au paiement
            </button>
        </form>

        <div class="payment-methods">
            <img src="assets/img/wave.png" alt="Wave" onerror="this.style.display='none'">
            <img src="assets/img/orange-money.png" alt="Orange Money" onerror="this.style.display='none'">
            <span class="payment-text">PayTech • Wave • Orange Money • Carte</span>
        </div>
    </div>
</div>

<!-- ======================== CONTACT ======================== -->
<section class="contact-section" id="contact">
    <div class="container">
        <div class="contact-card glass">
            <h2>💬 Une question ?</h2>
            <p>Notre support est disponible 7j/7 pour vous aider.</p>
            <div class="contact-links">
                <a href="mailto:contact@digitalhub.sn" class="btn-secondary glass">📧 Email</a>
                <a href="https://wa.me/221XXXXXXXX" class="btn-secondary glass">💬 WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<!-- ======================== FOOTER ======================== -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-brand">
                <span class="logo-icon">⚡</span>
                <span class="logo-text">Digital<span class="gradient-text">Hub</span></span>
                <p>La marketplace des créateurs digitaux en Afrique.</p>
            </div>
            <div class="footer-links">
                <h4>Navigation</h4>
                <a href="#products">Produits</a>
                <a href="#how-it-works">Comment ça marche</a>
                <a href="#contact">Contact</a>
            </div>
            <div class="footer-legal">
                <h4>Légal</h4>
                <a href="#">CGV</a>
                <a href="#">Politique de confidentialité</a>
                <a href="#">Remboursements</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?= date('Y') ?> Digital Hub. Tous droits réservés.</p>
            <p>Développé avec précision par 
                <a href="https://moussadioufportfolio.kesug.com" target="_blank" class="gradient-text">
                    Moussa Diouf
                </a>
            </p>
        </div>
    </div>
</footer>

<!-- Loader -->
<div class="page-loader" id="pageLoader">
    <div class="loader-logo">
        <span>⚡</span>
        <div class="loader-bar"></div>
    </div>
</div>

<!-- Toast -->
<div class="toast-container" id="toastContainer"></div>

<script src="assets/js/main.js"></script>
</body>
</html>