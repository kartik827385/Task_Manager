<?php
/**
 * Helper Functions
 * Global utility functions used across the application
 */

if (!function_exists('base_path')) {
    /**
     * Get the base path of the application
     */
    function base_path($path = '') {
        return dirname(__DIR__) . ($path ? DIRECTORY_SEPARATOR . $path : '');
    }
}

if (!function_exists('app_path')) {
    /**
     * Get the src path of the application
     */
    function app_path($path = '') {
        return base_path('src') . ($path ? DIRECTORY_SEPARATOR . $path : '');
    }
}

if (!function_exists('public_path')) {
    /**
     * Get the public path of the application
     */
    function public_path($path = '') {
        return base_path('public') . ($path ? DIRECTORY_SEPARATOR . $path : '');
    }
}

if (!function_exists('asset_path')) {
    /**
     * Get the asset URL
     */
    function asset_path($path = '') {
        return '/Task_Manager/public/assets/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    /**
     * Get the application URL
     */
    function url($path = '') {
        return 'http://localhost:8000' . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('redirect')) {
    /**
     * Redirect to a URL
     */
    function redirect($url) {
        header('Location: ' . $url);
        exit();
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die
     */
    function dd(...$vars) {
        echo '<pre style="background:#f5f5f5;padding:20px;border:1px solid #ddd;border-radius:4px;">';
        foreach ($vars as $var) {
            var_dump($var);
        }
        echo '</pre>';
        die();
    }
}
