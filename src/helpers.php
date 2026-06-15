<?php
/**
 * Helper Functions
 * Central functions for output, URLs, translations, products, and auth checks.
 */

/**
 * Escape HTML to prevent XSS when outputting user or dynamic content.
 * Converts <, >, ", ', & to entities so they render safely in HTML.
 */
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get the project base path (subdirectory) when the app runs in a folder.
 * E.g. /color_care when URL is https://site.com/color_care/products.
 * Cached in a static variable so it's computed once per request.
 */
function getBasePath()
{
    static $basePath = null;
    
    if ($basePath === null) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $scriptDir = dirname($scriptName);
        
        // Strip /public from the script directory so we get the project root.
        if (strpos($scriptDir, '/public') !== false) {
            $scriptDir = str_replace('/public', '', $scriptDir);
        }
        
        $basePath = rtrim($scriptDir, '/');
    }
    
    return $basePath;
}

/**
 * Return the current UI language from the lang cookie.
 * Used by t() to pick the right translation. Defaults to 'en' if missing or invalid.
 */
function getLanguage()
{
    $lang = $_COOKIE['lang'] ?? 'en';
    return in_array($lang, ['en', 'ar'], true) ? $lang : 'en';
}

/**
 * Set the language cookie and update $_COOKIE for the current request.
 * Cookie lasts 30 days. Path is set so it works in subdirectories.
 */
function setLanguage($lang)
{
    $lang = in_array($lang, ['en', 'ar'], true) ? $lang : 'en';
    // 30 days
    $basePath = getBasePath();
    $cookiePath = $basePath ? $basePath : '/';
    setcookie('lang', $lang, time() + (30 * 24 * 60 * 60), $cookiePath);
    $_COOKIE['lang'] = $lang; // Apply immediately so t() works in the same request.
}

/**
 * Return the URL path for a static asset (css, js, images).
 * Adds ?v=timestamp for cache-busting so updates are picked up by browsers.
 */
function asset($path)
{
    $basePath = getBasePath();
    $assetPath = BASE_PATH . '/assets/' . ltrim($path, '/');
    $url = $basePath . '/assets/' . ltrim($path, '/');
    
    // Add cache-busting query parameter based on file modification time
    if (file_exists($assetPath)) {
        $version = filemtime($assetPath);
        $url .= '?v=' . $version;
    }
    
    return $url;
}

/**
 * Return the full URL for the favicon (browser tab icon).
 * Uses the Color Care logo image (interlocking C's) from assets.
 */
function faviconUrl()
{
    $logoFile = 'WhatsApp Image 2026-03-15 at 5.10.29 AM.jpeg';
    $faviconPath = BASE_PATH . '/assets/images/' . $logoFile;
    $pathSegment = 'assets/images/' . rawurlencode($logoFile);
    $url = baseUrl($pathSegment);
    if (file_exists($faviconPath)) {
        $url .= (strpos($url, '?') !== false ? '&' : '?') . 'v=' . filemtime($faviconPath);
    }
    return $url;
}

/**
 * Build the full base URL (protocol + host + optional subdir + path).
 * Used for links, redirects, and API endpoints.
 */
function baseUrl($path = '')
{
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = getBasePath();
    
    // Build the base URL
    $url = $protocol . '://' . $host;
    
    // Add base path if it exists and is not empty
    if (!empty($basePath) && $basePath !== '/') {
        $url .= '/' . ltrim($basePath, '/');
    }
    
    // Add the path parameter
    if (!empty($path)) {
        $path = ltrim($path, '/');
        if ($path) {
            $url .= '/' . $path;
        }
    }
    
    return $url;
}

/**
 * Send a redirect header and stop execution.
 * Use 303 after POST so the back button works on first click (browser treats it as a new GET).
 */
function redirect($url, $statusCode = 302)
{
    header('Location: ' . $url, true, $statusCode);
    exit;
}

