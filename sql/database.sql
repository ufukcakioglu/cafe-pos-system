-- Kafe POS Sistemi Veritabanı Şeması
-- Veritabanı oluştur
CREATE DATABASE IF NOT EXISTS cafe_pos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafe_pos;

-- Menü öğeleri tablosu
CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(500),
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Siparişler tablosu
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number VARCHAR(10),
    customer_name VARCHAR(255),
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('pending', 'preparing', 'ready', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sipariş öğeleri tablosu
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
);

-- Kullanıcılar tablosu (opsiyonel - güvenlik için)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Örnek menü verileri
INSERT INTO menu_items (name, description, price, category) VALUES
('Türk Kahvesi', 'Geleneksel Türk kahvesi', 15.00, 'İçecekler'),
('Çay', 'Demli çay', 8.00, 'İçecekler'),
('Latte', 'Sütlü kahve', 25.00, 'İçecekler'),
('Cappuccino', 'Köpüklü kahve', 22.00, 'İçecekler'),
('Espresso', 'Koyu kahve', 18.00, 'İçecekler'),
('Sıcak Çikolata', 'Sıcak çikolata', 20.00, 'İçecekler'),

('Simit', 'Taze simit', 12.00, 'Kahvaltı'),
('Poğaça', 'Peynirli poğaça', 15.00, 'Kahvaltı'),
('Kruvasan', 'Tereyağlı kruvasan', 18.00, 'Kahvaltı'),
('Tost', 'Kaşarlı tost', 25.00, 'Kahvaltı'),
('Omlet', '3 yumurtalı omlet', 30.00, 'Kahvaltı'),

('Hamburger', 'Etli hamburger', 45.00, 'Ana Yemekler'),
('Pizza Margherita', 'Domates ve mozzarella', 55.00, 'Ana Yemekler'),
('Mantı', 'Ev yapımı mantı', 40.00, 'Ana Yemekler'),
('Döner', 'Tavuk döner', 35.00, 'Ana Yemekler'),
('Lahmacun', 'İnce hamur lahmacun', 20.00, 'Ana Yemekler'),

('Baklava', 'Antep fıstıklı baklava', 25.00, 'Tatlılar'),
('Künefe', 'Peynirli künefe', 30.00, 'Tatlılar'),
('Tiramisu', 'İtalyan tatlısı', 28.00, 'Tatlılar'),
('Cheesecake', 'New York cheesecake', 32.00, 'Tatlılar'),
('Profiterol', 'Çikolata soslu profiterol', 26.00, 'Tatlılar');

-- Örnek kullanıcı
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sistem Yöneticisi', 'admin'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Personel', 'staff');

-- İndeksler
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_created_at ON orders(created_at);
CREATE INDEX idx_order_items_order_id ON order_items(order_id);
CREATE INDEX idx_menu_items_category ON menu_items(category);
CREATE INDEX idx_menu_items_available ON menu_items(is_available);

