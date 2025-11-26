<?php
namespace App\Modules\FinanceCore\GL\Models;

use App\Config\Database;

class GlModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function addAccount($account_code, $account_name, $account_type) {
        $stmt = $this->conn->prepare("INSERT INTO chart_of_accounts (account_code, account_name, account_type) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $account_code, $account_name, $account_type);
        return $stmt->execute();
    }

    public function createJournalEntry($entry_date, $description, $details) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("INSERT INTO journal_entries (entry_date, description) VALUES (?, ?)");
            $stmt->bind_param("ss", $entry_date, $description);
            $stmt->execute();
            $entryId = $this->conn->insert_id;

            foreach ($details as $detail) {
                $stmt = $this->conn->prepare("INSERT INTO journal_entry_details (entry_id, account_id, debit, credit) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iidd", $entryId, $detail['account_id'], $detail['debit'], $detail['credit']);
                $stmt->execute();
            }

            $this->conn->commit();
            return true;
        } catch (\Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function getChartOfAccounts() {
        $query = "SELECT * FROM chart_of_accounts";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTrialBalance() {
        $query = "
            SELECT
                ca.account_code,
                ca.account_name,
                SUM(jed.debit) as total_debit,
                SUM(jed.credit) as total_credit
            FROM chart_of_accounts ca
            LEFT JOIN journal_entry_details jed ON ca.account_id = jed.account_id
            GROUP BY ca.account_id
        ";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPnL() {
        $query = "
            SELECT
                ca.account_type,
                SUM(jed.debit) - SUM(jed.credit) as balance
            FROM chart_of_accounts ca
            JOIN journal_entry_details jed ON ca.account_id = jed.account_id
            WHERE ca.account_type IN ('Revenue', 'Expense')
            GROUP BY ca.account_type
        ";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBalanceSheet() {
        $query = "
            SELECT
                ca.account_type,
                SUM(jed.debit) - SUM(jed.credit) as balance
            FROM chart_of_accounts ca
            JOIN journal_entry_details jed ON ca.account_id = jed.account_id
            WHERE ca.account_type IN ('Asset', 'Liability', 'Equity')
            GROUP BY ca.account_type
        ";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>