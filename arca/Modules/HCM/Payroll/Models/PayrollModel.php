<?php
namespace App\Modules\HCM\Payroll\Models;

use App\Config\Database;

class PayrollModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function runPayroll($employee_id, $pay_period_start, $pay_period_end, $gross_salary, $deductions, $net_salary) {
        $stmt = $this->conn->prepare("INSERT INTO payslips (employee_id, pay_period_start, pay_period_end, gross_salary, deductions, net_salary) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issddd", $employee_id, $pay_period_start, $pay_period_end, $gross_salary, $deductions, $net_salary);
        return $stmt->execute();
    }
}
?>