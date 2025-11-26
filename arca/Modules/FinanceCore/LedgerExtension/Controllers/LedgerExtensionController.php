<?php
namespace App\Modules\FinanceCore\LedgerExtension\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\LedgerExtension\Models\LedgerExtensionModel;
use App\Core\Response;

class FinanceCore_LedgerExtensionController extends Controller {
    private $ledgerExtensionModel;

    public function __construct() {
        $this->ledgerExtensionModel = new LedgerExtensionModel();
    }
}
?>