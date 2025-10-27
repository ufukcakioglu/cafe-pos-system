<?php
/**
 * Sipariş Öğeleri Yönetimi Sınıfı
 */
class OrderItem {
    private $conn;
    private $table_name = "order_items";

    public $id;
    public $order_id;
    public $menu_item_id;
    public $quantity;
    public $unit_price;
    public $total_price;
    public $notes;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Sipariş öğesi ekle
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET order_id=:order_id, menu_item_id=:menu_item_id, quantity=:quantity, 
                      unit_price=:unit_price, total_price=:total_price, notes=:notes";

        $stmt = $this->conn->prepare($query);

        $this->order_id = htmlspecialchars(strip_tags($this->order_id));
        $this->menu_item_id = htmlspecialchars(strip_tags($this->menu_item_id));
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->unit_price = htmlspecialchars(strip_tags($this->unit_price));
        $this->total_price = htmlspecialchars(strip_tags($this->total_price));
        $this->notes = htmlspecialchars(strip_tags($this->notes));

        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":menu_item_id", $this->menu_item_id);
        $stmt->bindParam(":quantity", $this->quantity);
        $stmt->bindParam(":unit_price", $this->unit_price);
        $stmt->bindParam(":total_price", $this->total_price);
        $stmt->bindParam(":notes", $this->notes);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Sipariş öğelerini getir
    public function getByOrderId($order_id) {
        $query = "SELECT oi.*, mi.name as item_name, mi.description 
                  FROM " . $this->table_name . " oi
                  LEFT JOIN menu_items mi ON oi.menu_item_id = mi.id
                  WHERE oi.order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $order_id);
        $stmt->execute();
        return $stmt;
    }

    // Sipariş öğesi güncelle
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET quantity=:quantity, unit_price=:unit_price, 
                      total_price=:total_price, notes=:notes
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->unit_price = htmlspecialchars(strip_tags($this->unit_price));
        $this->total_price = htmlspecialchars(strip_tags($this->total_price));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':unit_price', $this->unit_price);
        $stmt->bindParam(':total_price', $this->total_price);
        $stmt->bindParam(':notes', $this->notes);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Sipariş öğesi sil
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Sipariş toplamını hesapla
    public function calculateOrderTotal($order_id) {
        $query = "SELECT SUM(total_price) as total FROM " . $this->table_name . " WHERE order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $order_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }
}
?>

