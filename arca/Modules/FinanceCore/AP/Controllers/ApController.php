<?php
namespace App\Modules\FinanceCore\AP\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\AP\Models\ApModel;
use App\Core\Response;

class FinanceCore_APController extends Controller {
    private $apModel;

    public function __construct() {
        $this->apModel = new ApModel();
    }

    public function createVendor() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->apModel->createVendor($data['supplier_name'], $data['contact_person'], $data['email'], $data['phone'])) {
            Response::json(true, "Vendor created successfully");
        } else {
            Response::json(false, "Failed to create vendor", null, 500);
        }
    }

    public function createInvoice() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->apModel->createInvoice($data['supplier_id'], $data['invoice_number'], $data['invoice_date'], $data['due_date'], $data['total_amount'])) {
            Response::json(true, "Invoice created successfully");
        } else {
            Response::json(false, "Failed to create invoice", null, 500);
        }
    }

    public function createPayment() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->apModel->createPayment($data['invoice_id'], $data['payment_date'], $data['amount_paid'], $data['payment_method'])) {
            Response::json(true, "Payment created successfully");
        } else {
            Response::json(false, "Failed to create payment", null, 500);
        }
    }

    public function vendors() {
        $vendors = $this->apModel->getVendors();
        Response::json(true, "Vendors", $vendors);
    }

    public function aging() {
        $aging = $this->apModel->getAging();
        Response::json(true, "AP Aging", $aging);
    }
}
?>