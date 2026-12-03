<?php
/**
 * Unified Vercel Serverless & API Router Entrypoint for Kedai Kyuti
 * Consolidates all /api/* routes into 1 Serverless Function (Hobby plan allows max 12).
 */

$endpointMap = [
    'admin_pricing' => __DIR__ . '/../includes/api/admin_pricing.php',
    'brand'         => __DIR__ . '/../includes/api/brand.php',
    'item'          => __DIR__ . '/../includes/api/item.php',
    'menu'          => __DIR__ . '/../includes/api/menu.php',
    'order'         => __DIR__ . '/../includes/api/order.php',
    'order_status'  => __DIR__ . '/../includes/api/order_status.php',
    'outlets'       => __DIR__ . '/../includes/api/outlets.php',
    'reviews'       => __DIR__ . '/../includes/api/reviews.php',
    'stock'         => __DIR__ . '/../includes/api/stock.php',
    'sync_status'   => __DIR__ . '/../includes/api/sync_status.php',
    'track'         => __DIR__ . '/../includes/api/track.php',
    'wifi'          => __DIR__ . '/../includes/api/wifi.php',
];

$routeKey = trim((string)($_GET['__route'] ?? ''));
unset($_GET['__route'], $_REQUEST['__route']);

if ($routeKey !== '') {
    $routeKey = strtolower(preg_replace('/\.php$/i', '', $routeKey));
    if (isset($endpointMap[$routeKey])) {
        require_once $endpointMap[$routeKey];
        exit;
    }
    http_response_code(404);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan.']);
    exit;
}

$uri = urldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

// Route /api/kopken/menu/{outlet}
if (preg_match('#/api/kopken/menu/([^/]+)/?$#i', $uri, $m)) {
    if (!isset($_GET['outlet']) || $_GET['outlet'] === '') {
        $_GET['outlet'] = $m[1];
    }
    require_once $endpointMap['menu'];
    exit;
}

// Route /api/kopken/track/{code}
if (preg_match('#/api/kopken/track/([^/]+)/?$#i', $uri, $m)) {
    if (!isset($_GET['code']) || $_GET['code'] === '') {
        $_GET['code'] = $m[1];
    }
    require_once $endpointMap['track'];
    exit;
}

// Route /api/kopken/{endpoint}
if (preg_match('#/api/kopken/(outlets|item|wifi|menu|track|order|stock)/?$#i', $uri, $m)) {
    $key = strtolower($m[1]);
    if (isset($endpointMap[$key])) {
        require_once $endpointMap[$key];
        exit;
    }
}

// Route /api/{endpoint}.php or /api/{endpoint}
if (preg_match('#/api/([a-z0-9_]+)(?:\.php)?/?$#i', $uri, $m)) {
    $key = strtolower($m[1]);
    if ($key !== 'index') {
        if (isset($endpointMap[$key])) {
            require_once $endpointMap[$key];
            exit;
        }
        http_response_code(404);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'Endpoint tidak ditemukan.']);
        exit;
    }
}

// Non-API web pages -> main index.php
require_once __DIR__ . '/../index.php';
