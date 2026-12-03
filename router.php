<?php
/**
 * Local Development Router for PHP Built-in Server
 * Usage: php -S localhost:8000 router.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

// Route all /api/* requests through the unified API router
if (preg_match('#^/api(?:/|$)#i', $uri)) {
    require __DIR__ . '/api/index.php';
    exit;
}

// Serve static files (assets, css, js, images, json) directly
if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

// Default fallback to index.php
require __DIR__ . '/index.php';
