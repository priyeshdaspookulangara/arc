-- Items
CREATE TABLE items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    item_code VARCHAR(20) NOT NULL UNIQUE
);

-- Stock
CREATE TABLE stock (
    stock_id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT,
    quantity DECIMAL(18, 2) NOT NULL,
    FOREIGN KEY (item_id) REFERENCES items(item_id)
);
