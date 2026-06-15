<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('register_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Register Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('register_title'); ?></h2>
                <p class="products-subtitle"><?php echo t('register_subtitle'); ?></p>
            </div>
            
            <div class="feature-card" style="max-width: 500px; margin: 0 auto; position: relative;">
                <h3 class="feature-title" style="text-align: center; margin-bottom: 30px;"><?php echo t('register_step1_heading'); ?></h3>
                <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 20px; text-align: center;"><?php echo t('register_subtitle'); ?></p>
                
                <form id="registerForm" style="margin-top: 20px; position: relative; z-index: 10;">
                    <div id="errorMessage" style="display: none; padding: 12px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 8px; color: #dc2626; margin-bottom: 20px; text-align: center;"></div>
                    <div id="successMessage" style="display: none; padding: 12px; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 8px; color: #16a34a; margin-bottom: 20px; text-align: center;"></div>
                    <div id="verifyLinkBox" style="display: none; margin-bottom: 20px; padding: 12px; background: rgba(37, 99, 235, 0.08); border-radius: 8px; font-size: 0.9rem;"></div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="name" style="display: block; margin-bottom: 8px; color: #1e293b; font-weight: 600;"><?php echo t('register_name'); ?></label>
                        <input type="text" id="name" name="name" required 
                            style="width: 100%; padding: 12px 16px; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 8px; font-size: 1rem; background: rgba(255, 255, 255, 0.95); box-sizing: border-box; position: relative; z-index: 10; pointer-events: auto; outline: none;">
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="email" style="display: block; margin-bottom: 8px; color: #1e293b; font-weight: 600;"><?php echo t('signin_email'); ?></label>
                        <input type="email" id="email" name="email" required 
                            style="width: 100%; padding: 12px 16px; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 8px; font-size: 1rem; background: rgba(255, 255, 255, 0.95); box-sizing: border-box; position: relative; z-index: 10; pointer-events: auto; outline: none;">
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="phone" style="display: block; margin-bottom: 8px; color: #1e293b; font-weight: 600;"><?php echo t('register_phone'); ?> <span style="color:#64748b; font-weight: 400;">(+20 Egypt)</span></label>
                        <div style="display: flex; align-items: stretch; border: 1px solid rgba(37, 99, 235, 0.2); border-radius: 8px; background: rgba(255, 255, 255, 0.95); overflow: hidden;">
                            <span style="display: flex; align-items: center; padding: 12px 12px 12px 16px; font-size: 1rem; color: #1e293b; font-weight: 500; background: rgba(37, 99, 235, 0.04); border-right: 1px solid rgba(37, 99, 235, 0.2); user-select: none;">+20</span>
                            <input type="tel" id="phone" name="phone" required 
                                pattern="[0-9]*"
                                inputmode="numeric"
                                style="flex: 1; min-width: 0; border: none; padding: 12px 16px; font-size: 1rem; background: transparent; box-sizing: border-box; outline: none;"
                                placeholder="<?php echo t('register_phone_placeholder'); ?>">
                        </div>
                    </div>
                    
                    <button type="submit" class="feature-card-btn" style="width: 100%; margin-top: 10px;">
                        <?php echo t('register_step1_submit'); ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </form>
                
                <script>
                // Restrict phone input to numbers only (prefix +20 is fixed in the UI)
                document.getElementById('phone').addEventListener('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
                
                document.getElementById('phone').addEventListener('paste', function(e) {
                    e.preventDefault();
                    const paste = (e.clipboardData || window.clipboardData).getData('text');
                    const digits = paste.replace(/[^0-9]/g, '');
                    const start = this.selectionStart;
                    const end = this.selectionEnd;
                    const val = this.value;
                    this.value = val.substring(0, start) + digits + val.substring(end);
                });
                
                document.getElementById('registerForm').addEventListener('submit', async function(e) {
                    e.preventDefault();
                    var phoneEl = document.getElementById('phone');
                    var raw = phoneEl.value.trim();
                    if (raw.length !== 10) {
                        const errorDiv = document.getElementById('errorMessage');
                        errorDiv.textContent = '<?php echo e(t('register_phone_invalid')); ?>';
                        errorDiv.style.display = 'block';
                        phoneEl.focus();
                        return;
                    }
                    var phone = '+20' + raw;
                    const name = document.getElementById('name').value.trim();
                    const email = document.getElementById('email').value.trim();
                    const errorDiv = document.getElementById('errorMessage');
                    const successDiv = document.getElementById('successMessage');
                    const linkBox = document.getElementById('verifyLinkBox');
                    errorDiv.style.display = 'none';
                    successDiv.style.display = 'none';
                    linkBox.style.display = 'none';
                    try {
                        const response = await fetch('<?php echo baseUrl('api/auth/request-verification'); ?>', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ name, email, phone })
                        });
                        const data = await response.json();
                        if (data.success) {
                            successDiv.textContent = '<?php echo e(t('register_step1_success')); ?>';
                            successDiv.style.display = 'block';
                            if (data.verify_url) {
                                linkBox.innerHTML = '<a href="' + data.verify_url + '" class="feature-card-btn" style="display: inline-flex; align-items: center; gap: 8px; margin-top: 8px; text-decoration: none;"><?php echo e(t('verify_email_title')); ?> &rarr;</a>';
                                linkBox.style.display = 'block';
                            }
                        } else {
                            errorDiv.textContent = data.message || 'Request failed';
                            errorDiv.style.display = 'block';
                        }
                    } catch (err) {
                        errorDiv.textContent = 'An error occurred. Please try again.';
                        errorDiv.style.display = 'block';
                    }
                });
                </script>
                
                <div style="margin-top: 30px; text-align: center; padding-top: 20px; border-top: 1px solid rgba(37, 99, 235, 0.1);">
                    <p style="color: #64748b; margin-bottom: 15px;"><?php echo t('register_have_account'); ?></p>
                    <a href="<?php echo baseUrl('signin'); ?>" class="hero-btn hero-btn-secondary" style="display: inline-flex;">
                        <span><?php echo t('signin_title'); ?></span>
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

