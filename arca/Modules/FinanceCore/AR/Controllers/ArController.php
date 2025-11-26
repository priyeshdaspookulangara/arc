<?php
namespace App\Modules\FinanceCore\AR\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\AR\Models\ArModel;
use App\Core\Response;

class FinanceCore_ARController extends Controller {
    private $arModel;

    public function __construct() {
        $this->arModel = new ArModel();
    }

    public function createCustomer() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->arModel->createCustomer($data['customer_name'], $data['contact_person'], $data['email'], $data['phone'])) {
            Response::json(true, "Customer created successfully");
        } else {
            Response::json(false, "Failed to create customer", null, 500);
        }
    }

    public function createInvoice() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->arModel->createInvoice($data['customer_id'], $data['invoice_date'], $data['due_date'], $data['total_amount'])) {
            Response::json(true, "Invoice created successfully");
        } else {
            Response::json(false, "Failed to create invoice", null, 500);
        }
    }

    public function createReceipt() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->arModel->createReceipt($data['invoice_id'], $data['receipt_date'], $data['amount_received'], $data['payment_method'])) {
            Response::json(true, "Receipt created successfully");
        } else {
            Response::json(false, "Failed to create receipt", null, 500);
        }
    }

    public function customers() {
        $customers = $this->arModel->getCustomers();
        Response::json(true, "Customers", $customers);
    }

    public function aging() {
        $aging = $this->arModel->getAging();
        Response::json(true, "AR Aging", $aging);
    }
}
?>