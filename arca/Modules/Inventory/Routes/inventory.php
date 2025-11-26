<?php
// Inventory Routes
$routes['/inventory/item/create'] = 'InventoryController@createItem';
$routes['/inventory/stock/adjust'] = 'InventoryController@adjustStock';
$routes['/inventory/stock/{itemId}'] = 'InventoryController@getStock';
?>
