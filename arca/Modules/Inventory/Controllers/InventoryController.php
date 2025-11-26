<?php
namespace App\Modules\Inventory\Controllers;

use App\Core\Controller;
use App\Modules\Inventory\Models\InventoryModel;
use App\Core\Response;

class InventoryController extends Controller {
    private $inventoryModel;

    public function __construct() {
        $this->inventoryModel = new InventoryModel();
    }

    public function createItem() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->inventoryModel->createItem($data['item_name'], $data['item_code'])) {
            Response::json(true, "Item created successfully");
        } else {
            Response::json(false, "Failed to create item", null, 500);
        }
    }

    public function adjustStock() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($this->inventoryModel->adjustStock($data['item_id'], $data['quantity'])) {
            Response::json(true, "Stock adjusted successfully");
        } else {
            Response::json(false, "Failed to adjust stock", null, 500);
        }
    }

    public function getStock($itemId) {
        $stock = $this->inventoryModel->getStock($itemId);
        if ($stock) {
            Response::json(true, "Stock found", $stock);
        } else {
            Response::json(false, "Stock not found", null, 404);
        }
    }
}
?>