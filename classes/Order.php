<?php
/**
 * Sipariş Yönetimi Sınıfı
 */
class Order {
    private $conn;
    private $table_name = "orders";

    public $id;
    public $table_number;
    public $customer_name;
    public $total_amount;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Yeni sipariş oluştur
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET table_number=:table_number, customer_name=:customer_name, 
                      total_amount=:total_amount, status=:status, created_at=NOW()";

        $stmt = $this->conn->prepare($query);

        $this->table_number = htmlspecialchars(strip_tags($this->table_number));
        $this->customer_name = htmlspecialchars(strip_tags($this->customer_name));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":table_number", $this->table_number);
        $stmt->bindParam(":customer_name", $this->customer_name);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Siparişleri listele
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Tek sipariş getir
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
            $this->table_number = $row['table_number'];
            $this->customer_name = $row['customer_name'];
            $this->total_amount = $row['total_amount'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
        }
    }

    // Sipariş güncelle
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET table_number=:table_number, customer_name=:customer_name, 
                      total_amount=:total_amount, status=:status, updated_at=NOW()
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->table_number = htmlspecialchars(strip_tags($this->table_number));
        $this->customer_name = htmlspecialchars(strip_tags($this->customer_name));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':table_number', $this->table_number);
        $stmt->bindParam(':customer_name', $this->customer_name);
        $stmt->bindParam(':total_amount', $this->total_amount);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Sipariş sil
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Günlük satış raporu
    public function getDailySales($date = null) {
        if (!$date) {
            $date = date('Y-m-d');
        }
        
        $query = "SELECT SUM(total_amount) as total_sales, COUNT(*) as order_count 
                  FROM " . $this->table_name . " 
                  WHERE DATE(created_at) = ? AND status = 'completed'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $date);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

