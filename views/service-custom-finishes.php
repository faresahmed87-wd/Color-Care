<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('home_custom_finishes'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Service Detail Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container" style="max-width: 900px; margin: 0 auto;">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('home_custom_finishes'); ?></h2>
                <p class="products-subtitle"><?php echo t('home_custom_finishes_desc'); ?></p>
            </div>
            
            <div style="margin-top: 40px;">
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; color: #333;">
                    <?php echo getLanguage() === 'ar' 
                        ? 'إنهاءات طلاء مخصصة وتأثيرات فريدة لتميز سيارتك. نقدم مجموعة واسعة من التأثيرات الخاصة مثل الميتاليك واللؤلؤي والمات.'
                        : 'Custom paint finishes and unique effects to make your vehicle stand out. We offer a wide range of special effects like metallic, pearl, and matte.'; ?>
                </p>
                
                <ul class="feature-list" style="margin-top: 30px;">
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'طلاءات ميتاليك متعددة الطبقات' : 'Multi-layer metallic finishes'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'تأثيرات لؤلؤية ولامعة' : 'Pearl and glossy effects'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'إنهاءات مات ولامع' : 'Matte and glossy finishes'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'تصاميم مخصصة حسب الطلب' : 'Custom designs on request'; ?></div>
                    </li>
                </ul>
                
                <div style="text-align: center; margin-top: 40px;">
                    <a href="<?php echo baseUrl('services'); ?>" class="signin-btn" style="display: inline-block;">
                        <?php echo t('service_back_to_services'); ?>
                    </a>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                        <?php echo t('contact_return_home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>
</body>
</html>

