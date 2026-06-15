<?php
/**
 * Application Bootstrap
 * Runs after config is loaded. Initializes autoloading, session, and required classes.
 */

// Register a custom autoloader so we don't need manual require for each class.
// When a class like App or Auth is used, PHP calls this with the class name.
spl_autoload_register(function ($class) {
    // Convert namespace separators to path separators (e.g. App\Controller -> App/Controller).
    $file = SRC_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Start the session if not already started.
// Session stores user login state (user_id, user_email, etc.) across requests.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load Auth and AuthController before helpers.
// Helpers (e.g. isLoggedIn, isAdmin) call Auth methods, so Auth must be loaded first.
require_once SRC_PATH . '/Auth.php';
require_once SRC_PATH . '/AuthController.php';

// Load helper functions (baseUrl, asset, t, getAllProducts, getProductById, etc.).
// Used throughout views and controllers for URLs, translations, and data.
require_once SRC_PATH . '/helpers.php';

// Load translations config.
// The t() helper uses this to return the correct language string based on the user's cookie.
require_once CONFIG_PATH . '/translations.php';
