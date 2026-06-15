<!DOCTYPE html>
<html lang="<?php echo getLanguage(); ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('home_customer_reviews'); ?> - <?php echo e(APP_NAME); ?></title>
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
    
    <!-- Reviews Section -->
    <section class="features-section" style="padding: 120px 0 60px;">
        <div class="features-container">
            <div class="features-header">
                <h2 class="features-title"><?php echo t('home_customer_reviews'); ?></h2>
                <p class="products-subtitle"><?php echo t('home_based_on_reviews'); ?></p>
            </div>
            
            <?php
            $initialReviews = [
                ['title' => t('review_john_title'), 'text' => t('review_john_text')],
                ['title' => t('review_sarah_title'), 'text' => t('review_sarah_text')],
                ['title' => t('review_ahmed_title'), 'text' => t('review_ahmed_text')],
                ['title' => t('review_lina_title'), 'text' => t('review_lina_text')],
                ['title' => t('review_michael_title'), 'text' => t('review_michael_text')],
                ['title' => t('review_noor_title'), 'text' => t('review_noor_text')],
            ];
            $getExtraReviews = require BASE_PATH . '/config/reviews_extra.php';
            $extraReviews = $getExtraReviews(getLanguage());
            ?>
            <div class="features-grid" id="reviewsGrid">
                <?php foreach ($initialReviews as $r): ?>
                <div class="feature-card">
                    <h3 class="feature-title"><?php echo e($r['title']); ?></h3>
                    <p class="feature-description"><?php echo e($r['text']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <button type="button" id="reviewsShowMoreBtn" class="signin-btn" style="display: inline-block; margin-bottom: 20px;">
                    <?php echo t('reviews_show_more'); ?>
                </button>
            </div>
            <div style="text-align: center;">
                <a href="<?php echo baseUrl('/'); ?>" class="signin-btn" style="display: inline-block;">
                    <?php echo t('contact_return_home'); ?>
                </a>
            </div>
        </div>
    </section>
    
    <?php include BASE_PATH . '/includes/footer.php'; ?>

    <script>
    (function() {
        var extraReviews = <?php echo json_encode($extraReviews); ?>;
        var grid = document.getElementById('reviewsGrid');
        var btn = document.getElementById('reviewsShowMoreBtn');
        var index = 0;
        var maxMore = 250;
        window.reviewsExtraIndex = 0;

        function escapeHtml(s) {
            var div = document.createElement('div');
            div.textContent = s;
            return div.innerHTML;
        }
        function appendReviewCard(r) {
            var card = document.createElement('div');
            card.className = 'feature-card';
            card.innerHTML = '<h3 class="feature-title">' + escapeHtml(r.title) + '</h3><p class="feature-description">' + escapeHtml(r.text) + '</p>';
            grid.appendChild(card);
        }
        try {
            var stored = sessionStorage.getItem('reviews_extra_index');
            if (stored !== null) {
                sessionStorage.removeItem('reviews_extra_index');
                var n = parseInt(stored, 10);
                if (!isNaN(n) && n > 0) {
                    for (var i = 0; i < n && i < extraReviews.length; i++) {
                        appendReviewCard(extraReviews[i]);
                    }
                    index = n;
                    window.reviewsExtraIndex = index;
                    if (index >= maxMore || index >= extraReviews.length) {
                        btn.style.display = 'none';
                    }
                }
            }
        } catch (e) {}
        btn.addEventListener('click', function() {
            for (var i = 0; i < 6 && index < extraReviews.length && index < maxMore; i++) {
                appendReviewCard(extraReviews[index]);
                index++;
                window.reviewsExtraIndex = index;
            }
            if (index >= maxMore || index >= extraReviews.length) {
                btn.style.display = 'none';
            }
        });
    })();
    </script>


