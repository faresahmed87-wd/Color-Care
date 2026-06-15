<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('home_our_services'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Services Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('home_our_services'); ?></h2>
                <p class="products-subtitle"><?php echo t('home_services_desc'); ?></p>
            </div>
            
            <div class="features-grid">
                <a href="<?php echo baseUrl('service/full-body-paint'); ?>" class="feature-card" style="text-decoration: none; display: block; cursor: pointer;">
                    <h3 class="feature-title"><?php echo t('home_full_body_paint'); ?></h3>
                    <p class="feature-description"><?php echo t('home_full_body_paint_desc'); ?></p>
                </a>
                
                <a href="<?php echo baseUrl('service/spot-repairs'); ?>" class="feature-card" style="text-decoration: none; display: block; cursor: pointer;">
                    <h3 class="feature-title"><?php echo t('home_spot_repairs'); ?></h3>
                    <p class="feature-description"><?php echo t('home_spot_repairs_desc'); ?></p>
                </a>
                
                <a href="<?php echo baseUrl('service/color-matching'); ?>" class="feature-card" style="text-decoration: none; display: block; cursor: pointer;">
                    <h3 class="feature-title"><?php echo t('home_color_matching'); ?></h3>
                    <p class="feature-description"><?php echo t('home_color_matching_desc'); ?></p>
                </a>
                
                <a href="<?php echo baseUrl('service/paint-protection'); ?>" class="feature-card" style="text-decoration: none; display: block; cursor: pointer;">
                    <h3 class="feature-title"><?php echo t('home_paint_protection'); ?></h3>
                    <p class="feature-description"><?php echo t('home_paint_protection_desc'); ?></p>
                </a>
                
                <a href="<?php echo baseUrl('service/custom-finishes'); ?>" class="feature-card" style="text-decoration: none; display: block; cursor: pointer;">
                    <h3 class="feature-title"><?php echo t('home_custom_finishes'); ?></h3>
                    <p class="feature-description"><?php echo t('home_custom_finishes_desc'); ?></p>
                </a>
                <a href="<?php echo baseUrl('service/consultation'); ?>" class="feature-card" style="text-decoration: none; display: block; cursor: pointer;">
                    <h3 class="feature-title">
                        <?php echo getLanguage() === 'ar' ? 'استشارة' : 'Consultation'; ?>
                    </h3>
                    <p class="feature-description">
                        <?php echo getLanguage() === 'ar'
                            ? 'استشارات احترافية لاختيار الألوان والخدمات الأنسب لسيارتك.'
                            : 'Professional consultation to help you choose the right colors and services for your vehicle.'; ?>
                    </p>
                </a>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>


