<?php
// helpers/functions.php

/**
 * Generate URL
 */
function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    if (strpos($url, 'http') !== 0) {
        $url = url($url);
    }
    header("Location: $url");
    exit;
}

/**
 * Get asset URL
 */
function asset($path) {
    return BASE_URL . '/public/' . ltrim($path, '/');
}

/**
 * Get upload URL
 */
function upload($path) {
    return BASE_URL . '/public/uploads/' . ltrim($path, '/');
}

/**
 * Escape HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user
 */
function currentUser() {
    if (isLoggedIn()) {
        $userModel = new \Models\User();
        return $userModel->find($_SESSION['user_id']);
    }
    return null;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

/**
 * Get flash message
 */
function getFlash($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

/**
 * Generate slug
 */
function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    return $slug;
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Format date
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Check if request is POST
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Get POST data
 */
function post($key = null, $default = null) {
    if ($key === null) {
        return $_POST;
    }
    return $_POST[$key] ?? $default;
}

/**
 * Get GET data
 */
function get($key = null, $default = null) {
    if ($key === null) {
        return $_GET;
    }
    return $_GET[$key] ?? $default;
}

/**
 * Dump and die
 */
function dd($data) {
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

/**
 * Old value - for form repopulation
 */
function old($key, $default = '') {
    return $_POST[$key] ?? $default;
}

/**
 * Generate CSRF token
 */
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function csrf_verify($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get file size in human readable format
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, $precision) . ' ' . $units[$pow];
}

/**
 * Truncate string
 */
function str_limit($string, $limit = 100, $end = '...') {
    if (strlen($string) <= $limit) {
        return $string;
    }
    return substr($string, 0, $limit) . $end;
}

/**
 * Check if current route matches
 */
function is_active($route) {
    $currentUri = $_SERVER['REQUEST_URI'];
    return strpos($currentUri, $route) !== false ? 'active' : '';
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate random string
 */
function str_random($length = 16) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Time ago
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;
    
    $periods = [
        'year' => 31536000,
        'month' => 2592000,
        'week' => 604800,
        'day' => 86400,
        'hour' => 3600,
        'minute' => 60,
        'second' => 1
    ];
    
    foreach ($periods as $key => $value) {
        if ($difference >= $value) {
            $time = floor($difference / $value);
            return $time . ' ' . $key . ($time > 1 ? 's' : '') . ' ago';
        }
    }
    
    return 'Just now';
}

/**
 * Array get with dot notation
 */
function array_get($array, $key, $default = null) {
    if (isset($array[$key])) {
        return $array[$key];
    }
    
    foreach (explode('.', $key) as $segment) {
        if (!is_array($array) || !array_key_exists($segment, $array)) {
            return $default;
        }
        $array = $array[$segment];
    }
    
    return $array;
}

/**
 * Pluralize word
 */
function pluralize($count, $singular, $plural = null) {
    if ($count == 1) {
        return $singular;
    }
    return $plural ?: $singular . 's';
}

/**
 * JSON response
 */
function json_response($data, $status = 200) {
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

/**
 * Success response
 */
function success($message, $data = []) {
    json_response([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}

/**
 * Error response
 */
function error($message, $status = 400) {
    json_response([
        'success' => false,
        'message' => $message
    ], $status);
}

/**
 * Validate email
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate URL
 */
function is_valid_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Get client IP
 */
function get_client_ip() {
    $ip = '';
    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED'];
    } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

/**
 * Get user agent
 */
function get_user_agent() {
    return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
}

/**
 * Is mobile device
 */
function is_mobile() {
    $userAgent = get_user_agent();
    return preg_match('/mobile|android|iphone|ipad|phone/i', $userAgent);
}

/**
 * Get base URL
 */
function base_url($path = '') {
    return url($path);
}

/**
 * Current URL
 */
function current_url() {
    return $_SERVER['REQUEST_URI'];
}

/**
 * Previous URL
 */
function previous_url() {
    return $_SERVER['HTTP_REFERER'] ?? url('/');
}

/**
 * Upload file helper
 */
function upload_file($file, $folder, $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf']) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($extension, $allowed)) {
        return null;
    }
    
    $uploadDir = BASE_PATH . '/public/uploads/' . $folder . '/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $uploadPath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $filename;
    }
    
    return null;
}

/**
 * Delete file
 */
function delete_file($filename, $folder) {
    $filePath = BASE_PATH . '/public/uploads/' . $folder . '/' . $filename;
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}

/**
 * Check if file exists in uploads
 */
function file_exists_upload($filename, $folder) {
    $filePath = BASE_PATH . '/public/uploads/' . $folder . '/' . $filename;
    return file_exists($filePath);
}

/**
 * Check if value is empty (custom implementation)
 */
function is_empty($value) {
    return empty($value);
}

/**
 * String contains check (custom name to avoid conflict with PHP 8 str_contains)
 */
function string_contains($haystack, $needle) {
    return strpos($haystack, $needle) !== false;
}

/**
 * Get array value safely
 */
function getValue($array, $key, $default = null) {
    return $array[$key] ?? $default;
}

/**
 * Check if array has key
 */
function hasKey($array, $key) {
    return isset($array[$key]);
}

/**
 * Clean string
 */
function clean($string) {
    return trim(strip_tags($string));
}

/**
 * Title case
 */
function title_case($string) {
    return ucwords(strtolower($string));
}

/**
 * Snake case
 */
function snake_case($string) {
    return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $string));
}

/**
 * Camel case
 */
function camel_case($string) {
    return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $string))));
}

/**
 * Check if request is AJAX
 */
function is_ajax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Get request method
 */
function request_method() {
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Check if request is GET
 */
function is_get() {
    return request_method() === 'GET';
}

/**
 * Redirect back
 */
function back() {
    redirect(previous_url());
}

/**
 * Session has
 */
function session_has($key) {
    return isset($_SESSION[$key]);
}

/**
 * Session get
 */
function session_get($key, $default = null) {
    return $_SESSION[$key] ?? $default;
}

/**
 * Session put
 */
function session_put($key, $value) {
    $_SESSION[$key] = $value;
}

/**
 * Session forget
 */
function session_forget($key) {
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

/**
 * Session flash
 */
function session_flash($key, $value) {
    $_SESSION['flash'][$key] = $value;
}

?>