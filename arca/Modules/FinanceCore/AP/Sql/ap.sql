-- Supplier Master
CREATE TABLE suppliers (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL,
    contact_person VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20)
);

-- Vendor Invoices
CREATE TABLE vendor_invoices (
    invoice_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT,
    invoice_number VARCHAR(50) NOT NULL,
    invoice_date DATE NOT NULL,
    due_date DATE NOT NULL,
    total_amount DECIMAL(18, 2) NOT NULL,
    status ENUM('unpaid', 'paid', 'partially_paid') DEFAULT 'unpaid',
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
);

-- Payments
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT,
    payment_date DATE NOT NULL,
    amount_paid DECIMAL(18, 2) NOT NULL,
    payment_method VARCHAR(50),
    FOREIGN KEY (invoice_id) REFERENCES vendor_invoices(invoice_id)
);
