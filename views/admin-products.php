<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('admin_products_title'); ?> - <?php echo e(APP_NAME); ?></title>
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
        <div class="features-container" style="max-width: 900px; margin: 0 auto;">
            <div class="features-header" style="text-align: center;">
                <h2 class="features-title"><?php echo t('admin_products_title'); ?></h2>
                <p style="color: #64748b; margin-top: 10px; font-size: 1.05rem;">
                    <?php echo t('admin_products_subtitle'); ?>
                </p>
            </div>

            <div style="margin-top: 40px;">
                <div class="feature-card" style="padding: 24px; border-radius: 0;">
                    <p style="color: #64748b; margin-bottom: 20px; font-size: 0.95rem;">
                        <?php echo t('admin_products_help'); ?>
                    </p>
                    <?php foreach (['automotive', 'primers', 'polyester-putty', 'polyfiber-putty', 'clear-coats', 'wood-coatings'] as $catKey):
                        $categoryProducts = $productsByCategory[$catKey] ?? [];
                        if (empty($categoryProducts)) continue;
                        $categoryTitle = $categoryMeta[$catKey] ?? $catKey;
                    ?>
                    <div id="<?php echo e($catKey); ?>" style="margin-bottom: 28px; scroll-margin-top: 24px;">
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid rgba(37, 99, 235, 0.2);">
                            <?php echo e($categoryTitle); ?>
                        </h3>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($categoryProducts as $product): ?>
                                <div class="admin-product-row" data-product-id="<?php echo e($product['id']); ?>" data-hidden="<?php echo !empty($product['hidden']) ? '1' : '0'; ?>" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px 16px; background: rgba(255,255,255,0.5); border-radius: 12px; border: 1px solid rgba(37, 99, 235, 0.1); flex-wrap: wrap;">
                                    <div>
                                        <span style="font-weight: 600; color: #1e293b;"><?php echo t($product['name_key']); ?></span>
                                        <span class="admin-product-badge" style="font-size: 0.8rem; color: #dc2626; margin-left: 8px; font-weight: 600; display: <?php echo !empty($product['hidden']) ? 'inline' : 'none'; ?>;"><?php echo t('admin_products_hidden_badge'); ?></span>
                                    </div>
                                    <form class="admin-visibility-form" method="post" action="<?php echo baseUrl('admin/products/visibility'); ?>" style="margin: 0;">
                                        <input type="hidden" name="product_id" value="<?php echo e($product['id']); ?>">
                                        <button type="submit" class="signin-btn admin-visibility-btn" style="padding: 8px 16px; font-size: 0.9rem; <?php echo !empty($product['hidden']) ? 'background: #16a34a;' : 'background: #64748b;'; ?>">
                                            <?php echo !empty($product['hidden']) ? t('admin_products_show') : t('admin_products_hide'); ?>
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div style="margin-top: 24px; text-align: center;">
                        <a href="<?php echo baseUrl(); ?>" class="signin-btn" style="display: inline-block;">
                            <?php echo t('contact_return_home'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include BASE_PATH . '/includes/footer.php'; ?>
    <script>
    (function() {
        var visibilityUrl = <?php echo json_encode(baseUrl('admin/products/visibility')); ?>;
        var labelShow = <?php echo json_encode(t('admin_products_show')); ?>;
        var labelHide = <?php echo json_encode(t('admin_products_hide')); ?>;
        document.querySelectorAll('.admin-visibility-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                var row = form.closest('.admin-product-row');
                var btn = form.querySelector('.admin-visibility-btn');
                var badge = row ? row.querySelector('.admin-product-badge') : null;
                var productId = (form.querySelector('input[name="product_id"]') || {}).value;
                if (!productId) return;
                btn.disabled = true;
                var formData = new FormData(form);
                fetch(visibilityUrl, {
                    method: 'POST',
                    body: formData
                }).then(function(r) { return r.json(); }).then(function(data) {
                    if (data.success === true) {
                        var hidden = !!data.hidden;
                        if (row) row.setAttribute('data-hidden', hidden ? '1' : '0');
                        if (badge) badge.style.display = hidden ? 'inline' : 'none';
                        btn.textContent = hidden ? labelShow : labelHide;
                        btn.style.background = hidden ? '#16a34a' : '#64748b';
                    }
                }).catch(function() {
                    window.location.reload();
                }).finally(function() {
                    btn.disabled = false;
                });
            });
        });
    })();
    </script>
</body>
</html>
