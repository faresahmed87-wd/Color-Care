<?php
/**
 * Admin: Product visibility (hide/show) and sold-out toggle from product page
 */

class AdminProductsController
{
    /** Sold-out toggle from product detail page (redirect back to product) */
    public static function toggle()
    {
        if (!isAdmin()) {
            http_response_code(404);
            $viewFile = VIEWS_PATH . '/404.php';
            if (file_exists($viewFile)) {
                require_once $viewFile;
            } else {
                echo 'Not found';
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = trim($_POST['product_id'] ?? '');
            $redirect = $_POST['redirect'] ?? '';
            if ($productId !== '' && getProductById($productId)) {
                SoldOut::toggle($productId);
            }
            if ($redirect) {
                $sep = (strpos($redirect, '?') !== false) ? '&' : '?';
                redirect($redirect . $sep . 'updated=' . time(), 303);
            }
            redirect(baseUrl(), 303);
        }
        redirect(baseUrl());
    }

    /** Admin manage products page: list all products, toggle visibility (hide/show) */
    public static function index()
    {
        if (!isAdmin()) {
            http_response_code(404);
            $viewFile = VIEWS_PATH . '/404.php';
            if (file_exists($viewFile)) {
                require_once $viewFile;
            } else {
                echo 'Not found';
            }
            exit;
        }

        $allProducts = getAllProducts(true);
        $hiddenIds = class_exists('HiddenProducts') ? HiddenProducts::getIds() : [];
        $productsByCategory = [];
        foreach ($allProducts as $category => $products) {
            $productsByCategory[$category] = array_map(function ($product) use ($hiddenIds) {
                $product['hidden'] = in_array($product['id'], $hiddenIds, true);
                return $product;
            }, $products);
        }

        $categoryMeta = [
            'automotive' => t('categories_automotive_paints'),
            'primers' => t('categories_primers'),
            'polyester-putty' => t('categories_polyester_putty'),
            'polyfiber-putty' => t('categories_polyfiber_putty'),
            'clear-coats' => t('categories_clear_coats'),
            'wood-coatings' => t('categories_wood_coatings'),
        ];

        extract([
            'productsByCategory' => $productsByCategory,
            'categoryMeta' => $categoryMeta,
        ]);
        require_once VIEWS_PATH . '/admin-products.php';
        exit;
    }

    /** API: toggle product visibility, return JSON (no redirect). Used by AJAX on Manage products page. */
    public static function visibilityApi()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!isAdmin()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Forbidden']);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            exit;
        }
        $productId = trim($_POST['product_id'] ?? '');
        if ($productId === '' || !getProductById($productId) || !class_exists('HiddenProducts')) {
            echo json_encode(['success' => false, 'error' => 'Invalid product']);
            exit;
        }
        $nowHidden = HiddenProducts::toggle($productId);
        echo json_encode(['success' => true, 'hidden' => $nowHidden]);
        exit;
    }
}
