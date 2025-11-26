<?php
namespace App\Modules\HCM\Payroll\Controllers;

use App\Core\Controller;
use App\Modules\HCM\Payroll\Models\PayrollModel;
use App\Core\Response;

class HCM_PayrollController extends Controller {
    private $payrollModel;

    public function __construct() {
        $this->payrollModel = new PayrollModel();
    }

    public function run() {
        $data = json_decode(file_get_contents('php://input'), true);
        $gross_salary = 10000;
        $deductions = 2000;
        $net_salary = $gross_salary - $deductions;
        if ($this->payrollModel->runPayroll($data['employee_id'], $data['pay_period_start'], $data['pay_period_end'], $gross_salary, $deductions, $net_salary)) {
            Response::json(true, "Payroll run successfully");
        } else {
            Response::json(false, "Failed to run payroll", null, 500);
        }
    }
}
?>