<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Care - professional car paint services</title>
    <link rel="icon" type="image/jpeg" href="<?php echo faviconUrl(); ?>">
    <link rel="shortcut icon" href="<?php echo faviconUrl(); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <?php include BASE_PATH . '/includes/navbar.php'; ?>
    <div class="container">
        <header class="error-header">
            <p class="error-code">404</p>
            <h1 class="error-title">Page Not Found</h1>
            <p class="error-description">
                The page you’re looking for doesn’t exist or may have been moved.
            </p>
        </header>
        <div class="error-actions">
            <a href="<?php echo baseUrl('/'); ?>" class="hero-btn hero-btn-primary">
                <span>Back to Home</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    <script src="<?php echo asset('js/main.js'); ?>"></script>
</body>
</html>