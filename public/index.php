<?php
/**
 * Main entry point for the application.
 * Every HTTP request is rewritten here by .htaccess, so this file handles all routes.
 */

// Define BASE_PATH: the project root directory (one level up from public/)
// Used by helpers and classes to locate config, views, data, and assets.
define('BASE_PATH', dirname(__DIR__));

// Define PUBLIC_PATH: the web-accessible directory (public/)
// Used when building URLs for assets or favicon that live in the public folder.
define('PUBLIC_PATH', __DIR__);

// Define SRC_PATH: directory containing PHP classes (App, Auth, controllers, etc.)
// Bootstrap and autoloading use this to load application logic.
define('SRC_PATH', BASE_PATH . '/src');

// Define CONFIG_PATH: directory containing config.php and translations.php.
// Configuration and environment settings are loaded from here.
define('CONFIG_PATH', BASE_PATH . '/config');

// Define VIEWS_PATH: directory containing .php view templates (home, products, signin, etc.).
// The App class includes view files from here when rendering a page.
define('VIEWS_PATH', BASE_PATH . '/views');

// Define ASSETS_PATH: directory containing css, js, images.
// The asset() helper uses this to resolve paths and add cache-busting.
define('ASSETS_PATH', BASE_PATH . '/assets');

// Load Composer autoloader if it exists.
// Composer-managed dependencies would be autoloaded here; project works without it.
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/vendor/autoload.php';
}

// Load application configuration (ENVIRONMENT, APP_NAME, ADMIN_EMAIL, etc.).
// This file defines constants used throughout the app and sets error reporting.
require_once CONFIG_PATH . '/config.php';

// Load bootstrap: initializes session, loads helper functions and required classes.
// Prepares the application for routing and request handling.
require_once SRC_PATH . '/bootstrap.php';

// Create the App instance.
// App parses the request URI, matches routes, and dispatches to the correct controller or view.
$app = new App();

// Run the application: process the request, execute the matched route, and send output.
// This call triggers routing logic in App::run() and ultimately renders a page or redirects.
$app->run();
?>
