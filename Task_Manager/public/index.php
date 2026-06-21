<?php
/**
 * Public Entry Point - Router
 * Serves static files and routes requests properly
 * 
 * This file makes /public the web root while keeping
 * application files organized in the parent directory
 */

$request_uri = $_SERVER['REQUEST_URI'];

// Remove the base path if running in a subdirectory
if (strpos($request_uri, '/Task_Manager/public') === 0) {
    $request_uri = str_replace('/Task_Manager/public', '', $request_uri);
}

// Serve static assets (CSS, JS, images)
$assets_path = __DIR__ . '/assets' . parse_url($request_uri, PHP_URL_PATH);
if (file_exists($assets_path) && is_file($assets_path)) {
    // Determine content type
    $mime_types = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
    ];
    
    $ext = strtolower(pathinfo($assets_path, PATHINFO_EXTENSION));
    if (isset($mime_types[$ext])) {
        header('Content-Type: ' . $mime_types[$ext]);
    }
    
    readfile($assets_path);
    exit;
}

// For backward compatibility, serve images from root/images too
if (strpos($request_uri, '/images/') === 0) {
    $image_path = dirname(__DIR__) . str_replace('/', DIRECTORY_SEPARATOR, $request_uri);
    if (file_exists($image_path)) {
        $ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
        $mime_types = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
        ];
        if (isset($mime_types[$ext])) {
            header('Content-Type: ' . $mime_types[$ext]);
        }
        readfile($image_path);
        exit;
    }
}

// Load application bootstrap
require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'bootstrap.php';

// Suppress session_start notices from application files
// (bootstrap.php already starts it, so other files don't need to)
error_reporting(E_ALL & ~E_NOTICE);

// Route to appropriate PHP file
// The rest is handled by the original PHP files in the root directory
$base_dir = dirname(__DIR__);

// Default: load index.php
$file_to_load = $base_dir . DIRECTORY_SEPARATOR . 'index.php';

// If a specific page is requested, load that instead
$page = basename(parse_url($request_uri, PHP_URL_PATH), '.php');
if (!empty($page) && $page !== '') {
    $potential_file = $base_dir . DIRECTORY_SEPARATOR . $page . '.php';
    if (file_exists($potential_file) && is_file($potential_file)) {
        $file_to_load = $potential_file;
    }
}

// Load the file
if (file_exists($file_to_load)) {
    include $file_to_load;
} else {
    http_response_code(404);
    echo "404 - Page not found";
}
