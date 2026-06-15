<nav class="navbar">
    <div class="navbar-container">
        <!-- Logo -->
        <div class="navbar-brand">
            <a href="<?php echo baseUrl('/'); ?>" class="logo-link">
                <span class="logo-text">Color Care</span>
            </a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Right Side: Navigation Links and Sign In -->
        <div class="navbar-right">
            <!-- Navigation Links -->
            <?php
                $lang = getLanguage();
                $labels = [
                    'en' => [
                        'products' => 'Products',
                        'categories' => 'Categories',
                        'about' => 'About',
                        'contact' => 'Contact',
                        'signin' => 'Sign In',
                        'toggle' => 'العربية',
                    ],
                    'ar' => [
                        'products' => 'المنتجات',
                        'categories' => 'الفئات',
                        'about' => 'من نحن',
                        'contact' => 'تواصل معنا',
                        'signin' => 'تسجيل الدخول',
                        'toggle' => 'English',
                    ]
                ];
                $t = $labels[$lang] ?? $labels['en'];
                $toggleTarget = $lang === 'ar' ? 'en' : 'ar';

                // Compute current path (without base path) for post-login redirect
                $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
                $basePath = getBasePath();
                if (!empty($basePath) && $basePath !== '/' && strpos($requestPath, $basePath) === 0) {
                    $requestPath = substr($requestPath, strlen($basePath));
                }
                $currentPath = trim($requestPath, '/');
            ?>
            <ul class="navbar-menu" id="navbarMenu">
                <li><a href="<?php echo baseUrl('products'); ?>" class="nav-link"><?php echo $t['products']; ?></a></li>
                <li><a href="<?php echo baseUrl('categories'); ?>" class="nav-link"><?php echo $t['categories']; ?></a></li>
                <li><a href="<?php echo baseUrl('about'); ?>" class="nav-link"><?php echo $t['about']; ?></a></li>
                <li><a href="<?php echo baseUrl('contact'); ?>" class="nav-link"><?php echo $t['contact']; ?></a></li>
            </ul>

            <!-- Actions -->
            <div class="navbar-actions" style="display: flex; gap: 12px; align-items: center;">
                <a href="<?php echo baseUrl('lang/' . $toggleTarget); ?>" class="signin-btn lang-toggle" style="padding: 10px 16px; font-size: 0.9rem;">
                    <?php echo $t['toggle']; ?>
                </a>
                <?php if (isLoggedIn()): 
                    $currentUser = getCurrentUser();
                ?>
                    <div class="user-menu-wrapper" style="position: relative;">
                        <button class="user-menu-btn" id="userMenuBtn" style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #2563eb, #3b82f6); border: none; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 1rem; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25); transition: all 0.3s ease;" title="<?php echo e($currentUser['name']); ?>">
                            <?php echo strtoupper(substr($currentUser['name'], 0, 1)); ?>
                        </button>
                        <div class="user-menu-dropdown" id="userMenuDropdown" style="display: none; position: absolute; top: calc(100% + 10px); right: 0; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 12px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); min-width: 200px; padding: 8px; z-index: 1001; border: 1px solid rgba(37, 99, 235, 0.1);">
                            <div style="padding: 12px 16px; border-bottom: 1px solid rgba(37, 99, 235, 0.1);">
                                <div style="font-weight: 600; color: #1e293b; font-size: 0.95rem;"><?php echo e($currentUser['name']); ?></div>
                                <div style="font-size: 0.85rem; color: #64748b; margin-top: 4px;"><?php echo e($currentUser['email']); ?></div>
                            </div>
                            <?php if (function_exists('isAdmin') && isAdmin()): ?>
                                <a href="<?php echo baseUrl('admin/products'); ?>" style="display: block; padding: 12px 16px; color: #2563eb; text-decoration: none; transition: all 0.3s ease; border-radius: 8px; font-size: 0.9rem; position: relative;">
                                    <span style="display: flex; align-items: center; gap: 8px;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                                            <line x1="12" y1="22.08" x2="12" y2="12"/>
                                        </svg>
                                        <?php echo t('admin_products_nav'); ?>
                                    </span>
                                </a>
                                <?php
                                    $unseenCount = 0;
                                    if (class_exists('Feedback') || file_exists(SRC_PATH . '/Feedback.php')) {
                                        if (!class_exists('Feedback')) {
                                            require_once SRC_PATH . '/Feedback.php';
                                        }
                                        $unseenCount = Feedback::countUnseen();
                                    }
                                ?>
                                <a href="<?php echo baseUrl('admin/feedback'); ?>" style="display: block; padding: 12px 16px; color: #2563eb; text-decoration: none; transition: all 0.3s ease; border-radius: 8px; font-size: 0.9rem; position: relative;">
                                    <span style="display: flex; align-items: center; gap: 8px;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                                            <path d="M8 10h8"/>
                                            <path d="M8 14h5"/>
                                        </svg>
                                        <?php echo t('admin_feedback_inbox'); ?>
                                        <?php if ($unseenCount > 0): ?>
                                            <span class="feedback-notification-badge"><?php echo $unseenCount > 99 ? '99+' : $unseenCount; ?></span>
                                        <?php endif; ?>
                                    </span>
                                </a>
                                <div style="height: 1px; background: rgba(37, 99, 235, 0.1); margin: 6px 8px;"></div>
                            <?php endif; ?>
                            <a href="#" id="logoutBtn" style="display: block; padding: 12px 16px; color: #64748b; text-decoration: none; transition: all 0.3s ease; border-radius: 8px; font-size: 0.9rem;">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" y1="12" x2="9" y2="12"/>
                                    </svg>
                                    <?php echo t('account_logout'); ?>
                                </span>
                            </a>
                            <a href="<?php echo baseUrl('change-password'); ?>" style="display: block; padding: 12px 16px; color: #64748b; text-decoration: none; transition: all 0.3s ease; border-radius: 8px; font-size: 0.9rem;">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="10" width="14" height="10" rx="2"/>
                                        <path d="M7 10V7a4 4 0 0 1 8 0v3"/>
                                        <circle cx="10" cy="15" r="1"/>
                                        <path d="M10 16v2"/>
                                    </svg>
                                    <?php echo t('account_change_password'); ?>
                                </span>
                            </a>
                            <a href="#" id="deleteAccountBtn" style="display: block; padding: 12px 16px; color: #dc2626; text-decoration: none; transition: all 0.3s ease; border-radius: 8px; font-size: 0.9rem;">
                                <span style="display: flex; align-items: center; gap: 8px;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    <?php echo t('account_delete'); ?>
                                </span>
                            </a>
                        </div>
                    </div>
                    <script>
                    (function() {
                        const menuBtn = document.getElementById('userMenuBtn');
                        const menuDropdown = document.getElementById('userMenuDropdown');
                        const logoutBtn = document.getElementById('logoutBtn');
                        const deleteAccountBtn = document.getElementById('deleteAccountBtn');
                        
                        menuBtn.addEventListener('click', function(e) {
                            e.stopPropagation();
                            menuDropdown.style.display = menuDropdown.style.display === 'none' ? 'block' : 'none';
                        });
                        
                        document.addEventListener('click', function(e) {
                            if (!menuBtn.contains(e.target) && !menuDropdown.contains(e.target)) {
                                menuDropdown.style.display = 'none';
                            }
                        });
                        
                        logoutBtn.addEventListener('click', async function(e) {
                            e.preventDefault();
                            try {
                                const response = await fetch('<?php echo baseUrl('api/auth/logout'); ?>');
                                const data = await response.json();
                                if (data.success) {
                                    window.location.href = '<?php echo baseUrl(); ?>';
                                }
                            } catch (error) {
                                console.error('Logout error:', error);
                            }
                        });
                        
                        deleteAccountBtn.addEventListener('click', async function(e) {
                            e.preventDefault();
                            if (confirm('<?php echo t('account_delete_confirm'); ?>')) {
                                try {
                                    const response = await fetch('<?php echo baseUrl('api/auth/delete'); ?>', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' }
                                    });
                                    const data = await response.json();
                                    if (data.success) {
                                        window.location.href = '<?php echo baseUrl(); ?>';
                                    } else {
                                        alert(data.message || 'Failed to delete account');
                                    }
                                } catch (error) {
                                    console.error('Delete error:', error);
                                    alert('An error occurred');
                                }
                            }
                        });
                    })();
                    </script>
                <?php else: ?>
                <?php
                    $signinUrl = baseUrl('signin');
                    // Only set next when coming from a normal page (not signin/register/etc.)
                    if (!empty($currentPath) && !in_array($currentPath, ['signin', 'register', 'verify-email', 'forgot-password'], true)) {
                        $signinUrl .= '?next=' . urlencode($currentPath);
                    }
                ?>
                <a href="<?php echo $signinUrl; ?>" class="signin-btn">
                    <?php echo $t['signin']; ?>
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