/**
 * Debug helper: output var_dump of $data and stop execution.
 * Useful during development; remove or avoid in production.
 */
function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

/**
 * Return the translated string for $key in the current language.
 * Falls back to English, then $default, then the key itself if nothing is found.
 */
function t($key, $default = '')
{
    static $translations = null;
    
    if ($translations === null) {
        $translations = require CONFIG_PATH . '/translations.php';
    }
    
    $lang = getLanguage();
    
    if (isset($translations[$lang][$key])) {
        return $translations[$lang][$key];
    }
    
    // Fallback to English if translation not found
    if (isset($translations['en'][$key])) {
        return $translations['en'][$key];
    }
    
    return $default ?: $key;
}

/**
 * Return all products grouped by category, including hidden ones.
 * Used internally and by admin pages. Storefront uses getAllProducts() which filters hidden.
 */
function getAllProductsRaw()
{
    return [
        'automotive' => [
            ['id' => 'premium-blue', 'name_key' => 'product_premium_blue', 'desc_key' => 'product_premium_blue_desc', 'price' => 'EGP 49.99', 'category' => 'automotive'],
            ['id' => 'metallic-red', 'name_key' => 'product_metallic_red', 'desc_key' => 'product_metallic_red_desc', 'price' => 'EGP 59.99', 'category' => 'automotive'],
            ['id' => 'racing-yellow', 'name_key' => 'product_racing_yellow', 'desc_key' => 'product_racing_yellow_desc', 'price' => 'EGP 52.99', 'category' => 'automotive'],
            ['id' => 'matte-black', 'name_key' => 'product_matte_black', 'desc_key' => 'product_matte_black_desc', 'price' => 'EGP 64.99', 'category' => 'automotive'],
            ['id' => 'pearl-white', 'name_key' => 'product_pearl_white', 'desc_key' => 'product_pearl_white_desc', 'price' => 'EGP 54.99', 'category' => 'automotive'],
            ['id' => 'chrome-silver', 'name_key' => 'product_chrome_silver', 'desc_key' => 'product_chrome_silver_desc', 'price' => 'EGP 69.99', 'category' => 'automotive'],
            ['id' => 'ocean-blue', 'name_key' => 'product_ocean_blue', 'desc_key' => 'product_ocean_blue_desc', 'price' => 'EGP 57.99', 'category' => 'automotive'],
            ['id' => 'forest-green', 'name_key' => 'product_forest_green', 'desc_key' => 'product_forest_green_desc', 'price' => 'EGP 61.99', 'category' => 'automotive'],
            ['id' => 'sunset-orange', 'name_key' => 'product_sunset_orange', 'desc_key' => 'product_sunset_orange_desc', 'price' => 'EGP 55.99', 'category' => 'automotive'],
            ['id' => 'midnight-purple', 'name_key' => 'product_midnight_purple', 'desc_key' => 'product_midnight_purple_desc', 'price' => 'EGP 66.99', 'category' => 'automotive'],
            ['id' => 'carbon-black', 'name_key' => 'product_carbon_black', 'desc_key' => 'product_carbon_black_desc', 'price' => 'EGP 67.99', 'category' => 'automotive'],
            ['id' => 'rose-gold', 'name_key' => 'product_rose_gold', 'desc_key' => 'product_rose_gold_desc', 'price' => 'EGP 72.99', 'category' => 'automotive'],
            ['id' => 'ice-white', 'name_key' => 'product_ice_white', 'desc_key' => 'product_ice_white_desc', 'price' => 'EGP 56.99', 'category' => 'automotive'],
            ['id' => 'electric-blue', 'name_key' => 'product_electric_blue', 'desc_key' => 'product_electric_blue_desc', 'price' => 'EGP 58.99', 'category' => 'automotive'],
            ['id' => 'burgundy', 'name_key' => 'product_burgundy', 'desc_key' => 'product_burgundy_desc', 'price' => 'EGP 62.99', 'category' => 'automotive'],
        ],
        'primers' => [
            ['id' => 'universal-primer', 'name_key' => 'product_universal_primer', 'desc_key' => 'product_universal_primer_desc', 'price' => 'EGP 34.99', 'category' => 'primers'],
            ['id' => 'epoxy-basecoat', 'name_key' => 'product_epoxy_basecoat', 'desc_key' => 'product_epoxy_basecoat_desc', 'price' => 'EGP 44.99', 'category' => 'primers'],
            ['id' => 'self-etching', 'name_key' => 'product_self_etching', 'desc_key' => 'product_self_etching_desc', 'price' => 'EGP 39.99', 'category' => 'primers'],
            ['id' => 'high-build', 'name_key' => 'product_high_build', 'desc_key' => 'product_high_build_desc', 'price' => 'EGP 42.99', 'category' => 'primers'],
            ['id' => 'plastic-adhesion', 'name_key' => 'product_plastic_adhesion', 'desc_key' => 'product_plastic_adhesion_desc', 'price' => 'EGP 37.99', 'category' => 'primers'],
            ['id' => 'rust-inhibitor', 'name_key' => 'product_rust_inhibitor', 'desc_key' => 'product_rust_inhibitor_desc', 'price' => 'EGP 41.99', 'category' => 'primers'],
            ['id' => 'sealer-primer', 'name_key' => 'product_sealer_primer', 'desc_key' => 'product_sealer_primer_desc', 'price' => 'EGP 36.99', 'category' => 'primers'],
            ['id' => 'filler-primer', 'name_key' => 'product_filler_primer', 'desc_key' => 'product_filler_primer_desc', 'price' => 'EGP 38.99', 'category' => 'primers'],
            ['id' => 'flex-primer', 'name_key' => 'product_flex_primer', 'desc_key' => 'product_flex_primer_desc', 'price' => 'EGP 43.99', 'category' => 'primers'],
            ['id' => 'temp-primer', 'name_key' => 'product_temp_primer', 'desc_key' => 'product_temp_primer_desc', 'price' => 'EGP 40.99', 'category' => 'primers'],
            ['id' => 'weld-primer', 'name_key' => 'product_weld_primer', 'desc_key' => 'product_weld_primer_desc', 'price' => 'EGP 45.99', 'category' => 'primers'],
        ],
        'polyester-putty' => [
            ['id' => 'polyester-putty', 'name_key' => 'product_polyester_putty', 'desc_key' => 'product_polyester_putty_desc', 'price' => 'EGP 89.99', 'category' => 'polyester-putty'],
            ['id' => 'polyester-putty-hardener', 'name_key' => 'product_polyester_putty_hardener', 'desc_key' => 'product_polyester_putty_hardener_desc', 'price' => 'EGP 24.99', 'category' => 'polyester-putty'],
            ['id' => 'polyester-putty-thinner', 'name_key' => 'product_polyester_putty_thinner', 'desc_key' => 'product_polyester_putty_thinner_desc', 'price' => 'EGP 32.99', 'category' => 'polyester-putty'],
            ['id' => 'polyester-putty-primer', 'name_key' => 'product_polyester_putty_primer', 'desc_key' => 'product_polyester_putty_primer_desc', 'price' => 'EGP 44.99', 'category' => 'polyester-putty'],
        ],
        'polyfiber-putty' => [
            ['id' => 'polyfiber-putty', 'name_key' => 'product_polyfiber_putty', 'desc_key' => 'product_polyfiber_putty_desc', 'price' => 'EGP 94.99', 'category' => 'polyfiber-putty'],
            ['id' => 'polyfiber-putty-hardener', 'name_key' => 'product_polyfiber_putty_hardener', 'desc_key' => 'product_polyfiber_putty_hardener_desc', 'price' => 'EGP 26.99', 'category' => 'polyfiber-putty'],
            ['id' => 'polyfiber-fiberglass-cream', 'name_key' => 'product_polyfiber_fiberglass_cream', 'desc_key' => 'product_polyfiber_fiberglass_cream_desc', 'price' => 'EGP 38.99', 'category' => 'polyfiber-putty'],
            ['id' => 'polyfiber-spreader', 'name_key' => 'product_polyfiber_spreader', 'desc_key' => 'product_polyfiber_spreader_desc', 'price' => 'EGP 18.99', 'category' => 'polyfiber-putty'],
        ],
        'clear-coats' => [
            ['id' => 'pearl-white-clear', 'name_key' => 'product_pearl_white_clear', 'desc_key' => 'product_pearl_white_clear_desc', 'price' => 'EGP 54.99', 'category' => 'clear-coats'],
            ['id' => 'chrome-silver-clear', 'name_key' => 'product_chrome_silver_clear', 'desc_key' => 'product_chrome_silver_clear_desc', 'price' => 'EGP 69.99', 'category' => 'clear-coats'],
            ['id' => 'uv-protection', 'name_key' => 'product_uv_protection', 'desc_key' => 'product_uv_protection_desc', 'price' => 'EGP 58.99', 'category' => 'clear-coats'],
            ['id' => 'matte-clear', 'name_key' => 'product_matte_clear', 'desc_key' => 'product_matte_clear_desc', 'price' => 'EGP 56.99', 'category' => 'clear-coats'],
            ['id' => 'high-gloss', 'name_key' => 'product_high_gloss', 'desc_key' => 'product_high_gloss_desc', 'price' => 'EGP 62.99', 'category' => 'clear-coats'],
            ['id' => 'ceramic-clear', 'name_key' => 'product_ceramic_clear', 'desc_key' => 'product_ceramic_clear_desc', 'price' => 'EGP 74.99', 'category' => 'clear-coats'],
            ['id' => 'self-healing', 'name_key' => 'product_self_healing', 'desc_key' => 'product_self_healing_desc', 'price' => 'EGP 79.99', 'category' => 'clear-coats'],
            ['id' => 'water-repellent', 'name_key' => 'product_water_repellent', 'desc_key' => 'product_water_repellent_desc', 'price' => 'EGP 64.99', 'category' => 'clear-coats'],
            ['id' => 'satin-clear', 'name_key' => 'product_satin_clear', 'desc_key' => 'product_satin_clear_desc', 'price' => 'EGP 59.99', 'category' => 'clear-coats'],
            ['id' => 'graphite-clear', 'name_key' => 'product_graphite_clear', 'desc_key' => 'product_graphite_clear_desc', 'price' => 'EGP 68.99', 'category' => 'clear-coats'],
            ['id' => 'nano-clear', 'name_key' => 'product_nano_clear', 'desc_key' => 'product_nano_clear_desc', 'price' => 'EGP 76.99', 'category' => 'clear-coats'],
        ],
        'wood-coatings' => [
            ['id' => 'wood-stain-oak', 'name_key' => 'product_wood_stain_oak', 'desc_key' => 'product_wood_stain_oak_desc', 'price' => 'EGP 45.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-stain-walnut', 'name_key' => 'product_wood_stain_walnut', 'desc_key' => 'product_wood_stain_walnut_desc', 'price' => 'EGP 47.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-stain-mahogany', 'name_key' => 'product_wood_stain_mahogany', 'desc_key' => 'product_wood_stain_mahogany_desc', 'price' => 'EGP 49.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-stain-ebony', 'name_key' => 'product_wood_stain_ebony', 'desc_key' => 'product_wood_stain_ebony_desc', 'price' => 'EGP 48.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-lacquer-gloss', 'name_key' => 'product_wood_lacquer_gloss', 'desc_key' => 'product_wood_lacquer_gloss_desc', 'price' => 'EGP 54.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-lacquer-matte', 'name_key' => 'product_wood_lacquer_matte', 'desc_key' => 'product_wood_lacquer_matte_desc', 'price' => 'EGP 52.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-varnish-natural', 'name_key' => 'product_wood_varnish_natural', 'desc_key' => 'product_wood_varnish_natural_desc', 'price' => 'EGP 42.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-sealer', 'name_key' => 'product_wood_sealer', 'desc_key' => 'product_wood_sealer_desc', 'price' => 'EGP 38.99', 'category' => 'wood-coatings'],
            // Extra wood coatings products (hidden by default via HiddenProducts)
            ['id' => 'wood-stain-cherry', 'name_key' => 'product_wood_stain_cherry', 'desc_key' => 'product_wood_stain_cherry_desc', 'price' => 'EGP 46.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-stain-maple', 'name_key' => 'product_wood_stain_maple', 'desc_key' => 'product_wood_stain_maple_desc', 'price' => 'EGP 44.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-lacquer-ultra-gloss', 'name_key' => 'product_wood_lacquer_ultra_gloss', 'desc_key' => 'product_wood_lacquer_ultra_gloss_desc', 'price' => 'EGP 59.99', 'category' => 'wood-coatings'],
            ['id' => 'wood-varnish-dark-walnut', 'name_key' => 'product_wood_varnish_dark_walnut', 'desc_key' => 'product_wood_varnish_dark_walnut_desc', 'price' => 'EGP 49.99', 'category' => 'wood-coatings'],
        ],
    ];
}

