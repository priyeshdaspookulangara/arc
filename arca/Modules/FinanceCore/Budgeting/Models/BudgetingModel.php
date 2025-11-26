<?php
namespace App\Modules\FinanceCore\Budgeting\Models;

use App\Config\Database;

class BudgetingModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function allocateBudget($budget_id, $account_id, $allocated_amount) {
        $stmt = $this->conn->prepare("INSERT INTO budget_allocations (budget_id, account_id, allocated_amount) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $budget_id, $account_id, $allocated_amount);
        return $stmt->execute();
    }
}
?>