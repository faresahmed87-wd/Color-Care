<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('home_full_body_paint'); ?> - <?php echo e(APP_NAME); ?></title>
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
                <h2 class="features-title"><?php echo t('home_full_body_paint'); ?></h2>
                <p class="products-subtitle"><?php echo t('home_full_body_paint_desc'); ?></p>
            </div>
            
            <div style="margin-top: 40px;">
                <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; color: #333;">
                    <?php echo getLanguage() === 'ar' 
                        ? 'نقدم خدمة دهان كاملة للجسم بجودة عالية واحترافية. نستخدم أحدث التقنيات ومواد الطلاء المميزة لضمان نتائج مثالية تدوم طويلاً.'
                        : 'We provide complete full body paint service with high quality and professionalism. We use the latest technology and premium paint materials to ensure perfect results that last long.'; ?>
                </p>
                
                <ul class="feature-list" style="margin-top: 30px;">
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'إزالة الطلاء القديم بالكامل' : 'Complete removal of old paint'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'معالجة السطح وإصلاح العيوب' : 'Surface treatment and defect repair'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'طبقة أساسية عالية الجودة' : 'High-quality primer coat'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'طلاء متعدد الطبقات' : 'Multi-layer paint application'; ?></div>
                    </li>
                    <li>
                        <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <div><?php echo getLanguage() === 'ar' ? 'طبقة حماية نهائية' : 'Final protective clear coat'; ?></div>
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

