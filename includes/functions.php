
<?php
session_start();

// CSRF Token Generation
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRF Verification
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) &&
           hash_equals($_SESSION['csrf_token'], $token);
}

// Authentication Check
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /mattu-campus-hub/auth/login.php");
        exit();
    }
}

// Role Check
function require_role($allowed_roles) {
    require_login();

    if (!in_array($_SESSION['user_role'], $allowed_roles)) {
        header("Location: /mattu-campus-hub/dashboard/index.php?error=unauthorized");
        exit();
    }
}

// Sanitize Output
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Generate Unique Reference Number
function generate_reference() {
    return 'MU-' . strtoupper(bin2hex(random_bytes(4)));
}
// Language Management
function get_supported_languages() {
    return [
        'en' => 'English',
        'or' => 'Afaan Oromoo',
        'am' => 'አማርኛ',
        'ti' => 'ትግርኛ'
    ];
}

function get_current_language() {
    $languages = get_supported_languages();

    if (isset($_SESSION['user_lang']) &&
        array_key_exists($_SESSION['user_lang'], $languages)) {
        return $_SESSION['user_lang'];
    }

    if (isset($_SESSION['language']) &&
        array_key_exists($_SESSION['language'], $languages)) {
        return $_SESSION['language'];
    }

    return 'en';
}

function set_current_language($language) {
    $languages = get_supported_languages();

    if (array_key_exists($language, $languages)) {
        $_SESSION['language'] = $language;
        $_SESSION['user_lang'] = $language;
    }
}
// Translation Function
function t($key) {
    global $translations;

    $language = get_current_language();

    if (isset($translations[$language][$key])) {
        return $translations[$language][$key];
    }

    // Fallback to English
    return $translations['en'][$key] ?? $key;
}