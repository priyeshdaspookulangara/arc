<?php
namespace App\Modules\HCM\PeopleCore\Controllers;

use App\Core\Controller;
use App\Modules\HCM\PeopleCore\Models\PeopleCoreModel;
use App\Core\Response;

class HCM_PeopleCoreController extends Controller {
    private $peopleCoreModel;

    public function __construct() {
        $this->peopleCoreModel = new PeopleCoreModel();
    }

    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->peopleCoreModel->createEmployee($data['name'], $data['designation'], $data['department'], $data['salary_structure'], $data['join_date'])) {
            Response::json(true, "Employee created successfully");
        } else {
            Response::json(false, "Failed to create employee", null, 500);
        }
    }

    public function list() {
        $employees = $this->peopleCoreModel->getEmployees();
        Response::json(true, "Employees", $employees);
    }

    public function get($id) {
        $employee = $this->peopleCoreModel->getEmployeeById($id);
        if ($employee) {
            Response::json(true, "Employee found", $employee);
        } else {
            Response::json(false, "Employee not found", null, 404);
        }
    }
}
?>