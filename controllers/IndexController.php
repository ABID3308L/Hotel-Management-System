<?php
require_once __DIR__ . '/PageController.php';

function runIndexController() {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!$requestPath) $requestPath = '/';

    $projectRoot = realpath(__DIR__ . '/..');
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $basePath = '';
    if ($projectRoot !== false && $documentRoot !== false) {
        $projectRoot = str_replace('\\', '/', $projectRoot);
        $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');
        if ($documentRoot !== '' && strpos($projectRoot, $documentRoot . '/') === 0) {
            $basePath = substr($projectRoot, strlen($documentRoot));
        }
    }

    if ($basePath !== '' && ($requestPath === $basePath || strpos($requestPath, $basePath . '/') === 0)) {
        $requestPath = substr($requestPath, strlen($basePath));
    }
    $route = rawurldecode(ltrim($requestPath, '/'));

    // Handle logout before normal page routing.
    if ($route === 'logout.html' || $route === 'logout') {
        require __DIR__ . '/LogoutController.php';
        return;
    }

    if ($route === '' || $route === 'index.php') {
        header('Location: ' . ($basePath !== '' ? $basePath : '') . '/login/index.html');
        exit();
    }
    showPageController($route);
}
?>
