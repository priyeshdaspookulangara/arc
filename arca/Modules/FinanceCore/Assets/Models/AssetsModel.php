<?php
namespace App\Modules\FinanceCore\Assets\Models;

use App\Config\Database;

class AssetsModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createAsset($asset_name, $asset_code, $purchase_date, $purchase_price, $depreciation_method, $useful_life) {
        $book_value = $purchase_price;
        $stmt = $this->conn->prepare("INSERT INTO fixed_assets (asset_name, asset_code, purchase_date, purchase_price, depreciation_method, useful_life, book_value) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdsid", $asset_name, $asset_code, $purchase_date, $purchase_price, $depreciation_method, $useful_life, $book_value);
        return $stmt->execute();
    }

    public function getAssets() {
        $query = "SELECT * FROM fixed_assets";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>