<?php
namespace App\Modules\HCM\Recruitment\Models;

use App\Config\Database;

class RecruitmentModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createApplicant($name, $position) {
        $stmt = $this->conn->prepare("INSERT INTO applicants (name, position) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $position);
        return $stmt->execute();
    }

    public function getApplicants() {
        $query = "SELECT * FROM applicants";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateApplicantStatus($applicant_id, $status) {
        $stmt = $this->conn->prepare("UPDATE applicants SET status = ? WHERE applicant_id = ?");
        $stmt->bind_param("si", $status, $applicant_id);
        return $stmt->execute();
    }
}
?>