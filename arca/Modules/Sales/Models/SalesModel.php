<?php
namespace App\Modules\Sales\Models;

use App\Config\Database;

class SalesModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createOrder($customer_id, $order_date, $total_amount) {
        $stmt = $this->conn->prepare("INSERT INTO sales_orders (customer_id, order_date, total_amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $customer_id, $order_date, $total_amount);
        return $stmt->execute();
    }

    public function getOrders() {
        $query = "SELECT * FROM sales_orders";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createInvoiceFromOrder($so_id) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("SELECT * FROM sales_orders WHERE so_id = ?");
            $stmt->bind_param("i", $so_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $so = $result->fetch_assoc();

            $invoice_date = date('Y-m-d');
            $due_date = date('Y-m-d', strtotime($invoice_date . ' + 30 days'));

            $stmt = $this->conn->prepare("INSERT INTO invoices (customer_id, invoice_date, due_date, total_amount) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issd", $so['customer_id'], $invoice_date, $due_date, $so['total_amount']);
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