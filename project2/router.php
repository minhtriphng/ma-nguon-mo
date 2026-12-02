<?php
// Lấy đường dẫn hiện tại (bỏ đi các tham số query string nếu có)
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode($path);

// Cho phép tải trực tiếp các file tĩnh nếu chúng tồn tại (css, js, images...)
// Vì file index.php đang nằm ở gốc, nên ta check trong thư mục public hoặc gốc
$filePath = realpath(__DIR__ . $path);

if ($filePath !== false && is_file($filePath)) {
    return false; // Trả về file thật (cho PHP server tự xử lý)
}

// Hỗ trợ cả URL đẹp và /index.php?url=...
if (!array_key_exists('url', $_GET)) {
    $_GET['url'] = $path === '/' ? '' : trim($path, '/');
}

// Gọi file index.php để xử lý MVC
require __DIR__ . '/index.php';