<?php
/**
 * Products view: category sliders (automotive, primers, polyester/polyfiber putty, clear coats, wood).
 * Renders all or a single category based on $activeCategory. Uses renderCategorySlider() helper.
 */
?>
<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('products_title'); ?> - <?php echo e(APP_NAME); ?></title>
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

    <?php
        // Determine active category (from router) or default
        $activeCategory = isset($category) ? $category : 'all';

        // Get products data from helper function
        $productsData = getAllProducts();

        $categoryMeta = [
            'automotive' => [
                'title' => t('categories_automotive_paints'),
                'desc'  => t('categories_automotive_desc'),
            ],
            'primers' => [
                'title' => t('categories_primers'),
                'desc'  => t('categories_primers_desc'),
            ],
            'polyester-putty' => [
                'title' => t('categories_polyester_putty'),
                'desc'  => t('categories_polyester_putty_desc'),
            ],
            'polyfiber-putty' => [
                'title' => t('categories_polyfiber_putty'),
                'desc'  => t('categories_polyfiber_putty_desc'),
            ],
            'clear-coats' => [
                'title' => t('categories_clear_coats'),
                'desc'  => t('categories_clear_coats_desc'),
            ],
            'wood-coatings' => [
                'title' => t('categories_wood_coatings'),
                'desc'  => t('categories_wood_coatings_desc'),
            ],
        ];
    ?>
    
    <!-- Products Section -->
    <section class="products-section" style="padding: 120px 0 80px;">
        <div class="products-container">
            <?php
                // Helper to render a slider section
                function renderCategorySlider($catKey, $productsData, $categoryMeta) {
                    $sliderId = 'productsSlider-' . $catKey;
                    $prevId   = 'prevBtn-' . $catKey;
                    $nextId   = 'nextBtn-' . $catKey;
                    $dotsId   = 'sliderDots-' . $catKey;
                    $title    = $categoryMeta[$catKey]['title'] ?? '';
                    $desc     = $categoryMeta[$catKey]['desc'] ?? '';
                    $products = $productsData[$catKey] ?? [];
            ?>
            <div class="products-header" style="margin-top: 32px;">
                <h2 class="products-title"><?php echo $title; ?></h2>
                <p class="products-subtitle"><?php echo $desc; ?></p>
            </div>
            
            <div class="products-slider-wrapper">
                <button class="slider-btn slider-btn-prev" id="<?php echo $prevId; ?>" aria-label="Previous">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </button>
                
                <div class="products-slider" id="<?php echo $sliderId; ?>">
                    <?php foreach ($products as $product):
                        $productColor = getProductColor($product['id']);
                        $isMetallic = strpos($product['id'], 'metallic') !== false || strpos($product['id'], 'chrome') !== false || strpos($product['id'], 'pearl') !== false;
                        $isMatte = strpos($product['id'], 'matte') !== false;
                        $isClear = strpos($product['id'], 'clear') !== false || ($product['category'] ?? '') === 'clear-coats';
                        if ($isMetallic) {
                            $lighter = adjustBrightness($productColor, 30);
                            $darker = adjustBrightness($productColor, -20);
                            $gradient = "linear-gradient(135deg, {$lighter} 0%, {$productColor} 50%, {$darker} 100%)";
                        } elseif ($isMatte) {
                            $gradient = $productColor;
                        } elseif ($isClear) {
                            $gradient = "linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.7) 100%)";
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
                                <a href="<?php echo baseUrl('product/' . $product['id']); ?>" class="product-btn">
                                    <?php echo t('products_view_details'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="slider-btn slider-btn-next" id="<?php echo $nextId; ?>" aria-label="Next">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </button>
            </div>
            <?php } // end helper ?>
            <?php
                if ($activeCategory === 'all') {
                    // Show all categories, stacked sliders
                    renderCategorySlider('automotive', $productsData, $categoryMeta);
                    renderCategorySlider('primers', $productsData, $categoryMeta);
                    renderCategorySlider('polyester-putty', $productsData, $categoryMeta);
                    renderCategorySlider('polyfiber-putty', $productsData, $categoryMeta);
                    renderCategorySlider('clear-coats', $productsData, $categoryMeta);
                    renderCategorySlider('wood-coatings', $productsData, $categoryMeta);
                } elseif ($activeCategory === 'primers') {
                    // Primers & Basecoats page: show Primers + Polyester Putty + Polyfiber Putty sliders
                    renderCategorySlider('primers', $productsData, $categoryMeta);
                    renderCategorySlider('polyester-putty', $productsData, $categoryMeta);
                    renderCategorySlider('polyfiber-putty', $productsData, $categoryMeta);
                } else {
                    // Single category view (e.g. automotive, clear-coats, wood-coatings, polyester-putty, polyfiber-putty)
                    if (isset($productsData[$activeCategory])) {
                        renderCategorySlider($activeCategory, $productsData, $categoryMeta);
                    } else {
                        echo '<p style="text-align:center; color:#64748b;">No products found for this category.</p>';
                    }
                }
            ?>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>