/**
 * Get all products. Hidden products are excluded unless $includeHidden is true.
 * Use $includeHidden = true only on admin (e.g. Manage products page).
 * Storefront (home, products page, category pages) use default false so sliders show only visible products.
 */
function getAllProducts($includeHidden = false)
{
    $raw = getAllProductsRaw();
    if ($includeHidden) {
        return $raw;
    }
    $hiddenIds = class_exists('HiddenProducts') ? HiddenProducts::getIds() : [];
    if (empty($hiddenIds)) {
        return $raw;
    }
    $out = [];
    foreach ($raw as $category => $products) {
        $out[$category] = array_values(array_filter($products, function ($p) use ($hiddenIds) {
            return !in_array($p['id'], $hiddenIds, true);
        }));
    }
    return $out;
}

/**
 * Return the hex color code for a product's swatch/display.
 * Used by product cards and detail page. Falls back to blue if ID is unknown.
 */
function getProductColor($productId)
{
    $colorMap = [
        // Automotive colors
        'premium-blue' => '#1e40af',
        'metallic-red' => '#dc2626',
        'racing-yellow' => '#fbbf24',
        'matte-black' => '#1f2937',
        'pearl-white' => '#f8fafc',
        'chrome-silver' => '#94a3b8',
        'ocean-blue' => '#0284c7',
        'forest-green' => '#166534',
        'sunset-orange' => '#ea580c',
        'midnight-purple' => '#6b21a8',
        'carbon-black' => '#0f172a',
        'rose-gold' => '#b76e79',
        'ice-white' => '#f0f9ff',
        'electric-blue' => '#0ea5e9',
        'burgundy' => '#722f37',
        // Primers (neutral/gray tones)
        'universal-primer' => '#6b7280',
        'epoxy-basecoat' => '#78716c',
        'self-etching' => '#71717a',
        'high-build' => '#52525b',
        'plastic-adhesion' => '#64748b',
        'rust-inhibitor' => '#7c2d12',
        'sealer-primer' => '#57534e',
        'filler-primer' => '#78716c',
        'flex-primer' => '#6b7280',
        'temp-primer' => '#57534e',
        'weld-primer' => '#44403c',
        // Polyester putty & accessories
        'polyester-putty' => '#9ca3af',
        'polyester-putty-hardener' => '#6b7280',
        'polyester-putty-thinner' => '#d1d5db',
        'polyester-putty-primer' => '#78716c',
        // Polyfiber putty & accessories
        'polyfiber-putty' => '#a8a29e',
        'polyfiber-putty-hardener' => '#6b7280',
        'polyfiber-fiberglass-cream' => '#d6d3d1',
        'polyfiber-spreader' => '#a1a1aa',
        // Clear coats (transparent/light tones)
        'pearl-white-clear' => '#f8fafc',
        'chrome-silver-clear' => '#e2e8f0',
        'uv-protection' => '#f1f5f9',
        'matte-clear' => '#f8fafc',
        'high-gloss' => '#ffffff',
        'ceramic-clear' => '#f0f9ff',
        'self-healing' => '#f8fafc',
        'water-repellent' => '#e0f2fe',
        'satin-clear' => '#f8fafc',
        'graphite-clear' => '#475569',
        'nano-clear' => '#f1f5f9',
        // Wood coatings (wood tones)
        'wood-stain-oak' => '#c19a6b',
        'wood-stain-walnut' => '#5d432c',
        'wood-stain-mahogany' => '#8b3a3a',
        'wood-stain-ebony' => '#2c2416',
        'wood-lacquer-gloss' => '#d4a574',
        'wood-lacquer-matte' => '#b8956e',
        'wood-varnish-natural' => '#deb887',
        'wood-sealer' => '#f5deb3',
    ];
    
    return $colorMap[$productId] ?? '#2563eb'; // Default blue if not found
}

