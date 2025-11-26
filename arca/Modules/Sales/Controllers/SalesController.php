<?php
namespace App\Modules\Sales\Controllers;

use App\Core\Controller;
use App\Modules\Sales\Models\SalesModel;
use App\Core\Response;

class SalesController extends Controller {
    private $salesModel;

    public function __construct() {
        $this->salesModel = new SalesModel();
    }

    public function createOrder() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->salesModel->createOrder($data['customer_id'], $data['order_date'], $data['total_amount'])) {
            Response::json(true, "Sales order created successfully");
        } else {
            Response::json(false, "Failed to create sales order", null, 500);
        }
    }

    public function listOrders() {
        $sos = $this->salesModel->getOrders();
        Response::json(true, "Sales orders", $sos);
    }

    public function createInvoice() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->salesModel->createInvoiceFromOrder($data['so_id'])) {
            Response::json(true, "Invoice created successfully");
        } else {
            Response::json(false, "Failed to create invoice", null, 500);
        }
    }
}
?>