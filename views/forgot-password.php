<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('forgot_title'); ?> - <?php echo e(APP_NAME); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo faviconUrl(); ?>">
    <link rel="shortcut icon" href="<?php echo faviconUrl(); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <script src="<?php echo asset('js/validation.js'); ?>" defer></script>
</head>
<body>
    <!-- Site-wide Background -->
    <div class="site-background">
        <div class="site-bg-gradient site-bg-gradient-1"></div>
        <div class="site-bg-gradient site-bg-gradient-2"></div>
        <div class="site-bg-gradient site-bg-gradient-3"></div>
    </div>
    
    <?php include BASE_PATH . '/includes/navbar.php'; ?>
    
    <!-- Forgot Password Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('forgot_title'); ?></h2>
                <p class="products-subtitle"><?php echo t('forgot_subtitle'); ?></p>
            </div>
            
            <div class="feature-card" style="max-width: 500px; margin: 0 auto; position: relative;">
                <h3 class="feature-title" style="text-align: center; margin-bottom: 30px;"><?php echo t('forgot_reset'); ?></h3>
                
                <form id="forgotPasswordForm" style="margin-top: 20px; position: relative; z-index: 10;">
                    <div id="errorMessage" style="display: none; padding: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; color: #dc2626; margin-bottom: 20px; text-align: center;"></div>
                    <div id="successMessage" style="display: none; padding: 12px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 8px; color: #16a34a; margin-bottom: 20px; text-align: center;"></div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="email" style="display: block; margin-bottom: 8px; color: #1e293b; font-weight: 600;"><?php echo t('signin_email'); ?></label>
                        <input type="email" id="email" name="email" required 
                               class="form-input"
                               style="width: 100%; padding: 12px 16px; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 8px; font-size: 1rem; background: rgba(255, 255, 255, 0.95); box-sizing: border-box; position: relative; z-index: 10; pointer-events: auto; outline: none; transition: border-color 0.3s ease;">
                        <span class="form-error" style="display: none; color: #dc2626; font-size: 0.875rem; margin-top: 4px;"></span>
                    </div>
                    
                    <button type="submit" class="feature-card-btn" style="width: 100%; margin-top: 10px;">
                        <?php echo t('forgot_send_link'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </form>
                
                <script>
                document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const email = document.getElementById('email').value;
                    const errorDiv = document.getElementById('errorMessage');
                    const successDiv = document.getElementById('successMessage');
                    const emailInput = document.getElementById('email');
                    const emailError = emailInput.nextElementSibling;
                    
                    errorDiv.style.display = 'none';
                    successDiv.style.display = 'none';
                    emailInput.classList.remove('invalid');
                    emailError.style.display = 'none';
                    
                    // Custom validation
                    if (!email) {
                        emailInput.classList.add('invalid');
                        emailError.textContent = '<?php echo t('validation_email_required'); ?>';
                        emailError.style.display = 'block';
                        emailInput.focus();
                        return;
                    }
                    
                    if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                        emailInput.classList.add('invalid');
                        emailError.textContent = '<?php echo t('validation_email_invalid'); ?>';
                        emailError.style.display = 'block';
                        emailInput.focus();
                        return;
                    }
                    
                    try {
                        const response = await fetch('<?php echo baseUrl('api/auth/forgot-password'); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ email })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            successDiv.textContent = data.message || '<?php echo t('forgot_reset_sent'); ?>';
                            successDiv.style.display = 'block';
                            document.getElementById('forgotPasswordForm').reset();
                        } else {
                            errorDiv.textContent = data.message || 'Failed to send reset link';
                            errorDiv.style.display = 'block';
                        }
                    } catch (error) {
                        errorDiv.textContent = 'An error occurred. Please try again.';
                        errorDiv.style.display = 'block';
                    }
                });
                </script>
                
                <div style="margin-top: 30px; text-align: center; padding-top: 20px; border-top: 1px solid rgba(37, 99, 235, 0.1);">
                    <p style="color: #64748b; margin-bottom: 15px;"><?php echo t('forgot_remember'); ?></p>
                    <a href="<?php echo baseUrl('signin'); ?>" class="hero-btn hero-btn-secondary" style="display: inline-flex;">
                        <span><?php echo t('forgot_back_signin'); ?></span>
                    </a>
                </div>
                
                <div style="text-align: center; margin-top: 40px;">
                    <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                        <?php echo t('contact_return_home'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>

