<?php
/**
 * API Endpoint - Kafe POS Sistemi
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Hata raporlamayı aç
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sınıfları yükle
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../classes/Order.php';
require_once '../classes/Menu.php';
require_once '../classes/OrderItem.php';
require_once '../classes/Area.php';
require_once '../classes/Table.php';

// Veritabanı bağlantısı
$database = new Database();
$db = $database->getConnection();

// API yanıtı için yardımcı fonksiyon
function sendResponse($success, $data = null, $message = '') {
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ]);
    exit;
}

// HTTP metodu
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'get_menu_items':
            $menu = new Menu($db);
            $stmt = $menu->read();
            $menu_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse(true, $menu_items);
            break;

        case 'get_categories':
            $menu = new Menu($db);
            $stmt = $menu->getCategories();
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse(true, $categories);
            break;

        case 'create_order':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['table_id']) || !isset($input['items'])) {
                sendResponse(false, null, 'Eksik veri');
            }
            
            $order = new Order($db);
            $order->table_number = $input['table_id']; // table_id'yi table_number olarak kullan
            $order->customer_name = $input['customer_name'] ?? '';
            $order->status = 'pending';
            
            // Toplam tutarı hesapla
            $total = 0;
            foreach ($input['items'] as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            $order->total_amount = $total;
            
            $order_id = $order->create();
            
            if ($order_id) {
                // Sipariş öğelerini ekle
                $orderItem = new OrderItem($db);
                foreach ($input['items'] as $item) {
                    $orderItem->order_id = $order_id;
                    $orderItem->menu_item_id = $item['id']; // Frontend'den gelen id'yi kullan
                    $orderItem->quantity = $item['quantity'];
                    $orderItem->unit_price = $item['price'];
                    $orderItem->total_price = $item['price'] * $item['quantity'];
                    $orderItem->notes = $item['notes'] ?? '';
                    $orderItem->create();
                }
                
                sendResponse(true, ['order_id' => $order_id], 'Sipariş oluşturuldu');
            } else {
                sendResponse(false, null, 'Sipariş oluşturulamadı');
            }
            break;

        case 'get_orders':
            $order = new Order($db);
            $stmt = $order->read();
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse(true, $orders);
            break;

        case 'get_recent_orders':
            $order = new Order($db);
            $stmt = $order->read();
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Son 10 siparişi al
            $recent_orders = array_slice($orders, 0, 10);
            sendResponse(true, $recent_orders);
            break;

        case 'update_order_status':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['order_id']) || !isset($input['status'])) {
                sendResponse(false, null, 'Eksik veri');
            }
            
            $order = new Order($db);
            $order->id = $input['order_id'];
            $order->readOne();
            $order->status = $input['status'];
            
            if ($order->update()) {
                sendResponse(true, null, 'Durum güncellendi');
            } else {
                sendResponse(false, null, 'Durum güncellenemedi');
            }
            break;

        case 'get_dashboard_stats':
            $order = new Order($db);
            $today_stats = $order->getDailySales();
            
            // Bekleyen ve hazırlanan sipariş sayıları
            $pending_query = "SELECT COUNT(*) as count FROM orders WHERE status IN ('pending', 'preparing')";
            $stmt = $db->prepare($pending_query);
            $stmt->execute();
            $pending_orders = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            $preparing_query = "SELECT COUNT(*) as count FROM orders WHERE status = 'preparing'";
            $stmt = $db->prepare($preparing_query);
            $stmt->execute();
            $preparing_orders = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            
            $stats = [
                'daily_sales' => $today_stats['total_sales'] ?? 0,
                'daily_orders' => $today_stats['order_count'] ?? 0,
                'pending_orders' => $pending_orders,
                'preparing_orders' => $preparing_orders
            ];
            
            sendResponse(true, $stats);
            break;

        case 'get_order_details':
            $order_id = $_GET['order_id'] ?? '';
            if (!$order_id) {
                sendResponse(false, null, 'Sipariş ID gerekli');
            }
            
            $orderItem = new OrderItem($db);
            $stmt = $orderItem->getByOrderId($order_id);
            $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse(true, $order_items);
            break;

        case 'get_menu_item':
            $id = $_GET['id'] ?? '';
            if (!$id) {
                sendResponse(false, null, 'Menü ID gerekli');
            }
            
            $menu = new Menu($db);
            $menu->id = $id;
            $menu->readOne();
            
            if ($menu->name) {
                sendResponse(true, [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'description' => $menu->description,
                    'price' => $menu->price,
                    'category' => $menu->category,
                    'image' => $menu->image,
                    'is_available' => $menu->is_available
                ]);
            } else {
                sendResponse(false, null, 'Menü öğesi bulunamadı');
            }
            break;

        case 'create_menu_item':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['name']) || !isset($input['price'])) {
                sendResponse(false, null, 'Eksik veri');
            }
            
            $menu = new Menu($db);
            $menu->name = $input['name'];
            $menu->description = $input['description'] ?? '';
            $menu->price = $input['price'];
            $menu->category = $input['category'];
            $menu->image = $input['image'] ?? '';
            $menu->is_available = $input['is_available'] ?? 1;
            
            $menu_id = $menu->create();
            
            if ($menu_id) {
                sendResponse(true, ['menu_id' => $menu_id], 'Menü öğesi oluşturuldu');
            } else {
                sendResponse(false, null, 'Menü öğesi oluşturulamadı');
            }
            break;

        case 'update_menu_item':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                sendResponse(false, null, 'Eksik veri');
            }
            
            $menu = new Menu($db);
            $menu->id = $input['id'];
            $menu->name = $input['name'];
            $menu->description = $input['description'] ?? '';
            $menu->price = $input['price'];
            $menu->category = $input['category'];
            $menu->image = $input['image'] ?? '';
            $menu->is_available = $input['is_available'] ?? 1;
            
            if ($menu->update()) {
                sendResponse(true, null, 'Menü öğesi güncellendi');
            } else {
                sendResponse(false, null, 'Menü öğesi güncellenemedi');
            }
            break;

        case 'delete_menu_item':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input || !isset($input['id'])) {
                sendResponse(false, null, 'Eksik veri');
            }
            
            $menu = new Menu($db);
            $menu->id = $input['id'];
            
            if ($menu->delete()) {
                sendResponse(true, null, 'Menü öğesi silindi');
            } else {
                sendResponse(false, null, 'Menü öğesi silinemedi');
            }
            break;

        case 'get_summary_stats':
            // Toplam satış
            $total_sales_query = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'";
            $stmt = $db->prepare($total_sales_query);
            $stmt->execute();
            $total_sales = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            
            // Toplam sipariş sayısı
            $total_orders_query = "SELECT COUNT(*) as count FROM orders WHERE status = 'completed'";
            $stmt = $db->prepare($total_orders_query);
            $stmt->execute();
            $total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            // Ortalama sipariş tutarı
            $avg_order = $total_orders > 0 ? $total_sales / $total_orders : 0;
            
            // En popüler ürün
            $popular_query = "SELECT mi.name, SUM(oi.quantity) as total_qty 
                             FROM order_items oi 
                             JOIN menu_items mi ON oi.menu_item_id = mi.id 
                             JOIN orders o ON oi.order_id = o.id 
                             WHERE o.status = 'completed' 
                             GROUP BY mi.id 
                             ORDER BY total_qty DESC 
                             LIMIT 1";
            $stmt = $db->prepare($popular_query);
            $stmt->execute();
            $popular_item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $stats = [
                'total_sales' => number_format($total_sales, 2),
                'total_orders' => $total_orders,
                'avg_order' => number_format($avg_order, 2),
                'popular_item' => $popular_item['name'] ?? '-'
            ];
            
            sendResponse(true, $stats);
            break;

        case 'get_category_sales':
            $query = "SELECT mi.category, SUM(oi.quantity) as total_quantity, 
                             SUM(oi.total_price) as total_amount, 
                             AVG(oi.unit_price) as avg_price
                      FROM order_items oi 
                      JOIN menu_items mi ON oi.menu_item_id = mi.id 
                      JOIN orders o ON oi.order_id = o.id 
                      WHERE o.status = 'completed' 
                      GROUP BY mi.category 
                      ORDER BY total_amount DESC";
            
            $stmt = $db->prepare($query);
            $stmt->execute();
            $category_sales = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            sendResponse(true, $category_sales);
            break;

        case 'get_popular_items':
            $query = "SELECT mi.name, mi.category, SUM(oi.quantity) as total_quantity, 
                             SUM(oi.total_price) as total_amount
                      FROM order_items oi 
                      JOIN menu_items mi ON oi.menu_item_id = mi.id 
                      JOIN orders o ON oi.order_id = o.id 
                      WHERE o.status = 'completed' 
                      GROUP BY mi.id 
                      ORDER BY total_quantity DESC 
                      LIMIT 10";
            
            $stmt = $db->prepare($query);
            $stmt->execute();
            $popular_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            sendResponse(true, $popular_items);
            break;

        // Bölge işlemleri
        case 'get_areas':
            $area = new Area($db);
            $areas = $area->getAll();
            sendResponse(true, $areas);
            break;

        case 'create_area':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $area = new Area($db);
            $result = $area->create($data['name'], $data['description'] ?? '');
            if ($result) {
                sendResponse(true, ['id' => $result], 'Bölge başarıyla oluşturuldu');
            } else {
                sendResponse(false, null, 'Bölge oluşturulamadı');
            }
            break;

        case 'update_area':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $area = new Area($db);
            $result = $area->update($data['id'], $data['name'], $data['description'] ?? '');
            if ($result) {
                sendResponse(true, null, 'Bölge başarıyla güncellendi');
            } else {
                sendResponse(false, null, 'Bölge güncellenemedi');
            }
            break;

        case 'delete_area':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $area = new Area($db);
            $result = $area->delete($data['id']);
            if ($result) {
                sendResponse(true, null, 'Bölge başarıyla silindi');
            } else {
                sendResponse(false, null, 'Bölge silinemedi');
            }
            break;

        // Masa işlemleri
        case 'get_tables':
            $table = new Table($db);
            $tables = $table->getAll();
            sendResponse(true, $tables);
            break;

        case 'get_tables_by_area':
            $area_id = $_GET['area_id'] ?? '';
            if (empty($area_id)) {
                sendResponse(false, null, 'Bölge ID gerekli');
            }
            $table = new Table($db);
            $tables = $table->getByArea($area_id);
            sendResponse(true, $tables);
            break;

        case 'get_areas_with_tables':
            $table = new Table($db);
            $areas_with_tables = $table->getAreasWithTables();
            sendResponse(true, $areas_with_tables);
            break;

        case 'create_table':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $table = new Table($db);
            $result = $table->create($data['area_id'], $data['table_number'], $data['table_name'] ?? '', $data['capacity'] ?? 4);
            if ($result) {
                sendResponse(true, ['id' => $result], 'Masa başarıyla oluşturuldu');
            } else {
                sendResponse(false, null, 'Masa oluşturulamadı');
            }
            break;

        case 'update_table':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $table = new Table($db);
            $result = $table->update($data['id'], $data['area_id'], $data['table_number'], $data['table_name'] ?? '', $data['capacity'] ?? 4);
            if ($result) {
                sendResponse(true, null, 'Masa başarıyla güncellendi');
            } else {
                sendResponse(false, null, 'Masa güncellenemedi');
            }
            break;

        case 'delete_table':
            if ($method !== 'POST') {
                sendResponse(false, null, 'Sadece POST metodu kabul edilir');
            }
            $data = json_decode(file_get_contents('php://input'), true);
            $table = new Table($db);
            $result = $table->delete($data['id']);
            if ($result) {
                sendResponse(true, null, 'Masa başarıyla silindi');
            } else {
                sendResponse(false, null, 'Masa silinemedi');
            }
            break;

        default:
            sendResponse(false, null, 'Geçersiz işlem');
            break;
    }
} catch (Exception $e) {
    sendResponse(false, null, 'Sunucu hatası: ' . $e->getMessage());
}
?>
