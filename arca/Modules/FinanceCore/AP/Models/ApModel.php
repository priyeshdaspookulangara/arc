<?php
namespace App\Modules\FinanceCore\AP\Models;

use App\Config\Database;

class ApModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createVendor($supplier_name, $contact_person, $email, $phone) {
        $stmt = $this->conn->prepare("INSERT INTO suppliers (supplier_name, contact_person, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $supplier_name, $contact_person, $email, $phone);
        return $stmt->execute();
    }

    public function createInvoice($supplier_id, $invoice_number, $invoice_date, $due_date, $total_amount) {
        $stmt = $this->conn->prepare("INSERT INTO vendor_invoices (supplier_id, invoice_number, invoice_date, due_date, total_amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssd", $supplier_id, $invoice_number, $invoice_date, $due_date, $total_amount);
        return $stmt->execute();
    }

    public function createPayment($invoice_id, $payment_date, $amount_paid, $payment_method) {
        $stmt = $this->conn->prepare("INSERT INTO payments (invoice_id, payment_date, amount_paid, payment_method) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $invoice_id, $payment_date, $amount_paid, $payment_method);
        return $stmt->execute();
    }

    public function getVendors() {
        $query = "SELECT * FROM suppliers";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAging() {
        $query = "
            SELECT
                s.supplier_name,
                vi.invoice_number,
                vi.invoice_date,
                vi.total_amount,
                DATEDIFF(CURDATE(), vi.due_date) as days_overdue
            FROM vendor_invoices vi
            JOIN suppliers s ON vi.supplier_id = s.supplier_id
            WHERE vi.status = 'unpaid'
        ";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>