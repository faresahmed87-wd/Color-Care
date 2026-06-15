<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('categories_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Categories Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('categories_title'); ?></h2>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <img src="<?php echo asset('images/img.png'); ?>" alt="Spray gun icon">
                    </div>
                    <h3 class="feature-title"><?php echo t('categories_automotive_paints'); ?></h3>
                    <p class="feature-description"><?php echo t('categories_automotive_desc'); ?></p>
                    <a href="<?php echo baseUrl('products/automotive'); ?>" class="feature-card-btn">
                        <?php echo t('categories_view_products'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 18h16v2H4z"/>
                            <path d="M6 18V8a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v10"/>
                            <path d="M8 6V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v1"/>
                            <path d="M12 4v2"/>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo t('categories_primers'); ?></h3>
                    <p class="feature-description"><?php echo t('categories_primers_desc'); ?></p>
                    <a href="<?php echo baseUrl('products/primers'); ?>" class="feature-card-btn">
                        <?php echo t('categories_view_products'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3 class="feature-title"><?php echo t('categories_clear_coats'); ?></h3>
                    <p class="feature-description"><?php echo t('categories_clear_coats_desc'); ?></p>
                    <a href="<?php echo baseUrl('products/clear-coats'); ?>" class="feature-card-btn">
                        <?php echo t('categories_view_products'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <img src="<?php echo asset('images/wood-board.png'); ?>" alt="Wood coatings icon">
                    </div>
                    <h3 class="feature-title"><?php echo t('categories_wood_coatings'); ?></h3>
                    <p class="feature-description"><?php echo t('categories_wood_coatings_desc'); ?></p>
                    <a href="<?php echo baseUrl('products/wood-coatings'); ?>" class="feature-card-btn">
                        <?php echo t('categories_view_products'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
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

