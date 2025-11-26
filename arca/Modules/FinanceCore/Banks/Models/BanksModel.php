<?php
namespace App\Modules\FinanceCore\Banks\Models;

use App\Config\Database;

class BanksModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getBankAccounts() {
        $query = "SELECT * FROM bank_accounts";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>