-- Purchase Orders
CREATE TABLE purchase_orders (
    po_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT,
    order_date DATE,
    total_amount DECIMAL(18, 2),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
);

-- Goods Received Notes (GRN)
CREATE TABLE grn (
    grn_id INT AUTO_INCREMENT PRIMARY KEY,
    po_id INT,
    grn_date DATE,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(po_id)
);
