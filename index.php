<?php
// Ana giriş noktası
session_start();

// Hata raporlamayı aç (geliştirme aşamasında)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoloader
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Yapılandırma
require_once 'config/database.php';
require_once 'config/config.php';

// Router basit yönlendirme
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case 'dashboard':
        include 'pages/dashboard.php';
        break;
    case 'orders':
        include 'pages/orders.php';
        break;
    case 'menu':
        include 'pages/menu.php';
        break;
    case 'reports':
        include 'pages/reports.php';
        break;
    case 'areas':
        include 'pages/areas.php';
        break;
    case 'tables':
        include 'pages/tables.php';
        break;
    case 'api':
        include 'api/index.php';
        break;
    default:
        include 'pages/dashboard.php';
        break;
}
?>

