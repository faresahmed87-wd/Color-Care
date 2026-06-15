<?php
/**
 * 250 unique customer reviews for "Show more" on reviews page.
 * Each name and each review is distinct. Order is interleaved so no 6 in a row
 * share the same name pattern or opening line. Includes English and Arabic.
 */
return function ($lang) {
    $isAr = ($lang === 'ar');
    $data = require __DIR__ . '/reviews_extra_data.php';
    $data = array_slice($data, 0, 250);
    $out = [];
    foreach ($data as $row) {
        $out[] = [
            'title' => $isAr ? $row[1] : $row[0],
            'text'  => $isAr ? $row[3] : $row[2],
        ];
    }
    return $out;
};
