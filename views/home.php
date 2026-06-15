<?php
/**
 * Homepage view: hero section, featured automotive products slider, services grid.
 * Uses getAllProducts() for the slider; navbar and footer are included.
 */
?>
<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(APP_NAME); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo faviconUrl(); ?>">
    <link rel="shortcut icon" href="<?php echo faviconUrl(); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <!-- Site-wide Background -->
    <div class="site-background">
        <div class="site-bg-gradient site-bg-gradient-1"></div>
        <div class="site-bg-gradient site-bg-gradient-2"></div>
        <div class="site-bg-gradient site-bg-gradient-3"></div>
    </div>
    
    <?php include BASE_PATH . '/includes/navbar.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                </div>
                
                <h1 class="hero-title">
                    <?php echo t('home_hero_title'); ?>
                    <span class="hero-title-gradient"><?php echo t('home_hero_title_gradient'); ?></span>
                </h1>
                
                <p class="hero-description">
                    <?php echo t('home_hero_description'); ?>
                </p>
                
                <div class="hero-buttons">
                    <a href="<?php echo baseUrl('products'); ?>" class="hero-btn hero-btn-primary">
                        <span><?php echo t('home_shop_now'); ?></span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="<?php echo baseUrl('categories'); ?>" class="hero-btn hero-btn-secondary">
                        <span><?php echo t('home_browse_categories'); ?></span>
                    </a>
                </div>
                
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">26+</div>
                        <div class="stat-label"><?php echo t('home_years_experience'); ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label"><?php echo t('home_happy_customers'); ?></div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100%</div>
                        <div class="stat-label"><?php echo t('home_quality_guaranteed'); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="hero-background">
            <div class="bg-gradient bg-gradient-1"></div>
            <div class="bg-gradient bg-gradient-2"></div>
            <div class="bg-gradient bg-gradient-3"></div>
        </div>
    </section>
    
    <!-- Features Cards Section -->
    <section class="features-section">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('home_get_to_know_us'); ?></h2>
            </div>
            <div class="features-grid">
                <!-- Services Card -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <img src="<?php echo asset('images/img.png'); ?>" alt="Spray gun icon">
                    </div>
                    <h3 class="feature-title"><?php echo t('home_our_services'); ?></h3>
                    <p class="feature-description">
                        <?php echo t('home_services_desc'); ?>
                    </p>
                    <ul class="feature-list">
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div>
                                <a href="<?php echo baseUrl('service/full-body-paint'); ?>" style="text-decoration: none; color: inherit;">
                                    <strong><?php echo t('home_full_body_paint'); ?></strong> - <?php echo t('home_full_body_paint_desc'); ?>
                                </a>
                            </div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div>
                                <a href="<?php echo baseUrl('service/spot-repairs'); ?>" style="text-decoration: none; color: inherit;">
                                    <strong><?php echo t('home_spot_repairs'); ?></strong> - <?php echo t('home_spot_repairs_desc'); ?>
                                </a>
                            </div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div>
                                <a href="<?php echo baseUrl('service/color-matching'); ?>" style="text-decoration: none; color: inherit;">
                                    <strong><?php echo t('home_color_matching'); ?></strong> - <?php echo t('home_color_matching_desc'); ?>
                                </a>
                            </div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div>
                                <a href="<?php echo baseUrl('service/paint-protection'); ?>" style="text-decoration: none; color: inherit;">
                                    <strong><?php echo t('home_paint_protection'); ?></strong> - <?php echo t('home_paint_protection_desc'); ?>
                                </a>
                            </div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div>
                                <a href="<?php echo baseUrl('service/custom-finishes'); ?>" style="text-decoration: none; color: inherit;">
                                    <strong><?php echo t('home_custom_finishes'); ?></strong> - <?php echo t('home_custom_finishes_desc'); ?>
                                </a>
                            </div>
                        </li>
                    </ul>
                    <a href="<?php echo baseUrl('services'); ?>" class="feature-card-btn">
                        <?php echo t('home_view_all_services'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Reviews Card -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo t('home_customer_reviews'); ?></h3>
                    <div class="rating-box">
                        <div class="rating-number">4.9</div>
                        <div class="rating-stars">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <div class="rating-text"><?php echo t('home_based_on_reviews'); ?></div>
                    </div>
                    <div class="testimonial">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                            <div class="testimonial-author"><?php echo htmlspecialchars(t('home_review_1_author')); ?></div>
                        </div>
                        <div class="testimonial-stars">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <p class="testimonial-quote">
                            "<?php echo htmlspecialchars(t('home_review_1_quote')); ?>"
                        </p>
                    </div>
                    <div class="testimonial">
                        <div class="testimonial-header">
                            <div class="testimonial-avatar">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                            <div class="testimonial-author"><?php echo htmlspecialchars(t('home_review_2_author')); ?></div>
                        </div>
                        <div class="testimonial-stars">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                        <p class="testimonial-quote">
                            "<?php echo htmlspecialchars(t('home_review_2_quote')); ?>"
                        </p>
                    </div>
                    <a href="<?php echo baseUrl('reviews'); ?>" class="feature-card-btn">
                        <?php echo t('home_read_all_reviews'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
    </div>

                <!-- About Card -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo t('home_about_us'); ?></h3>
                    <p class="feature-description">
                        <?php echo t('home_about_desc'); ?>
                    </p>
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-number">26+</div>
                        <div class="stat-label"><?php echo t('home_years_experience_label'); ?></div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">50K+</div>
                        <div class="stat-label"><?php echo t('home_cars_painted'); ?></div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">98%</div>
                        <div class="stat-label"><?php echo t('home_satisfaction_rate'); ?></div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">24/7</div>
                        <div class="stat-label"><?php echo t('home_support'); ?></div>
                        </div>
                    </div>
                    <ul class="feature-list">
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div><?php echo t('home_certified_professionals'); ?></div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div><?php echo t('home_premium_quality'); ?></div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div><?php echo t('home_industry_technology'); ?></div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div><?php echo t('home_guaranteed_satisfaction'); ?></div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div><?php echo t('home_eco_friendly'); ?></div>
                        </li>
                        <li>
                            <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            <div><?php echo t('home_fast_service'); ?></div>
                        </li>
                    </ul>
                    <a href="<?php echo baseUrl('about'); ?>" class="feature-card-btn">
                        <?php echo t('home_learn_more'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Products Slider Section -->
    <section class="products-section">
        <div class="products-container">
            <div class="products-header">
                <h2 class="products-title"><?php echo t('home_available_products'); ?></h2>
                <p class="products-subtitle"><?php echo t('home_explore_collection'); ?></p>
            </div>
            
            <div class="products-slider-wrapper">
                <button class="slider-btn slider-btn-prev" id="prevBtn" aria-label="Previous">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </button>
                
                <div class="products-slider" id="productsSlider">
                    <?php
                    // Homepage slider = all visible Automotive Paints (same source as products page & /products/automotive)
                    $productsData = function_exists('getAllProducts') ? getAllProducts() : [];
                    $featuredProducts = $productsData['automotive'] ?? [];
                    
                    foreach ($featuredProducts as $product):
                        $productColor = getProductColor($product['id']);
                        $isMetallic = strpos($product['id'], 'metallic') !== false || strpos($product['id'], 'chrome') !== false || strpos($product['id'], 'pearl') !== false;
                        $isMatte = strpos($product['id'], 'matte') !== false;
                        if ($isMetallic) {
                            $lighter = adjustBrightness($productColor, 30);
                            $darker = adjustBrightness($productColor, -20);
                            $gradient = "linear-gradient(135deg, {$lighter} 0%, {$productColor} 50%, {$darker} 100%)";
                        } elseif ($isMatte) {
                            $gradient = $productColor;
                        } else {
                            $lighter = adjustBrightness($productColor, 15);
                            $darker = adjustBrightness($productColor, -15);
                            $gradient = "linear-gradient(135deg, {$lighter} 0%, {$productColor} 50%, {$darker} 100%)";
                        }
                    ?>
                    <?php $soldOut = isProductSoldOut($product['id']); ?>
                    <div class="product-card" <?php echo $soldOut ? 'style="position: relative; opacity: 0.85;"' : ''; ?>>
                        <?php if ($soldOut): ?>
                            <div style="position: absolute; top: 12px; left: 12px; right: 12px; z-index: 5; text-align: center;">
                                <span style="display: inline-block; padding: 6px 14px; background: #dc2626; color: #fff; font-size: 0.8rem; font-weight: 700; border-radius: 8px; text-transform: uppercase;"><?php echo t('product_sold_out'); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="product-image product-color-swatch" style="background: <?php echo $gradient; ?>;">
                            <?php if ($isMetallic): ?>
                                <div class="product-color-shine" aria-hidden="true"></div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo t($product['name_key']); ?></h3>
                            <p class="product-description"><?php echo t($product['desc_key']); ?></p>
                            <a href="<?php echo baseUrl('product/' . $product['id']); ?>" class="product-btn"><?php echo t('products_view_details'); ?></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <button class="slider-btn slider-btn-next" id="nextBtn" aria-label="Next">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </button>
    </div>
            

        </div>
    </section>
    
    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <!-- Company Info -->
                <div class="footer-column">
                    <div class="footer-logo">
                        <a href="<?php echo baseUrl(); ?>" class="footer-logo-text">Color Care</a>
                    </div>
                    <p class="footer-description">
                        <?php echo t('home_services_desc'); ?> 
                        <?php echo t('home_about_desc'); ?>
                    </p>
                    <div class="footer-social">
                        <a href="https://www.tiktok.com/@abdellah_kapci?_t=ZS-90f0kClK9m1&_r=1" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="TikTok">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column">
                    <h3 class="footer-title"><?php echo t('footer_quick_links'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo baseUrl(); ?>"><?php echo t('footer_home'); ?></a></li>
                        <li><a href="<?php echo baseUrl('about'); ?>"><?php echo t('home_about_us'); ?></a></li>
                        <li><a href="<?php echo baseUrl('services'); ?>"><?php echo t('home_our_services'); ?></a></li>
                        <li><a href="<?php echo baseUrl('products'); ?>"><?php echo t('nav_products'); ?></a></li>
                        <li><a href="<?php echo baseUrl('categories'); ?>"><?php echo t('nav_categories'); ?></a></li>
                        <li><a href="<?php echo baseUrl('reviews'); ?>"><?php echo t('footer_reviews'); ?></a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="footer-column">
                    <h3 class="footer-title"><?php echo t('home_our_services'); ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo baseUrl('service/full-body-paint'); ?>"><?php echo t('home_full_body_paint'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/spot-repairs'); ?>"><?php echo t('home_spot_repairs'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/color-matching'); ?>"><?php echo t('home_color_matching'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/paint-protection'); ?>"><?php echo t('home_paint_protection'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/custom-finishes'); ?>"><?php echo t('home_custom_finishes'); ?></a></li>
                        <li><a href="<?php echo baseUrl('service/consultation'); ?>"><?php echo t('footer_consultation'); ?></a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-column">
                    <h3 class="footer-title"><?php echo t('contact_title'); ?></h3>
                    <ul class="footer-contact">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span>
                                <a href="https://maps.app.goo.gl/D8ou2Ke2NscW2pCXA?g_st=aw" target="_blank" rel="noopener noreferrer" style="color: #64748b; text-decoration: none; transition: color 0.3s ease;">Location</a>
                            </span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <span>
                                <a href="tel:01093736888" style="color: #64748b; text-decoration: none; transition: color 0.3s ease;">01093736888</a>
                            </span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <span>
                                <a href="mailto:colorcare0@gmail.com" style="color: #64748b; text-decoration: none; transition: color 0.3s ease;">colorcare0@gmail.com</a>
                            </span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span><?php echo t('contact_hours_value'); ?></span>
                        </li>
                    </ul>
                </div>
    </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; <?php echo date('Y'); ?> Color Care. <?php echo t('footer_all_rights'); ?></p>
                </div>

                <!-- Feedback / Complaints Shortcut -->
                <div style="text-align: center; margin-bottom: 8px;">
                    <a href="<?php echo baseUrl('feedback'); ?>" class="signin-btn" style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; font-size: 0.9rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            <path d="M8 10h8"/>
                            <path d="M8 14h5"/>
                        </svg>
                        <span><?php echo t('footer_feedback'); ?></span>
                    </a>
                </div>

                <div class="footer-legal">
                    <a href="<?php echo baseUrl('privacy'); ?>"><?php echo t('footer_privacy_policy'); ?></a>
                    <span>|</span>
                    <a href="<?php echo baseUrl('terms'); ?>"><?php echo t('footer_terms_of_service'); ?></a>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo asset('js/main.js'); ?>"></script>
</body>
</html>