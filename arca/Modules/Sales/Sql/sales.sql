-- Sales Orders
CREATE TABLE sales_orders (
    so_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_date DATE,
    total_amount DECIMAL(18, 2),
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);
