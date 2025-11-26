<?php
namespace App\Modules\CRM\Controllers;

use App\Core\Controller;
use App\Modules\CRM\Models\CrmModel;
use App\Core\Response;

class CRMController extends Controller {
    private $crmModel;

    public function __construct() {
        $this->crmModel = new CrmModel();
    }

    public function createLead() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->crmModel->createLead($data['name'], $data['email'], $data['phone'])) {
            Response::json(true, "Lead created successfully");
        } else {
            Response::json(false, "Failed to create lead", null, 500);
        }
    }

    public function leads() {
        $leads = $this->crmModel->getLeads();
        Response::json(true, "Leads", $leads);
    }

    public function createCustomer() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->crmModel->createCustomerFromLead($data['lead_id'])) {
            Response::json(true, "Customer created successfully");
        } else {
            Response::json(false, "Failed to create customer", null, 500);
        }
    }
}
?>