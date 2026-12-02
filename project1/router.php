<?php

// Lấy toàn bộ đường dẫn, bỏ query string sau dấu ? (?key=value).
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
//Giải mã các kí tự đặc biệt như %20 thành dấu cách
$path = rawurldecode($path);

// Cho PHP phuc vu truc tiep cac tep nam trong public/.
$filePath = realpath(__DIR__ . $path);
$publicPath = realpath(__DIR__ . '/public');

if ($filePath !== false
    && $publicPath !== false
    && is_file($filePath)
    && strpos($filePath, $publicPath . DIRECTORY_SEPARATOR) === 0) {
    return false;
}

// Ho tro ca URL dep va /index.php?url=default/index.
if (!array_key_exists('url', $_GET)) {
    $_GET['url'] = $path === '/index.php' ? '' : trim($path, '/');
}

require __DIR__ . '/index.php';