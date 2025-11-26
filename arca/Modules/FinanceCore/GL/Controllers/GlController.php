<?php
namespace App\Modules\FinanceCore\GL\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\GL\Models\GlModel;
use App\Core\Response;

class FinanceCore_GLController extends Controller {
    private $glModel;

    public function __construct() {
        $this->glModel = new GlModel();
    }

    public function addAccount() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->glModel->addAccount($data['account_code'], $data['account_name'], $data['account_type'])) {
            Response::json(true, "Account added successfully");
        } else {
            Response::json(false, "Failed to add account", null, 500);
        }
    }

    public function journalEntry() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->glModel->createJournalEntry($data['entry_date'], $data['description'], $data['details'])) {
            Response::json(true, "Journal entry created successfully");
        } else {
            Response::json(false, "Failed to create journal entry", null, 500);
        }
    }

    public function chart() {
        $chart = $this->glModel->getChartOfAccounts();
        Response::json(true, "Chart of accounts", $chart);
    }

    public function trialBalance() {
        $trialBalance = $this->glModel->getTrialBalance();
        Response::json(true, "Trial Balance", $trialBalance);
    }

    public function pnl() {
        $pnl = $this->glModel->getPnL();
        Response::json(true, "Profit and Loss", $pnl);
    }

    public function balanceSheet() {
        $balanceSheet = $this->glModel->getBalanceSheet();
        Response::json(true, "Balance Sheet", $balanceSheet);
    }
}
?>