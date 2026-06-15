<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($product) ? t($product['name_key']) : t('products_title'); ?> - <?php echo e(APP_NAME); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo faviconUrl(); ?>">
    <link rel="shortcut icon" href="<?php echo faviconUrl(); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <style>
        @media (max-width: 968px) {
            .product-detail-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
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
        if (!isset($product) || !$product) {
            // Product not found
            echo '<section class="features-section" style="padding: 120px 0 60px;">';
            echo '<div class="features-container">';
            echo '<div class="feature-card" style="max-width: 600px; margin: 0 auto; text-align: center;">';
            echo '<h2 class="features-title">' . t('product_not_found') . '</h2>';
            echo '<p class="feature-description">' . t('product_not_found_desc') . '</p>';
            echo '<a href="' . baseUrl('products') . '" class="feature-card-btn">' . t('products_back_to_products') . '</a>';
            echo '</div></div></section>';
            include BASE_PATH . '/includes/footer.php';
            exit;
        }

        $categoryMeta = [
            'automotive' => ['title' => t('categories_automotive_paints')],
            'primers' => ['title' => t('categories_primers')],
            'polyester-putty' => ['title' => t('categories_polyester_putty')],
            'polyfiber-putty' => ['title' => t('categories_polyfiber_putty')],
            'clear-coats' => ['title' => t('categories_clear_coats')],
            'wood-coatings' => ['title' => t('categories_wood_coatings')],
        ];
    ?>
    
    <!-- Product Detail Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <!-- Breadcrumb -->
            <div style="margin-bottom: 30px; font-size: 0.9rem; color: #64748b; max-width: 1000px; margin-left: auto; margin-right: auto;">
                <a href="<?php echo baseUrl(); ?>" style="color: #2563eb; text-decoration: none;"><?php echo t('product_home'); ?></a>
                <span style="margin: 0 8px;">/</span>
                <a href="<?php echo baseUrl('products'); ?>" style="color: #2563eb; text-decoration: none;"><?php echo t('nav_products'); ?></a>
                <span style="margin: 0 8px;">/</span>
                <span><?php echo t($product['name_key']); ?></span>
            </div>

            <!-- Product Card -->
            <div class="feature-card" style="max-width: 1000px; margin: 0 auto; padding: 40px;">
                <div class="product-detail-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: start; margin-bottom: 40px;">
                    <!-- Product Color Card -->
                    <div>
                        <?php
                            $productColor = getProductColor($product['id']);
                            $isMetallic = strpos($product['id'], 'metallic') !== false || strpos($product['id'], 'chrome') !== false || strpos($product['id'], 'pearl') !== false;
                            $isMatte = strpos($product['id'], 'matte') !== false;
                            $isClear = strpos($product['id'], 'clear') !== false || strpos($product['category'], 'clear-coats') !== false;
                            
                            // Create gradient for metallic/pearl effects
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
                        <div class="product-color-card" style="width: 100%; min-height: 600px; aspect-ratio: 3/4; border-radius: 20px; overflow: hidden; background: <?php echo $gradient; ?>; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15); position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 2px solid rgba(255, 255, 255, 0.2);">
                            <!-- Color Swatch -->
                            <div style="width: 80%; max-width: 400px; aspect-ratio: 1; border-radius: 16px; background: <?php echo $productColor; ?>; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3), inset 0 2px 8px rgba(255, 255, 255, 0.1); margin-bottom: 30px; position: relative; overflow: hidden;">
                                <?php if ($isMetallic): ?>
                                    <!-- Metallic shine effect -->
                                    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 50%, rgba(0,0,0,0.2) 100%); pointer-events: none;"></div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Color Name -->
                            <div style="text-align: center; padding: 0 20px;">
                                <div style="font-size: 1.2rem; font-weight: 700; color: <?php echo $isClear || $productColor === '#f8fafc' || $productColor === '#ffffff' ? '#1e293b' : '#ffffff'; ?>;">
                                    <?php echo t($product['name_key']); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div>
                        <div style="margin-bottom: 16px;">
                            <span style="display: inline-block; padding: 8px 16px; background: rgba(37, 99, 235, 0.1); color: #2563eb; border-radius: 8px; font-size: 0.9rem; font-weight: 600;"> 
                                <?php echo $categoryMeta[$product['category']]['title'] ?? ''; ?>
                            </span>
                            <?php $soldOut = isProductSoldOut($product['id']); ?>
                            <?php if ($soldOut): ?>
                                <span style="display: inline-block; padding: 8px 16px; background: #dc2626; color: #fff; border-radius: 8px; font-size: 0.9rem; font-weight: 700; margin-left: 8px; text-transform: uppercase;"><?php echo t('product_sold_out'); ?></span>
                            <?php endif; ?>
                            <?php if (isAdmin()): ?>
                                <form method="post" action="<?php echo baseUrl('admin/products/toggle'); ?>" style="display: inline-block; margin-left: 8px;">
                                    <input type="hidden" name="product_id" value="<?php echo e($product['id']); ?>">
                                    <input type="hidden" name="redirect" value="<?php echo e($_SERVER['REQUEST_URI'] ?? baseUrl('product/' . $product['id'])); ?>">
                                    <button type="submit" class="signin-btn" style="padding: 6px 12px; font-size: 0.8rem;">
                                        <?php echo $soldOut ? t('admin_products_mark_available') : t('admin_products_mark_sold_out'); ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                        
                        <h1 class="feature-title" style="margin-bottom: 20px; font-size: 2.5rem; line-height: 1.2;">
                            <?php echo t($product['name_key']); ?>
                        </h1>
                        
                        <p class="feature-description" style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; color: #64748b;">
                            <?php echo t($product['desc_key']); ?>
                        </p>

                        <!-- Price section removed as per requirements -->

                        <!-- Product Features -->
                        <div style="margin-bottom: 35px;">
                            <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; color: #1e293b;">
                                <?php echo t('product_features'); ?>
                            </h3>
                            <ul class="feature-list">
                                <?php
                                    $features = [
                                        'product_feature_quality' => t('product_feature_quality'),
                                        'product_feature_durability' => t('product_feature_durability'),
                                        'product_feature_protection' => t('product_feature_protection'),
                                        'product_feature_easy_apply' => t('product_feature_easy_apply'),
                                    ];
                                    foreach ($features as $feature): 
                                ?>
                                <li>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                    <div><?php echo $feature; ?></div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Action Buttons - Equal Size -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <a href="<?php echo baseUrl('contact'); ?>" class="feature-card-btn" style="width: 100%; text-align: center; justify-content: center; padding: 16px 24px; font-size: 1rem; font-weight: 600;">
                                <?php echo t('product_contact_us'); ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </a>
                            <a href="<?php echo baseUrl('products'); ?>" class="feature-card-btn" style="width: 100%; text-align: center; justify-content: center; padding: 16px 24px; font-size: 1rem; font-weight: 600;">
                                <?php echo t('products_back_to_products'); ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Additional Details -->
                <div style="margin-top: 50px; padding-top: 40px; border-top: 2px solid rgba(37, 99, 235, 0.1);">
                    <h3 style="font-size: 1.6rem; font-weight: 700; margin-bottom: 30px; color: #1e293b; text-align: center;">
                        <?php echo t('product_additional_info'); ?>
                    </h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                        <div style="padding: 24px; background: rgba(255, 255, 255, 0.6); border-radius: 12px; border: 1px solid rgba(37, 99, 235, 0.1);">
                            <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: #2563eb;">
                                <?php echo t('product_specifications'); ?>
                            </h4>
                            <p style="color: #64748b; line-height: 1.8; font-size: 0.95rem;">
                                <?php echo t('product_specifications_desc'); ?>
                            </p>
                        </div>
                        <div style="padding: 24px; background: rgba(255, 255, 255, 0.6); border-radius: 12px; border: 1px solid rgba(37, 99, 235, 0.1);">
                            <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: #2563eb;">
                                <?php echo t('product_application'); ?>
                            </h4>
                            <p style="color: #64748b; line-height: 1.8; font-size: 0.95rem;">
                                <?php echo t('product_application_desc'); ?>
                            </p>
                        </div>
                        <div style="padding: 24px; background: rgba(255, 255, 255, 0.6); border-radius: 12px; border: 1px solid rgba(37, 99, 235, 0.1);">
                            <h4 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 12px; color: #2563eb;">
                                <?php echo t('product_warranty'); ?>
                            </h4>
                            <p style="color: #64748b; line-height: 1.8; font-size: 0.95rem;">
                                <?php echo t('product_warranty_desc'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>
</body>
</html>

