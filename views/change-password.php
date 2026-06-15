<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('account_change_password'); ?> - <?php echo e(APP_NAME); ?></title>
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
                <h2 class="features-title"><?php echo t('account_change_password'); ?></h2>
                <p class="products-subtitle"><?php echo t('change_password_subtitle'); ?></p>
            </div>
            <div class="feature-card" style="max-width: 500px; margin: 0 auto; position: relative;">
                <?php if (!empty($error)): ?>
                    <div style="padding: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; color: #dc2626; margin-bottom: 20px; text-align: center;">
                        <?php echo e($error); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div style="padding: 12px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 8px; color: #16a34a; margin-bottom: 20px; text-align: center;">
                        <?php echo e($success); ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?php echo baseUrl('change-password'); ?>" style="margin-top: 10px;">
                    <div style="margin-bottom: 20px;">
                        <label for="current_password" style="display:block; margin-bottom:8px; color:#1e293b; font-weight:600;"><?php echo t('change_password_current'); ?></label>
                        <div style="position: relative;">
                            <input type="password" id="current_password" name="current_password" required
                                   style="width:100%; padding:12px 16px; border:1px solid rgba(37, 99, 235, 0.2); border-radius:8px; font-size:1rem; background:rgba(255,255,255,0.95); box-sizing:border-box; outline:none; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='rgba(37, 99, 235, 0.5)'"
                                   onblur="this.style.borderColor='rgba(37, 99, 235, 0.2)'"
                                   oninput="togglePasswordIcon('current_password')">
                            <button type="button" id="current_password-toggle-btn" onclick="togglePasswordVisibility('current_password')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 4px; display: none; align-items: center; justify-content: center; z-index: 20; color: #64748b; transition: all 0.3s ease;">
                                <svg id="current_password-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="new_password" style="display:block; margin-bottom:8px; color:#1e293b; font-weight:600;"><?php echo t('change_password_new'); ?></label>
                        <div style="position: relative;">
                            <input type="password" id="new_password" name="new_password" required
                                   style="width:100%; padding:12px 16px; border:1px solid rgba(37, 99, 235, 0.2); border-radius:8px; font-size:1rem; background:rgba(255,255,255,0.95); box-sizing:border-box; outline:none; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='rgba(37, 99, 235, 0.5)'"
                                   onblur="this.style.borderColor='rgba(37, 99, 235, 0.2)'"
                                   oninput="togglePasswordIcon('new_password')">
                            <button type="button" id="new_password-toggle-btn" onclick="togglePasswordVisibility('new_password')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 4px; display: none; align-items: center; justify-content: center; z-index: 20; color: #64748b; transition: all 0.3s ease;">
                                <svg id="new_password-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="confirm_password" style="display:block; margin-bottom:8px; color:#1e293b; font-weight:600;"><?php echo t('register_confirm_password'); ?></label>
                        <div style="position: relative;">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                   style="width:100%; padding:12px 16px; border:1px solid rgba(37, 99, 235, 0.2); border-radius:8px; font-size:1rem; background:rgba(255,255,255,0.95); box-sizing:border-box; outline:none; transition: all 0.3s ease;"
                                   onfocus="this.style.borderColor='rgba(37, 99, 235, 0.5)'"
                                   onblur="this.style.borderColor='rgba(37, 99, 235, 0.2)'"
                                   oninput="togglePasswordIcon('confirm_password')">
                            <button type="button" id="confirm_password-toggle-btn" onclick="togglePasswordVisibility('confirm_password')" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; padding: 4px; display: none; align-items: center; justify-content: center; z-index: 20; color: #64748b; transition: all 0.3s ease;">
                                <svg id="confirm_password-eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="feature-card-btn" style="width: 100%; margin-top: 10px;">
                        <?php echo t('account_change_password'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                <script>
                function togglePasswordIcon(inputId) {
                    const input = document.getElementById(inputId);
                    const toggleBtn = document.getElementById(inputId + '-toggle-btn');
                    if (!input || !toggleBtn) return;

                    if (input.value.length > 0) {
                        toggleBtn.style.display = 'flex';
                        input.style.paddingRight = '45px';
                    } else {
                        toggleBtn.style.display = 'none';
                        input.style.paddingRight = '16px';
                    }
                }

                function togglePasswordVisibility(inputId) {
                    const input = document.getElementById(inputId);
                    const icon = document.getElementById(inputId + '-eye-icon');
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

                <div style="margin-top: 24px; text-align: center;">
                    <a href="<?php echo baseUrl('forgot-password'); ?>" style="color: #2563eb; text-decoration: none; font-size: 0.9rem;">
                        <?php echo t('signin_forgot_password'); ?>
                    </a>
                </div>

                <div style="text-align: center; margin-top: 24px;">
                    <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                        <?php echo t('contact_return_home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include BASE_PATH . '/includes/footer.php'; ?>

