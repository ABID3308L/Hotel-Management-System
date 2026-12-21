<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Remove all session data.
$_SESSION = array();

// Remove the session cookie from the browser.
if (ini_get('session.use_cookies')) {
    $cookieParams = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookieParams['path'],
        $cookieParams['domain'],
        $cookieParams['secure'],
        $cookieParams['httponly']
    );
}

session_destroy();

// Find the project folder so this works under XAMPP subdirectories too.
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$basePath = rtrim(dirname($scriptName), '/');
header('Location: ' . $basePath . '/login/index.html');
exit();
?>
