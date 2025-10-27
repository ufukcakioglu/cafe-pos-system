<?php
/**
 * Masa Yönetimi Sınıfı
 */
class Table {
    private $conn;
    private $table_name = "tables";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Tüm masaları getir (bölge bilgisi ile)
    public function getAll() {
        $query = "SELECT t.*, a.name as area_name FROM " . $this->table_name . " t 
                  LEFT JOIN areas a ON t.area_id = a.id 
                  WHERE t.is_active = 1 
                  ORDER BY a.name ASC, t.table_number ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Bölgeye göre masaları getir
    public function getByArea($area_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE area_id = :area_id AND is_active = 1 
                  ORDER BY table_number ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':area_id', $area_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ID'ye göre masa getir
    public function getById($id) {
        $query = "SELECT t.*, a.name as area_name FROM " . $this->table_name . " t 
                  LEFT JOIN areas a ON t.area_id = a.id 
                  WHERE t.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Yeni masa oluştur
    public function create($area_id, $table_number, $table_name = '', $capacity = 4) {
        $query = "INSERT INTO " . $this->table_name . " (area_id, table_number, table_name, capacity) 
                  VALUES (:area_id, :table_number, :table_name, :capacity)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':area_id', $area_id);
        $stmt->bindParam(':table_number', $table_number);
        $stmt->bindParam(':table_name', $table_name);
        $stmt->bindParam(':capacity', $capacity);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Masa güncelle
    public function update($id, $area_id, $table_number, $table_name = '', $capacity = 4) {
        $query = "UPDATE " . $this->table_name . " 
                  SET area_id = :area_id, table_number = :table_number, 
                      table_name = :table_name, capacity = :capacity 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':area_id', $area_id);
        $stmt->bindParam(':table_number', $table_number);
        $stmt->bindParam(':table_name', $table_name);
        $stmt->bindParam(':capacity', $capacity);
        
        return $stmt->execute();
    }

    // Masa sil (soft delete)
    public function delete($id) {
        $query = "UPDATE " . $this->table_name . " SET is_active = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Bölge ve masa durumunu getir
    public function getAreasWithTables() {
        $query = "SELECT a.id as area_id, a.name as area_name, 
                         t.id as table_id, t.table_number, t.table_name, t.capacity
                  FROM areas a 
                  LEFT JOIN " . $this->table_name . " t ON a.id = t.area_id AND t.is_active = 1
                  WHERE a.is_active = 1 
                  ORDER BY a.name ASC, t.table_number ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
