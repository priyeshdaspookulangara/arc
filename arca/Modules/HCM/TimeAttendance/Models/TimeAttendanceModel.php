<?php
namespace App\Modules\HCM\TimeAttendance\Models;

use App\Config\Database;

class TimeAttendanceModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createShift($shift_name, $start_time, $end_time) {
        $stmt = $this->conn->prepare("INSERT INTO shifts (shift_name, start_time, end_time) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $shift_name, $start_time, $end_time);
        return $stmt->execute();
    }

    public function importAttendance($employee_id, $attendance_date, $in_time, $out_time) {
        $stmt = $this->conn->prepare("INSERT INTO attendance (employee_id, attendance_date, in_time, out_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $employee_id, $attendance_date, $in_time, $out_time);
        return $stmt->execute();
    }
}
?>