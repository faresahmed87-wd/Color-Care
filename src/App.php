<?php
/**
 * Main Application Class
 * Parses the request URI, matches routes, and dispatches to the correct controller or view.
 */

class App
{
    public function __construct()
    {
        // No setup required; routes are resolved in run().
    }

    /**
     * Entry point called from index.php.
     * Resolves the current route from the URL, then dispatches to handleRoute.
     */
    public function run()
    {
        // Parse REQUEST_URI to get the path (e.g. /products, /signin, /product/premium-blue).
        $route = $this->getRoute();
        
        // Match the route and render a view, call a controller, or redirect.
        $this->handleRoute($route);
    }

    /**
     * Extract the route path from the request, stripping base path and query string.
     * Returns a path like '/', '/products', '/product/premium-blue', etc.
     */
    private function getRoute()
    {
        // Get raw URI and keep only the path (strip ?query and #fragment).
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = parse_url($uri, PHP_URL_PATH);
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $basePath = rtrim(dirname($scriptName), '/\\');
        
        // Resolve project base path (e.g. /color_care when running in a subdirectory).
        $projectBasePath = getBasePath();
        
        // Strip project subdirectory from URI so /color_care/products becomes /products.
        if ($projectBasePath && $projectBasePath !== '/' && strpos($uri, $projectBasePath) === 0) {
            $uri = substr($uri, strlen($projectBasePath));
        }
        
        // Strip script directory (e.g. /public) if present in the path.
        if ($basePath && $basePath !== '/' && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        // Normalize: remove leading /public and ensure we have at least /.
        if (strpos($uri, '/public') === 0) {
            $uri = substr($uri, 7);
        }
        $uri = $uri ?: '/';
        if ($uri === '/index.php' || $uri === '/public/index.php') {
            $uri = '/';
        }
        return $uri;
    }

    /**
     * Match the route to a view or controller action and execute it.
     * Uses a regex for /product/{id} and a switch for static routes.
     */
    private function handleRoute($route)
    {
        // Normalize: remove trailing slash and any stray query string.
        $route = rtrim($route, '/');
        $route = parse_url($route, PHP_URL_PATH);
        $route = rtrim($route, '/');
        
        // Product detail pages use dynamic IDs; match /product/premium-blue, etc.
        if (preg_match('#^/product/([a-z0-9-]+)$#', $route, $matches)) {
            $productId = $matches[1];
            $product = getProductById($productId);
            header('Cache-Control: no-store, no-cache, must-revalidate');
            $this->renderView('product-detail', ['product' => $product]);
            return;
        }
        
        // Static routes: each case maps a path to a view or controller method.
        switch ($route) {
            case '/':
            case '':
                $this->renderView('home');
                break;
            case '/products':
                $this->renderView('products');
                break;
            case '/categories':
                $this->renderView('categories');
                break;
            case '/products/automotive':
                $this->renderView('products', ['category' => 'automotive']);
                break;
            case '/products/primers':
                $this->renderView('products', ['category' => 'primers']);
                break;
            case '/products/polyester-putty':
                $this->renderView('products', ['category' => 'polyester-putty']);
                break;
            case '/products/polyfiber-putty':
                $this->renderView('products', ['category' => 'polyfiber-putty']);
                break;
            case '/products/clear-coats':
                $this->renderView('products', ['category' => 'clear-coats']);
                break;
            case '/products/wood-coatings':
                $this->renderView('products', ['category' => 'wood-coatings']);
                break;
            case '/about':
                $this->renderView('about');
                break;
            case '/services':
                $this->renderView('services');
                break;
            case '/service/full-body-paint':
                $this->renderView('service-full-body-paint');
                break;
            case '/service/spot-repairs':
                $this->renderView('service-spot-repairs');
                break;
            case '/service/color-matching':
                $this->renderView('service-color-matching');
                break;
            case '/service/paint-protection':
                $this->renderView('service-paint-protection');
                break;
            case '/service/custom-finishes':
                $this->renderView('service-custom-finishes');
                break;
            case '/service/consultation':
                $this->renderView('service-consultation');
                break;
            case '/reviews':
                $this->renderView('reviews');
                break;
            case '/contact':
                $this->renderView('contact');
                break;
            case '/signin':
                $this->renderView('signin');
                break;
            case '/register':
                $this->renderView('register');
                break;
            case '/verify-email':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    AuthController::verifyEmailComplete();
                }
                AuthController::verifyEmailPage();
                break;
            case '/forgot-password':
                $this->renderView('forgot-password');
                break;
            case '/change-password':
                if (!isLoggedIn()) {
                    redirect(baseUrl('signin') . '?next=change-password');
                }
                $error = '';
                $success = '';
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $current = $_POST['current_password'] ?? '';
                    $new = $_POST['new_password'] ?? '';
                    $confirm = $_POST['confirm_password'] ?? '';

                    if ($current === '' || $new === '' || $confirm === '') {
                        $error = t('validation_all_required', 'All fields are required.');
                    } elseif ($new !== $confirm) {
                        $error = t('register_password_mismatch', 'New passwords do not match.');
                    } elseif (strlen($new) < 6) {
                        $error = t('validation_password_min', 'Password must be at least 6 characters.');
                    } elseif ($current === $new) {
                        $error = t('change_password_same_as_current');
                    } else {
                        $userId = $_SESSION['user_id'];
                        $result = Auth::changePassword($userId, $current, $new);
                        if ($result['success']) {
                            $success = t('account_change_password_success');
                        } else {
                            $error = $result['message'] ?? t('account_change_password_error');
                        }
                    }
                }
                $this->renderView('change-password', ['error' => $error, 'success' => $success]);
                break;
            case '/privacy':
                $this->renderView('privacy');
                break;
            case '/terms':
                $this->renderView('terms');
                break;
            case '/feedback':
                if (!isLoggedIn()) {
                    redirect(baseUrl('signin') . '?next=feedback');
                }
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    FeedbackController::submit();
                }
                $this->renderView('feedback');
                break;
            case '/admin/feedback':
                FeedbackController::adminIndex();
                break;
            case '/admin/products':
                AdminProductsController::index();
                break;
            case '/admin/products/visibility':
                AdminProductsController::visibilityApi();
                break;
            case '/admin/products/toggle':
                AdminProductsController::toggle();
                break;
            case '/api/auth/request-verification':
                AuthController::requestVerification();
                break;
            case '/api/auth/register':
                AuthController::register();
                break;
            case '/api/auth/login':
                AuthController::login();
                break;
            case '/api/auth/logout':
                AuthController::logout();
                break;
            case '/api/auth/delete':
                AuthController::deleteAccount();
                break;
            case '/api/auth/change-password':
                AuthController::changePassword();
                break;
            case '/api/auth/user':
                AuthController::getCurrentUser();
                break;
            case '/api/auth/forgot-password':
                AuthController::requestPasswordReset();
                break;
            case '/api/auth/reset-password':
                AuthController::resetPassword();
                break;
            case '/lang/en':
                setLanguage('en');
                $this->redirectBack();
                break;
            case '/lang/ar':
                setLanguage('ar');
                $this->redirectBack();
                break;
            default:
                $this->renderView('404');
                break;
        }
    }

    /**
     * Load and output a view template.
     * Extracts $data into variables so the view can use $error, $success, $product, etc.
     */
    private function renderView($viewName, $data = [])
    {
        $viewFile = VIEWS_PATH . '/' . $viewName . '.php';
        if (file_exists($viewFile)) {
            extract($data);
            require_once $viewFile;
        } else {
            echo "View not found: {$viewName}";
        }
    }

    /**
     * Redirect to the referring page (e.g. after language switch) or home.
     */
    private function redirectBack()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? baseUrl('/');
        header("Location: {$referer}");
        exit;
    }
}

