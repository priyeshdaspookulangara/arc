-- Customer Master
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20)
);

-- Invoices
CREATE TABLE invoices (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    invoice_date DATE NOT NULL,
    due_date DATE NOT NULL,
    total_amount DECIMAL(18, 2) NOT NULL,
    status ENUM('unpaid', 'paid', 'partially_paid') DEFAULT 'unpaid',
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

-- Receipts
CREATE TABLE receipts (
    receipt_id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT,
    receipt_date DATE NOT NULL,
    amount_received DECIMAL(18, 2) NOT NULL,
    payment_method VARCHAR(50),
    FOREIGN KEY (invoice_id) REFERENCES invoices(invoice_id)
);
