<?php
/**
 * router.php — Front controller for the PHP built-in development server.
 *
 * Run locally with:
 *   php -S localhost:8000 -t . router.php
 *
 * - Existing files (PHP pages, CSS, JS) are served normally.
 * - Directory roots fall back to index.php.
 * - Anything missing is handed to 404.php with a 404 status.
 *
 * NOTE: In production on Apache, .htaccess handles 404s instead.
 */
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = __DIR__ . $uri;

// Serve existing files directly (let the server execute PHP / stream assets).
if ($uri !== '/' && file_exists($path) && !is_dir($path)) {
    return false;
}

// Directory → look for an index.php.
if (is_dir($path)) {
    $index = rtrim($path, '/') . '/index.php';
    if (file_exists($index)) {
        require $index;
        return true;
    }
}

// Everything else → 404.
http_response_code(404);
require __DIR__ . '/404.php';
return true;