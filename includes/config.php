<?php
declare(strict_types=1);

/**
 * AL-FAJR FOUNDATION
 * Global Application Configuration Constants
 */

// Define absolute path to project root (with trailing slash)
if (!defined('BASE_PATH')) {
    define('BASE_PATH', str_replace('\\', '/', realpath(__DIR__ . '/..') . '/'));
}

// Define dynamic base URL of the application (with trailing slash)
if (!defined('BASE_URL')) {
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $basePath = str_replace('\\', '/', BASE_PATH);
    
    if ($docRoot !== '' && strpos($basePath, $docRoot) === 0) {
        $baseUrl = '/' . ltrim(substr($basePath, strlen($docRoot)), '/');
    } else {
        // Fallback method
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $dir = str_replace('\\', '/', dirname($scriptName));
        if (strpos($dir, '/admin') !== false) {
            $dir = str_replace('/admin', '', $dir);
        }
        $baseUrl = rtrim($dir, '/') . '/';
    }
    
    // Ensure trailing slash and single leading slash
    $baseUrl = '/' . ltrim($baseUrl, '/');
    if (substr($baseUrl, -1) !== '/') {
        $baseUrl .= '/';
    }
    
    define('BASE_URL', $baseUrl);
}

// Unified Upload Constants (admin/uploads/ is the actual storage folder)
if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', BASE_PATH . 'admin/uploads/');
}

if (!defined('UPLOAD_URL')) {
    define('UPLOAD_URL', BASE_URL . 'admin/uploads/');
}
