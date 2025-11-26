<?php
namespace App\Modules\HCM\PeopleCore\Models;

use App\Config\Database;

class PeopleCoreModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createEmployee($name, $designation, $department, $salary_structure, $join_date) {
        $stmt = $this->conn->prepare("INSERT INTO employees (name, designation, department, salary_structure, join_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssds", $name, $designation, $department, $salary_structure, $join_date);
        return $stmt->execute();
    }

    public function getEmployees() {
        $query = "SELECT * FROM employees";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEmployeeById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM employees WHERE employee_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>