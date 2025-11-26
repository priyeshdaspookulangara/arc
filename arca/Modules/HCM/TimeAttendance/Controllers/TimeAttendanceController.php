<?php
namespace App\Modules\HCM\TimeAttendance\Controllers;

use App\Core\Controller;
use App\Modules\HCM\TimeAttendance\Models\TimeAttendanceModel;
use App\Core\Response;

class HCM_TimeAttendanceController extends Controller {
    private $timeAttendanceModel;

    public function __construct() {
        $this->timeAttendanceModel = new TimeAttendanceModel();
    }

    public function createShift() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->timeAttendanceModel->createShift($data['shift_name'], $data['start_time'], $data['end_time'])) {
            Response::json(true, "Shift created successfully");
        } else {
            Response::json(false, "Failed to create shift", null, 500);
        }
    }

    public function importAttendance() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->timeAttendanceModel->importAttendance($data['employee_id'], $data['attendance_date'], $data['in_time'], $data['out_time'])) {
            Response::json(true, "Attendance imported successfully");
        } else {
            Response::json(false, "Failed to import attendance", null, 500);
        }
    }
}
?>