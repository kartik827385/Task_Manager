<?php
/**
 * Application Bootstrap File
 * Initialize the application and load necessary files
 */

// Define base constants
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'src');
define('PUBLIC_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'public');
define('STORAGE_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');
define('INCLUDES_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'includes');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once INCLUDES_PATH . DIRECTORY_SEPARATOR . 'config.php';

// Set error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Autoload function for project files
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = APP_PATH . DIRECTORY_SEPARATOR;

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
