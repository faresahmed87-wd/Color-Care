<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('feedback_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
        $loggedIn = isLoggedIn();
        $user = $loggedIn ? getCurrentUser() : null;
        $userEmail = $loggedIn ? (string)($user['email'] ?? '') : '';
        $userName = $loggedIn ? (string)($user['name'] ?? '') : '';
    ?>

    <!-- Feedback / Complaints Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container" style="max-width: 900px; margin: 0 auto;">
            <div class="features-header" style="text-align: center;">
                <h2 class="features-title"><?php echo t('feedback_title'); ?></h2>
                <p style="color: #64748b; margin-top: 10px; font-size: 1.05rem;">
                <?php echo t('feedback_subtitle'); ?>
                </p>
            </div>
            <div style="margin-top: 40px;">
                <div class="feature-card" style="padding: 32px; border-radius: 0px;">
                    <?php if (isset($_GET['sent']) && $_GET['sent'] === '1'): ?>
                        <div style="margin-bottom: 16px; padding: 12px 14px; border-radius: 12px; background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.18); color: #1e40af;">
                            <?php echo t('feedback_sent'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_GET['error']) && $_GET['error'] === 'name'): ?>
                        <div style="margin-bottom: 16px; padding: 12px 14px; border-radius: 12px; background: rgba(220, 38, 38, 0.06); border: 1px solid rgba(220, 38, 38, 0.2); color: #991b1b;">
                            <?php echo t('feedback_error_name'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_GET['error']) && $_GET['error'] === 'message'): ?>
                        <div style="margin-bottom: 16px; padding: 12px 14px; border-radius: 12px; background: rgba(220, 38, 38, 0.06); border: 1px solid rgba(220, 38, 38, 0.2); color: #991b1b;">
                            <?php echo t('feedback_error_message'); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_GET['error']) && $_GET['error'] === 'email'): ?>
                        <div style="margin-bottom: 16px; padding: 12px 14px; border-radius: 12px; background: rgba(220, 38, 38, 0.06); border: 1px solid rgba(220, 38, 38, 0.2); color: #991b1b;">
                            <?php echo t('feedback_error_email'); ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?php echo baseUrl('feedback'); ?>" style="display: grid; gap: 20px;">
                        <div style="padding: 12px 14px; border-radius: 12px; background: rgba(37, 99, 235, 0.06); border: 1px solid rgba(37, 99, 235, 0.14); color: #1e293b; font-size: 0.95rem;">
                            <?php echo t('signin_email'); ?>: <strong><?php echo e($userEmail); ?></strong>
                        </div>
                        <?php if ($userName !== ''): ?>
                            <div style="padding: 12px 14px; border-radius: 12px; background: rgba(37, 99, 235, 0.04); border: 1px solid rgba(37, 99, 235, 0.12); color: #1e293b; font-size: 0.95rem;">
                                <?php echo t('feedback_name'); ?>: <strong><?php echo e($userName); ?></strong>
                            </div>
                        <?php endif; ?>

                        <div>
                            <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b;">
                                <?php echo t('feedback_type'); ?>
                            </label>
                            <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.95rem; color: #4b5563;">
                                    <input type="radio" name="type" value="opinion" checked>
                                    <span><?php echo t('feedback_type_opinion'); ?></span>
                                </label>
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.95rem; color: #4b5563;">
                                    <input type="radio" name="type" value="complaint">
                                    <span><?php echo t('feedback_type_complaint'); ?></span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="fb_message" style="display: block; margin-bottom: 6px; font-weight: 600; color: #1e293b;">
                                <?php echo t('feedback_message'); ?>
                            </label>
                            <textarea id="fb_message" name="message" rows="5" class="feedback-input" placeholder="<?php echo t('feedback_message_placeholder'); ?>" style="width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.95rem; resize: vertical;"></textarea>
                        </div>

                        <p style="font-size: 0.85rem; color: #94a3b8;">
                            <?php echo t('feedback_note'); ?>
                        </p>

                        <button type="submit" class="signin-btn" style="width: fit-content; padding: 12px 22px; font-size: 0.95rem;">
                            <?php echo t('feedback_submit'); ?>
                        </button>
                    </form>
                </div>

                <div style="text-align: center; margin-top: 30px;">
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

