<?php
/**
 * Feedback storage (file-based)
 * Stores feedback entries in data/feedback.json. Supports add, delete, pin/unpin, and unseen count.
 */

class Feedback
{
    private static $file = null;

    /** Return path to data/feedback.json; create data dir if missing. */
    private static function getFile()
    {
        if (self::$file === null) {
            $dataDir = BASE_PATH . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            self::$file = $dataDir . '/feedback.json';
        }
        return self::$file;
    }

    /** Load all feedback, sorted by created_at descending (newest first). */
    public static function all()
    {
        $file = self::getFile();
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        $items = json_decode($content, true);
        $items = is_array($items) ? $items : [];

        // Sort by sending time: newest first
        usort($items, function ($a, $b) {
            $at = strtotime($a['created_at'] ?? '') ?: 0;
            $bt = strtotime($b['created_at'] ?? '') ?: 0;
            return $bt <=> $at;
        });

        return $items;
    }

    /** Append a new feedback entry and persist to file. */
    public static function add($name, $email, $type, $message)
    {
        // Load raw (unsorted) to preserve pinned at top after save via all()
        $file = self::getFile();
        $items = [];
        if (file_exists($file)) {
            $raw = json_decode(file_get_contents($file), true);
            $items = is_array($raw) ? $raw : [];
        }

        $newItem = [
            'id' => uniqid('fb_', true),
            'name' => $name,
            'email' => $email,
            'type' => $type,
            'message' => $message,
            'pinned' => false,
            'pinned_at' => null,
            'seen' => false,
            'seen_at' => null,
            'user_id' => $_SESSION['user_id'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ];

        $items[] = $newItem;
        file_put_contents(self::getFile(), json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return true;
    }

    /** Remove the feedback item with the given ID. Returns true if removed. */
    public static function deleteById($id)
    {
        $file = self::getFile();
        $items = [];
        if (file_exists($file)) {
            $raw = json_decode(file_get_contents($file), true);
            $items = is_array($raw) ? $raw : [];
        }
        $before = count($items);
        $items = array_values(array_filter($items, function ($it) use ($id) {
            return ($it['id'] ?? '') !== $id;
        }));
        file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return count($items) !== $before;
    }

    /** Toggle pinned status for one feedback item. */
    public static function togglePin($id)
    {
        $file = self::getFile();
        $items = [];
        if (file_exists($file)) {
            $raw = json_decode(file_get_contents($file), true);
            $items = is_array($raw) ? $raw : [];
        }
        $changed = false;
        foreach ($items as &$it) {
            if (($it['id'] ?? '') === $id) {
                $it['pinned'] = empty($it['pinned']);
                $it['pinned_at'] = $it['pinned'] ? date('Y-m-d H:i:s') : null;
                $changed = true;
                break;
            }
        }
        unset($it);
        if ($changed) {
            file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        return $changed;
    }

    public static function setPinned($id, $pinned)
    {
        $file = self::getFile();
        $items = [];
        if (file_exists($file)) {
            $raw = json_decode(file_get_contents($file), true);
            $items = is_array($raw) ? $raw : [];
        }
        $changed = false;
        foreach ($items as &$it) {
            if (($it['id'] ?? '') === $id) {
                $it['pinned'] = (bool)$pinned;
                $it['pinned_at'] = $it['pinned'] ? date('Y-m-d H:i:s') : null;
                $changed = true;
                break;
            }
        }
        unset($it);
        if ($changed) {
            file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        return $changed;
    }

    public static function deleteMany($ids)
    {
        $ids = array_values(array_filter((array)$ids, function ($v) {
            return is_string($v) && $v !== '';
        }));
        if (empty($ids)) {
            return 0;
        }
        $file = self::getFile();
        $items = [];
        if (file_exists($file)) {
            $raw = json_decode(file_get_contents($file), true);
            $items = is_array($raw) ? $raw : [];
        }
        $before = count($items);
        $idSet = array_flip($ids);
        $items = array_values(array_filter($items, function ($it) use ($idSet) {
            $id = $it['id'] ?? '';
            return !isset($idSet[$id]);
        }));
        file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return $before - count($items);
    }

    public static function countUnseen()
    {
        $file = self::getFile();
        if (!file_exists($file)) {
            return 0;
        }
        $content = file_get_contents($file);
        $items = json_decode($content, true);
        $items = is_array($items) ? $items : [];
        $count = 0;
        foreach ($items as $it) {
            if (empty($it['seen'])) {
                $count++;
            }
        }
        return $count;
    }
    public static function markAllAsSeen()
    {
        $file = self::getFile();
        if (!file_exists($file)) {
            return 0;
        }
        $content = file_get_contents($file);
        $items = json_decode($content, true);
        $items = is_array($items) ? $items : [];
        $changed = false;
        $now = date('Y-m-d H:i:s');
        foreach ($items as &$it) {
            if (empty($it['seen'])) {
                $it['seen'] = true;
                $it['seen_at'] = $now;
                $changed = true;
            }
        }
        unset($it);
        if ($changed) {
            file_put_contents($file, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        return $changed;
    }
}

