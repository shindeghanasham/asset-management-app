<?php
/**
 * Stock Tally Services Asset Management System
 * Main Entry Point / Front Controller
 *
 * @version 1.0.0
 */

declare(strict_types=1);

// ── Timezone & Error Settings ────────────────────────────────
date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// ── Autoload Core Files ──────────────────────────────────────
define('ROOT_PATH',   dirname(__DIR__));
define('APP_PATH',    ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('CONFIG_PATH', ROOT_PATH . '/config');

require_once CONFIG_PATH . '/config.php';
require_once APP_PATH   . '/helpers/functions.php';
require_once APP_PATH   . '/helpers/Session.php';
require_once APP_PATH   . '/helpers/Database.php';
require_once APP_PATH   . '/helpers/Auth.php';
require_once APP_PATH   . '/helpers/CSRF.php';
require_once APP_PATH   . '/helpers/Captcha.php';

// ── Start Session ────────────────────────────────────────────
Session::start();

// ── Route Request ────────────────────────────────────────────
$page       = sanitize($_GET['page']   ?? 'dashboard');
$action     = sanitize($_GET['action'] ?? 'index');
$id         = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Map page → controller class file
$controllerMap = [
    'auth'        => 'AuthController',
    'dashboard'   => 'DashboardController',
    'devices'     => 'DeviceController',
    'supervisors' => 'SupervisorController',
    'assignments' => 'AssignmentController',
    'reports'     => 'ReportController',
    'profile'     => 'ProfileController',
    'notifications' => 'NotificationController',
    'qr'          => 'QRController',
    'api'         => 'ApiController',
];

$controllerName = $controllerMap[$page] ?? 'DashboardController';
$controllerFile = APP_PATH . '/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    die('Controller not found.');
}

require_once $controllerFile;

// ── Dispatch ─────────────────────────────────────────────────
$controller = new $controllerName();

if (method_exists($controller, $action)) {
    $controller->$action($id);
} else {
    $controller->index($id);
}