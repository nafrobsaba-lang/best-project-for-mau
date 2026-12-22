
<?php
require_once '../includes/functions.php';

// Preserve the selected language before clearing the session
$selectedLanguage = get_current_language();

// Clear all session data
$_SESSION = [];

// Restore the selected language
$_SESSION['language'] = $selectedLanguage;
$_SESSION['user_lang'] = $selectedLanguage;

// Destroy the current session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// End the old session
session_destroy();

// Start a new session with the selected language
session_start();
$_SESSION['language'] = $selectedLanguage;
$_SESSION['user_lang'] = $selectedLanguage;

// Redirect to homepage
header('Location: ../index.php');
exit();
