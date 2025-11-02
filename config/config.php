<?php
// config/config.php

// Application Configuration
define('APP_NAME', 'CashKaro Clone');
define('APP_VERSION', '1.0.0');

// Get base URL dynamically
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$script = dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = $protocol . '://' . $host . ($script !== '/' ? $script : '');

define('BASE_URL', $baseUrl);
define('ASSETS_URL', BASE_URL . '/public');
define('UPLOADS_URL', BASE_URL . '/public/uploads');

// Paths
define('VIEWS_PATH', BASE_PATH . '/views');
define('UPLOADS_PATH', BASE_PATH . '/public/uploads');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
}

?>