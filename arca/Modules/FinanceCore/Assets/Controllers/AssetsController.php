<?php
namespace App\Modules\FinanceCore\Assets\Controllers;

use App\Core\Controller;
use App\Modules\FinanceCore\Assets\Models\AssetsModel;
use App\Core\Response;

class FinanceCore_AssetsController extends Controller {
    private $assetsModel;

    public function __construct() {
        $this->assetsModel = new AssetsModel();
    }

    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->assetsModel->createAsset($data['asset_name'], $data['asset_code'], $data['purchase_date'], $data['purchase_price'], $data['depreciation_method'], $data['useful_life'])) {
            Response::json(true, "Asset created successfully");
        } else {
            Response::json(false, "Failed to create asset", null, 500);
        }
    }

    public function register() {
        $assets = $this->assetsModel->getAssets();
        Response::json(true, "Asset register", $assets);
    }
}
?>