/**
 * Convert a hex color string to an RGB array [r, g, b].
 * Supports both #fff and #ffffff formats. Used by adjustBrightness.
 */
function hexToRgb($hex)
{
    $hex = ltrim($hex, '#');
    if (strlen($hex) == 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    return [
        'r' => hexdec(substr($hex, 0, 2)),
        'g' => hexdec(substr($hex, 2, 2)),
        'b' => hexdec(substr($hex, 4, 2))
    ];
}

/**
 * Lighten or darken a hex color by a percentage.
 * Positive percent = lighter, negative = darker. Used for gradients on product swatches.
 */
function adjustBrightness($hex, $percent)
{
    $rgb = hexToRgb($hex);
    $r = max(0, min(255, $rgb['r'] + ($rgb['r'] * $percent / 100)));
    $g = max(0, min(255, $rgb['g'] + ($rgb['g'] * $percent / 100)));
    $b = max(0, min(255, $rgb['b'] + ($rgb['b'] * $percent / 100)));
    return sprintf('#%02x%02x%02x', round($r), round($g), round($b));
}

/**
 * Get product by ID. Returns null if product is hidden and current user is not admin.
 */
function getProductById($productId)
{
    $allProducts = getAllProductsRaw();
    foreach ($allProducts as $category => $products) {
        foreach ($products as $product) {
            if ($product['id'] === $productId) {
                if (!function_exists('isAdmin') || isAdmin()) {
                    return $product;
                }
                if (class_exists('HiddenProducts') && HiddenProducts::isHidden($productId)) {
                    return null;
                }
                return $product;
            }
        }
    }
    return null;
}

/**
 * Check if a product is hidden via HiddenProducts (admin can show/hide).
 */
function isProductHidden($productId)
{
    if (!class_exists('HiddenProducts')) {
        return false;
    }
    return HiddenProducts::isHidden($productId);
}

/**
 * Check if a product is marked sold out (stored in data/sold_out.json).
 */
function isProductSoldOut($productId)
{
    if (!class_exists('SoldOut')) {
        return false;
    }
    return SoldOut::isSoldOut($productId);
}

/**
 * Return true if the current user has an active session (logged in).
 */
function isLoggedIn()
{
    return Auth::isLoggedIn();
}

/**
 * Return the current logged-in user data (id, name, email, phone) or null.
 */
function getCurrentUser()
{
    return Auth::getCurrentUser();
}

/**
 * Return true if the current user's email matches ADMIN_EMAIL from config.
 * Admins can access /admin/feedback and /admin/products.
 */
function isAdmin()
{
    if (!isLoggedIn()) {
        return false;
    }
    $user = getCurrentUser();
    return $user && defined('ADMIN_EMAIL') && $user['email'] === ADMIN_EMAIL;
}
