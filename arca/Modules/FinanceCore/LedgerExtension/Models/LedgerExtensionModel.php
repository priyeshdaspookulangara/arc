<?php
namespace App\Modules\FinanceCore\LedgerExtension\Models;

use App\Config\Database;

class LedgerExtensionModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
}
?>