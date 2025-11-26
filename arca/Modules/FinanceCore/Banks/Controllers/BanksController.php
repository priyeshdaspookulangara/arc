<?php
namespace App\Modules\FinanceCore\Banks\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\Banks\Models\BanksModel;
use App\Core\Response;

class FinanceCore_BanksController extends Controller {
    private $banksModel;

    public function __construct() {
        $this->banksModel = new BanksModel();
    }

    public function accounts() {
        $accounts = $this->banksModel->getBankAccounts();
        Response::json(true, "Bank accounts", $accounts);
    }
}
?>