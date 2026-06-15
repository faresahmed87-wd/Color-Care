<?php
/**
 * Hidden products storage (file-based)
 * Admin can hide products so they are not visible to customers on the site.
 * New/reserve products can be "default hidden" so they start hidden until admin shows them.
 */

class HiddenProducts
{
    private static $file = null;

    /** Product IDs that are hidden by default (reserve products for replacement) */
    private static $defaultHiddenIds = [
        // Automotive reserve products
        'carbon-black', 'rose-gold', 'ice-white', 'electric-blue', 'burgundy',
        // Primers reserve products
        'flex-primer', 'temp-primer', 'weld-primer',
        // Clear coats reserve products
        'satin-clear', 'graphite-clear', 'nano-clear',
        // Wood coatings reserve products (extra products, hidden by default)
        'wood-stain-cherry', 'wood-stain-maple', 'wood-lacquer-ultra-gloss', 'wood-varnish-dark-walnut',
    ];

    /** Return the path to data/hidden_products.json; create data dir if missing. */
    private static function getFile()
    {
        if (self::$file === null) {
            $dataDir = BASE_PATH . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            self::$file = $dataDir . '/hidden_products.json';
        }
        return self::$file;
    }

    /** Load JSON and return { hidden: [...], shown_default: [...] }; handles legacy plain-array format. */
    private static function readData()
    {
        $file = self::getFile();
        $out = ['hidden' => [], 'shown_default' => []];
        if (file_exists($file)) {
            $content = file_get_contents($file);
            $decoded = json_decode($content, true);
            if (is_array($decoded)) {
                if (isset($decoded['hidden']) && is_array($decoded['hidden'])) {
                    $out['hidden'] = $decoded['hidden'];
                }
                if (isset($decoded['shown_default']) && is_array($decoded['shown_default'])) {
                    $out['shown_default'] = $decoded['shown_default'];
                }
                // Legacy: file was a plain array of hidden IDs
                if (array_keys($decoded) === range(0, count($decoded) - 1) && !empty($decoded)) {
                    $out['hidden'] = array_values($decoded);
                }
            }
        }
        return $out;
    }

    /** Persist the hidden/shown_default structure to the JSON file. */
    private static function writeData(array $data)
    {
        $data['hidden'] = array_values(array_unique($data['hidden']));
        $data['shown_default'] = array_values(array_unique($data['shown_default']));
        file_put_contents(self::getFile(), json_encode($data, JSON_PRETTY_PRINT));
    }

    /**
     * Get list of product IDs that are hidden (includes default-hidden unless explicitly shown)
     */
    public static function getIds()
    {
        $data = self::readData();
        $fromDefault = array_diff(self::$defaultHiddenIds, $data['shown_default']);
        return array_values(array_unique(array_merge($data['hidden'], $fromDefault)));
    }

    /**
     * Save the full list of hidden product IDs (legacy: overwrites only "hidden", not shown_default)
     */
    public static function setIds(array $ids)
    {
        $data = self::readData();
        $data['hidden'] = array_values(array_unique($ids));
        self::writeData($data);
        return true;
    }

    /**
     * Toggle visibility for a product. Returns new state (true = hidden).
     */
    public static function toggle($productId)
    {
        $data = self::readData();
        $hiddenNow = self::getIds();
        $isHidden = in_array($productId, $hiddenNow, true);

        if ($isHidden) {
            // Showing: remove from hidden; if default-hidden, add to shown_default
            $data['hidden'] = array_values(array_filter($data['hidden'], function ($id) use ($productId) {
                return $id !== $productId;
            }));
            if (in_array($productId, self::$defaultHiddenIds, true)) {
                if (!in_array($productId, $data['shown_default'], true)) {
                    $data['shown_default'][] = $productId;
                }
            }
        } else {
            // Hiding: add to hidden; remove from shown_default
            $data['hidden'][] = $productId;
            $data['shown_default'] = array_values(array_filter($data['shown_default'], function ($id) use ($productId) {
                return $id !== $productId;
            }));
        }
        self::writeData($data);
        return !$isHidden;
    }

    /**
     * Check if a product is hidden
     */
    public static function isHidden($productId)
    {
        return in_array($productId, self::getIds(), true);
    }
}
