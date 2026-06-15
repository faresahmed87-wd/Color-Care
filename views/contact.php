<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('contact_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Contact Section -->
    <section class="contact-section-new" style="padding: 60px 0 40px;">
        <div class="contact-wrapper" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            
            <!-- Header -->
            <div class="contact-page-header" style="text-align: center; margin-bottom: 40px;">
                <h1 style="font-size: 3rem; font-weight: 800; color: #1e293b; margin-bottom: 16px; letter-spacing: -1px;">
                    <?php echo t('contact_title'); ?>
                </h1>
                <p style="font-size: 1.2rem; color: #64748b; max-width: 600px; margin: 0 auto; line-height: 1.8;">
                    <?php echo t('contact_subtitle'); ?>
                </p>
            </div>

            <!-- Contact Information Grid -->
            <div class="contact-info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; margin-bottom: 30px; align-items: start;">
                
                <!-- Address -->
                <div class="contact-info-item" style="display: flex; align-items: flex-start; gap: 20px;">
                    <div style="flex-shrink: 0; width: 56px; height: 56px; background: linear-gradient(135deg, #2563eb, #3b82f6); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; letter-spacing: 0.3px;"><?php echo t('contact_address'); ?></h3>
                        <p style="font-size: 1.3rem; color: #64748b; line-height: 1.7; margin: 0;">
                            <a href="https://maps.app.goo.gl/D8ou2Ke2NscW2pCXA?g_st=aw" target="_blank" rel="noopener noreferrer" style="color: #2563eb; text-decoration: none; transition: color 0.3s ease; font-weight: 500;">Location</a>
                        </p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="contact-info-item" style="display: flex; align-items: flex-start; gap: 20px; padding-left: 40px;">
                    <div style="flex-shrink: 0; width: 56px; height: 56px; background: linear-gradient(135deg, #2563eb, #3b82f6); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; letter-spacing: 0.3px;"><?php echo t('contact_phone'); ?></h3>
                        <p style="font-size: 1.3rem; color: #64748b; line-height: 1.7; margin: 0;">
                            <a href="tel:01093736888" style="color: #2563eb; text-decoration: none; transition: color 0.3s ease; font-weight: 500;">01093736888</a>
                        </p>
                    </div>
                </div>

                <!-- Email -->
                <div class="contact-info-item" style="display: flex; align-items: flex-start; gap: 20px;">
                    <div style="flex-shrink: 0; width: 56px; height: 56px; background: linear-gradient(135deg, #2563eb, #3b82f6); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; letter-spacing: 0.3px;"><?php echo t('contact_email'); ?></h3>
                        <p style="font-size: 1.3rem; color: #64748b; line-height: 1.7; margin: 0;">
                            <a href="mailto:colorcare0@gmail.com" style="color: #2563eb; text-decoration: none; transition: color 0.3s ease; font-weight: 500;">colorcare0@gmail.com</a>
                        </p>
                    </div>
                </div>

                <!-- Hours -->
                <div class="contact-info-item" style="display: flex; align-items: flex-start; gap: 20px; padding-left: 40px;">
                    <div style="flex-shrink: 0; width: 56px; height: 56px; background: linear-gradient(135deg, #2563eb, #3b82f6); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; letter-spacing: 0.3px;"><?php echo t('contact_hours'); ?></h3>
                        <p style="font-size: 1.3rem; color: #64748b; line-height: 1.7; margin: 0;"><?php echo t('contact_hours_value'); ?></p>
                    </div>
                </div>

            </div>

            <!-- Call to Action -->
            <div style="text-align: center; margin-top: 40px;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>

        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>

    <style>
        /* Remove all card styling */
        .contact-info-item {
            background: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            border: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
        }

        .contact-info-item:hover {
            transform: none !important;
            box-shadow: none !important;
        }

        /* Original font sizes */
        .contact-info-item h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            color: #1e293b !important;
            margin-bottom: 12px !important;
        }

        .contact-info-item p {
            font-size: 1.3rem !important;
            color: #64748b !important;
        }

        .contact-info-item a {
            font-size: 1.3rem !important;
        }

        .contact-info-item a:hover {
            color: #1e40af !important;
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .contact-info-grid {
                grid-template-columns: 1fr !important;
                gap: 30px !important;
            }

            .contact-page-header h1 {
                font-size: 2.2rem !important;
            }

            .contact-page-header p {
                font-size: 1.1rem !important;
            }

            .contact-info-item {
                gap: 16px !important;
                padding-left: 0 !important;
            }

            .contact-info-item > div:first-child {
                width: 48px !important;
                height: 48px !important;
            }

            .contact-info-item svg {
                width: 24px !important;
                height: 24px !important;
            }

            .contact-info-item h3 {
                font-size: 1.3rem !important;
            }

            .contact-info-item p {
                font-size: 1.1rem !important;
            }
        }
    </style>
