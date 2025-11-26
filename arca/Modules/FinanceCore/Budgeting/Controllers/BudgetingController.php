<?php
namespace App\Modules\FinanceCore\Budgeting\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\Budgeting\Models\BudgetingModel;
use App\Core\Response;

class FinanceCore_BudgetingController extends Controller {
    private $budgetingModel;

    public function __construct() {
        $this->budgetingModel = new BudgetingModel();
    }

    public function allocate() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->budgetingModel->allocateBudget($data['budget_id'], $data['account_id'], $data['allocated_amount'])) {
            Response::json(true, "Budget allocated successfully");
        } else {
            Response::json(false, "Failed to allocate budget", null, 500);
        }
    }
}
?>