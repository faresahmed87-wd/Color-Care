<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('verify_email_title'); ?> - <?php echo e(APP_NAME); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo faviconUrl(); ?>">
    <link rel="shortcut icon" href="<?php echo faviconUrl(); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <div class="site-background">
        <div class="site-bg-gradient site-bg-gradient-1"></div>
        <div class="site-bg-gradient site-bg-gradient-2"></div>
        <div class="site-bg-gradient site-bg-gradient-3"></div>
    </div>
    <?php include BASE_PATH . '/includes/navbar.php'; ?>

    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('verify_email_title'); ?></h2>
            </div>
            <div class="feature-card" style="max-width: 500px; margin: 0 auto; position: relative;">
                <?php if (empty($pending)): ?>
                    <p style="color: #64748b; text-align: center;"><?php echo t('verify_email_invalid'); ?></p>
                    <div style="text-align: center; margin-top: 24px;">
                        <a href="<?php echo baseUrl('register'); ?>" class="signin-btn"><?php echo t('verify_email_back_register'); ?></a>
                    </div>
                <?php else: ?>
                    <p style="color: #64748b; margin-bottom: 24px;"><?php echo t('verify_email_set_password'); ?></p>
                    <?php if (!empty($_GET['error'])): ?>
                        <div style="margin-bottom: 16px; padding: 12px; border-radius: 8px; background: rgba(239, 68, 68, 0.1); color: #dc2626;">
                            <?php echo t($_GET['error'] === 'mismatch' ? 'register_password_mismatch' : 'verify_email_invalid'); ?>
                        </div>
                    <?php endif; ?>
                    <form method="post" action="<?php echo baseUrl('verify-email'); ?>" style="display: grid; gap: 20px;">
                        <input type="hidden" name="token" value="<?php echo e($token); ?>">
                        <div>
                            <label for="password" style="display: block; margin-bottom: 8px; font-weight: 600;"><?php echo t('signin_password'); ?></label>
                            <div style="position: relative;">
                                <input type="password" id="password" name="password" required minlength="6"
                                    style="width: 100%; padding: 12px 16px; padding-right: 45px; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 8px; font-size: 1rem; box-sizing: border-box;"
                                    oninput="toggleVerifyPasswordIcon('password')">
                                <button type="button" id="password-toggle-btn" class="password-toggle-btn" onclick="toggleVerifyPasswordVisibility('password')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 4px; display: none; align-items: center; justify-content: center; z-index: 20; color: #64748b;">
                                    <svg id="password-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="confirm_password" style="display: block; margin-bottom: 8px; font-weight: 600;"><?php echo t('register_confirm_password'); ?></label>
                            <div style="position: relative;">
                                <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                                    style="width: 100%; padding: 12px 16px; padding-right: 45px; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 8px; font-size: 1rem; box-sizing: border-box;"
                                    oninput="toggleVerifyPasswordIcon('confirm_password')">
                                <button type="button" id="confirm_password-toggle-btn" class="password-toggle-btn" onclick="toggleVerifyPasswordVisibility('confirm_password')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 4px; display: none; align-items: center; justify-content: center; z-index: 20; color: #64748b;">
                                    <svg id="confirm_password-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="feature-card-btn" style="width: 100%;">
                            <?php echo t('verify_email_submit'); ?>
                        </button>
                    </form>
                    <script>
                    function toggleVerifyPasswordIcon(inputId) {
                        var input = document.getElementById(inputId);
                        var toggleBtn = document.getElementById(inputId + '-toggle-btn');
                        if (!input || !toggleBtn) return;
                        if (input.value.length > 0) {
                            toggleBtn.style.display = 'flex';
                        } else {
                            toggleBtn.style.display = 'none';
                        }
                    }
                    function toggleVerifyPasswordVisibility(inputId) {
                        var input = document.getElementById(inputId);
                        var icon = document.getElementById(inputId + '-eye-icon');
                        if (!input || !icon) return;
                        if (input.type === 'password') {
                            input.type = 'text';
                            icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
                        } else {
                            input.type = 'password';
                            icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
                        }
                    }
                    </script>
                <?php endif; ?>
                <div style="text-align: center; margin-top: 24px;">
                    <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;"><?php echo t('contact_return_home'); ?></a>
                </div>
            </div>
        </div>
    </section>
    <?php include BASE_PATH . '/includes/footer.php'; ?>
</body>
</html>
