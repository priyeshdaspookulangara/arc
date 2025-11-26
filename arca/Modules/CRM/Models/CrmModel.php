<?php
namespace App\Modules\CRM\Models;

use App\Config\Database;

class CrmModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createLead($name, $email, $phone) {
        $stmt = $this->conn->prepare("INSERT INTO leads (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        return $stmt->execute();
    }

    public function getLeads() {
        $query = "SELECT * FROM leads";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createCustomerFromLead($lead_id) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("SELECT * FROM leads WHERE lead_id = ?");
            $stmt->bind_param("i", $lead_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $lead = $result->fetch_assoc();

            $stmt = $this->conn->prepare("INSERT INTO customers (customer_name, email, phone) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $lead['name'], $lead['email'], $lead['phone']);
            $stmt->execute();

            $stmt = $this->conn->prepare("UPDATE leads SET status = 'qualified' WHERE lead_id = ?");
            $stmt->bind_param("i", $lead_id);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (\Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
}
?>