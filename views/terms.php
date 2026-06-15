<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('terms_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Terms of Service Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container" style="max-width: 900px; margin: 0 auto;">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('terms_title'); ?></h2>
                <p style="color: #64748b; margin-top: 10px;"><?php echo t('terms_last_updated'); ?>: <?php echo date('F d, Y'); ?></p>
            </div>
            
            <div style="margin-top: 40px; line-height: 1.8; color: #333;">
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_intro_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 20px;">
                        <?php echo t('terms_intro_desc'); ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_acceptance_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_acceptance_desc'); ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_services_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_services_desc'); ?>
                    </p>
                    <ul style="margin-left: 20px; margin-top: 15px;">
                        <li style="margin-bottom: 10px;"><?php echo t('terms_services_paint'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_services_repair'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_services_matching'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_services_protection'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_services_products'); ?></li>
                    </ul>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_orders_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_orders_desc'); ?>
                    </p>
                    <ul style="margin-left: 20px; margin-top: 15px;">
                        <li style="margin-bottom: 10px;"><?php echo t('terms_orders_pricing'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_orders_payment'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_orders_cancellation'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_orders_refund'); ?></li>
                    </ul>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_warranty_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_warranty_desc'); ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_liability_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_liability_desc'); ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_conduct_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_conduct_desc'); ?>
                    </p>
                    <ul style="margin-left: 20px; margin-top: 15px;">
                        <li style="margin-bottom: 10px;"><?php echo t('terms_conduct_accurate'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_conduct_respectful'); ?></li>
                        <li style="margin-bottom: 10px;"><?php echo t('terms_conduct_legal'); ?></li>
                    </ul>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_intellectual_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_intellectual_desc'); ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_changes_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_changes_desc'); ?>
                    </p>
                </div>
                
                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 1.5rem; margin-bottom: 20px; color: #1e293b;"><?php echo t('terms_contact_title'); ?></h3>
                    <p style="font-size: 1.1rem; margin-bottom: 15px;">
                        <?php echo t('terms_contact_desc'); ?>
                    </p>
                    <p style="font-size: 1.1rem;" dir="<?php echo getLanguage() === 'ar' ? 'rtl' : 'ltr'; ?>">
                        <strong><?php echo t('contact_email'); ?>:</strong> <a href="mailto:colorcare0@gmail.com" style="color: #2563eb; text-decoration: none; transition: color 0.3s ease; font-weight: 500;">colorcare0@gmail.com</a><br>
                        <strong><?php echo t('contact_phone'); ?>:</strong> <a href="tel:01093736888" style="color: #2563eb; text-decoration: none; transition: color 0.3s ease; font-weight: 500;">01093736888</a>
                    </p>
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
