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

// Sayfa başlıkları
$page_titles = [
    'dashboard' => 'Dashboard - Kafe POS',
    'orders' => 'Siparişler - Kafe POS',
    'menu' => 'Menü - Kafe POS',
    'reports' => 'Raporlar - Kafe POS',
    'areas' => 'Alanlar - Kafe POS',
    'tables' => 'Masalar - Kafe POS'
];

$page_title = $page_titles[$page] ?? 'Kafe POS Sistemi';

// API istekleri için ayrı işlem
if ($page === 'api') {
    include 'api/index.php';
    exit;
}

// İçerik yakalama
ob_start();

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
    default:
        include 'pages/dashboard.php';
        break;
}

$content = ob_get_clean();

// Layout'u dahil et
include 'includes/layout.php';
?>

