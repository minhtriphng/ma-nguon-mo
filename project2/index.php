<?php
// Mình thêm session_start và bật lỗi để dễ debug
ini_set('display_errors', 1);
error_reporting(E_ALL);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['cart_token'] ??= bin2hex(random_bytes(32));
require_once __DIR__ . '/app/helpers/SessionHelper.php';

require_once __DIR__ . '/app/models/ProductModel.php'; // Thêm __DIR__ cho chuẩn

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Kiểm tra phần đầu tiên của URL để xác định controller
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'ProductController';

// Kiểm tra phần thứ hai của URL để xác định action
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// die ("controller=$controllerName - action=$action");

// Kiểm tra xem controller và action có tồn tại không
// Sửa lại đường dẫn dùng __DIR__ để chạy đúng trên Linux
if (!file_exists(__DIR__ . '/app/controllers/' . $controllerName . '.php')) {
    // Xử lý không tìm thấy controller
    die('Controller not found');
}

require_once __DIR__ . '/app/controllers/' . $controllerName . '.php';
$adminActions = [
    'productcontroller' => ['add', 'save', 'edit', 'update', 'delete'],
    'categorycontroller' => ['add', 'edit', 'delete'],
];
$actionKey = strtolower($action);
if (in_array($actionKey, $adminActions[strtolower($controllerName)] ?? [], true)) {
    if (!SessionHelper::isAdmin()) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập chức năng này.');
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' || in_array($actionKey, ['save', 'update', 'delete'], true)) {
        SessionHelper::requirePost();
    }
}
$controller = new $controllerName();

if (str_starts_with($action, '__') || !is_callable([$controller, $action])) {
    // Xử lý không tìm thấy action
    die('Action not found');
}

// Gọi action với các tham số còn lại (nếu có)
call_user_func_array([$controller, $action], array_slice($url, 2));
