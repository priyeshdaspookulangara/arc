<?php
// AR Routes
$routes['/finance/ar/customer/create'] = 'FinanceCore_ARController@createCustomer';
$routes['/finance/ar/invoice/create'] = 'FinanceCore_ARController@createInvoice';
$routes['/finance/ar/receipt/create'] = 'FinanceCore_ARController@createReceipt';
$routes['/finance/ar/customers'] = 'FinanceCore_ARController@customers';
$routes['/finance/ar/aging'] = 'FinanceCore_ARController@aging';
?>
