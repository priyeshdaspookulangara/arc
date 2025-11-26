<?php
namespace App\Modules\Inventory\Models;

use App\Config\Database;

class InventoryModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createItem($item_name, $item_code) {
        $stmt = $this->conn->prepare("INSERT INTO items (item_name, item_code) VALUES (?, ?)");
        $stmt->bind_param("ss", $item_name, $item_code);
        return $stmt->execute();
    }

    public function adjustStock($item_id, $quantity) {
        $stmt = $this->conn->prepare("UPDATE stock SET quantity = quantity + ? WHERE item_id = ?");
        $stmt->bind_param("di", $quantity, $item_id);
        return $stmt->execute();
    }

    public function getStock($item_id) {
        $stmt = $this->conn->prepare("SELECT * FROM stock WHERE item_id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>