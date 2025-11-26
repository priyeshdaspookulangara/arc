<?php
namespace App\Modules\FinanceCore\AR\Models;

use App\Config\Database;

class ArModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createCustomer($customer_name, $contact_person, $email, $phone) {
        $stmt = $this->conn->prepare("INSERT INTO customers (customer_name, contact_person, email, phone) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $customer_name, $contact_person, $email, $phone);
        return $stmt->execute();
    }

    public function createInvoice($customer_id, $invoice_date, $due_date, $total_amount) {
        $stmt = $this->conn->prepare("INSERT INTO invoices (customer_id, invoice_date, due_date, total_amount) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issd", $customer_id, $invoice_date, $due_date, $total_amount);
        return $stmt->execute();
    }

    public function createReceipt($invoice_id, $receipt_date, $amount_received, $payment_method) {
        $stmt = $this->conn->prepare("INSERT INTO receipts (invoice_id, receipt_date, amount_received, payment_method) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $invoice_id, $receipt_date, $amount_received, $payment_method);
        return $stmt->execute();
    }

    public function getCustomers() {
        $query = "SELECT * FROM customers";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAging() {
        $query = "
            SELECT
                c.customer_name,
                i.invoice_id,
                i.invoice_date,
                i.total_amount,
                DATEDIFF(CURDATE(), i.due_date) as days_overdue
            FROM invoices i
            JOIN customers c ON i.customer_id = c.customer_id
            WHERE i.status = 'unpaid'
        ";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>