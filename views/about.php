<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('about_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- About Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container" style="max-width: 900px; margin: 0 auto;">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('about_title'); ?></h2>
            </div>
            
            <div style="margin-top: 40px;">
                <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('about_our_story'); ?></h3>
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; color: #333;">
                    <?php echo t('about_story_desc'); ?>
                </p>
                
                <div class="stats-grid" style="margin-top: 40px;">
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
                
                <ul class="feature-list" style="margin-top: 30px;">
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
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>

