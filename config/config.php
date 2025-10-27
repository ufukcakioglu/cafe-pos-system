<?php
/**
 * Genel Yapılandırma Dosyası
 */

// Site ayarları
define('SITE_NAME', 'Kafe POS Sistemi');
define('SITE_URL', 'http://localhost/cafe-pos-system');
define('CURRENCY', '₺');
define('TIMEZONE', 'Europe/Istanbul');

// Veritabanı ayarları
define('DB_HOST', 'localhost');
define('DB_NAME', 'cafe_pos');
define('DB_USER', 'root');
define('DB_PASS', '');

// Güvenlik ayarları
define('SESSION_TIMEOUT', 3600); // 1 saat
define('ENCRYPTION_KEY', 'your-secret-key-here');

// Sayfalama ayarları
define('ITEMS_PER_PAGE', 20);

// Tarih formatı
date_default_timezone_set(TIMEZONE);

// Hata raporlama (production'da kapatılmalı)
if (defined('DEBUG') && DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>

