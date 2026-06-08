<?php
require_once 'config.php';

$requestUri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];

// Remove script name from URI
$path = str_replace(dirname($scriptName), '', $requestUri);
$path = str_replace('/index.php', '', $path);

// Remove query string
$path = explode('?', $path)[0];

// Remove /backend prefix if present
$path = str_replace('/backend', '', $path);

// Route the request
switch ($path) {
    case '/api/auth/login':
        $_SERVER['PATH_INFO'] = '/login';
        include 'api/auth.php';
        break;
    case '/api/auth/logout':
        $_SERVER['PATH_INFO'] = '/logout';
        include 'api/auth.php';
        break;
    case '/api/categories':
        include 'api/categories.php';
        break;
    case '/api/products':
        include 'api/products.php';
        break;
    case '/api/suppliers':
        include 'api/suppliers.php';
        break;
    case '/api/stock-history':
        include 'api/stock-history.php';
        break;
    case '/api/statistics':
        include 'api/statistics.php';
        break;
    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Endpoint not found', 'path' => $path]);
        break;
}
