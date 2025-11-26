<?php
namespace App\Modules\Procurement\Controllers;

use App\Core\Controller;
use App\Modules\Procurement\Models\ProcurementModel;
use App\Core\Response;

class ProcurementController extends Controller {
    private $procurementModel;

    public function __construct() {
        $this->procurementModel = new ProcurementModel();
    }

    public function createPO() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->procurementModel->createPO($data['supplier_id'], $data['order_date'], $data['total_amount'])) {
            Response::json(true, "Purchase order created successfully");
        } else {
            Response::json(false, "Failed to create purchase order", null, 500);
        }
    }

    public function listPOs() {
        $pos = $this->procurementModel->getPOs();
        Response::json(true, "Purchase orders", $pos);
    }

    public function createGRN() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->procurementModel->createGRN($data['po_id'], $data['grn_date'])) {
            Response::json(true, "GRN created successfully");
        } else {
            Response::json(false, "Failed to create GRN", null, 500);
        }
    }
}
?>