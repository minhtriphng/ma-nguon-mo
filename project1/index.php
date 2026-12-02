<?php
header('Content-Type: text/html; charset=utf-8');

$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
if (PHP_SAPI === 'cli-server') {
    $basePath = '';
}
define('APP_BASE', rtrim($basePath, '/'));

function appUrl($route)
{
    return APP_BASE . '/index.php?url=' . rawurlencode($route);
}

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// router.php hoac Apache se chuyen duong dan vao tham so url.
$url = $_GET['url'] ?? '';

if (!is_string($url)) {
    http_response_code(400);
    exit('URL khong hop le');
}

$url = trim($url, '/');
$segments = $url === '' ? [] : explode('/', $url);

// Vi du: /default/index -> DefaultController::index()
$controllerPart = $segments[0] ?? 'default';
$action = $segments[1] ?? 'index';
$parameters = array_slice($segments, 2);

// Chi chap nhan ten controller/action hop le.
$validName = '/\A[A-Za-z][A-Za-z0-9_]*\z/';

if (!preg_match($validName, $controllerPart)
    || !preg_match($validName, $action)) {
    http_response_code(404);
    exit('URL khong hop le');
}

$controllerName = ucfirst($controllerPart) . 'Controller';
$controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';

if (!is_file($controllerFile)) {
    http_response_code(404);
    exit('Controller not found');
}

require_once $controllerFile;

$controller = new $controllerName();

if ($action[0] === '_' || !is_callable([$controller, $action])) {
    http_response_code(404);
    exit('Action not found');
}

// Truyen cac phan con lai cua URL vao action, neu co.
call_user_func_array([$controller, $action], $parameters);