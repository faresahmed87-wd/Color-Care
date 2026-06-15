<?php
/**
 * Application Configuration
 * Defines environment, error handling, app settings, and admin access.
 */

// Environment: 'production' hides PHP errors from users; 'development' shows them.
// Set to 'production' when deployed to live hosting.
define('ENVIRONMENT', 'production'); // development, production

// Configure PHP error display based on environment.
// In production, suppress display so users don't see stack traces; log errors instead.
if (ENVIRONMENT === 'production') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Database credentials (reserved for future use; app currently uses file-based JSON storage).
define('DB_HOST', 'sql310.infinityfree.com');
define('DB_NAME', 'if0_36669720_color_care');
define('DB_USER', 'if0_41295037');
define('DB_PASS', 'YOUR_VPANEL_PASSWORD');
define('DB_CHARSET', 'utf8mb4');

// Application branding and version.
define('APP_NAME', 'Color Care');
define('APP_VERSION', '1.0.0');
define('TIMEZONE', 'UTC');

// Admin email: only this user can access /admin/feedback and /admin/products.
// isAdmin() in helpers.php checks $_SESSION['user_email'] against this.
define('ADMIN_EMAIL', 'colorcare0@gmail.com');

// Set PHP's default timezone for date() and datetime functions.
date_default_timezone_set(TIMEZONE);
