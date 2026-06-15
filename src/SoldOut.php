<?php
/**
 * Sold-out products storage (file-based)
 * Admin can mark products as sold out from the product detail page; they appear as sold out everywhere.
 * Data is stored in data/sold_out.json as an array of product IDs.
 */

class SoldOut
{
    private static $file = null;

    /** Return the path to data/sold_out.json; create data dir if missing. */
    private static function getFile()
    {
        if (self::$file === null) {
            $dataDir = BASE_PATH . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            self::$file = $dataDir . '/sold_out.json';
        }
        return self::$file;
    }

    /** Return an array of product IDs currently marked as sold out. */
    public static function getIds()
    {
        $file = self::getFile();
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        $ids = json_decode($content, true);
        return is_array($ids) ? $ids : [];
    }

    /** Overwrite the sold-out list with the given IDs (used internally by toggle). */
    public static function setIds(array $ids)
    {
        $ids = array_values(array_unique($ids));
        file_put_contents(self::getFile(), json_encode($ids, JSON_PRETTY_PRINT));
        return true;
    }

    /** Add or remove a product from the sold-out list. Returns true if product is now sold out. */
    public static function toggle($productId)
    {
        $ids = self::getIds();
        $key = array_search($productId, $ids, true);
        if ($key !== false) {
            unset($ids[$key]);
            $ids = array_values($ids);
            self::setIds($ids);
            return false;
        }
        $ids[] = $productId;
        self::setIds($ids);
        return true;
    }

    /** Return true if the product ID is in the sold-out list. */
    public static function isSoldOut($productId)
    {
        return in_array($productId, self::getIds(), true);
    }
}
