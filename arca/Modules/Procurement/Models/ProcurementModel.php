<?php
namespace App\Modules\Procurement\Models;

use App\Config\Database;

class ProcurementModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createPO($supplier_id, $order_date, $total_amount) {
        $stmt = $this->conn->prepare("INSERT INTO purchase_orders (supplier_id, order_date, total_amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $supplier_id, $order_date, $total_amount);
        return $stmt->execute();
    }

    public function getPOs() {
        $query = "SELECT * FROM purchase_orders";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createGRN($po_id, $grn_date) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("INSERT INTO grn (po_id, grn_date) VALUES (?, ?)");
            $stmt->bind_param("is", $po_id, $grn_date);
            $stmt->execute();

            $stmt = $this->conn->prepare("SELECT * FROM purchase_orders WHERE po_id = ?");
            $stmt->bind_param("i", $po_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $po = $result->fetch_assoc();

            $invoice_number = "INV-PO-" . $po_id;
            $invoice_date = $grn_date;
            $due_date = date('Y-m-d', strtotime($grn_date . ' + 30 days'));

            $stmt = $this->conn->prepare("INSERT INTO vendor_invoices (supplier_id, invoice_number, invoice_date, due_date, total_amount) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isssd", $po['supplier_id'], $invoice_number, $invoice_date, $due_date, $po['total_amount']);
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