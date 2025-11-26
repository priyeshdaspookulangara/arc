<?php
// AP Routes
$routes['/finance/ap/vendor/create'] = 'FinanceCore_APController@createVendor';
$routes['/finance/ap/invoice/create'] = 'FinanceCore_APController@createInvoice';
$routes['/finance/ap/payment/create'] = 'FinanceCore_APController@createPayment';
$routes['/finance/ap/vendors'] = 'FinanceCore_APController@vendors';
$routes['/finance/ap/aging'] = 'FinanceCore_APController@aging';
?>
