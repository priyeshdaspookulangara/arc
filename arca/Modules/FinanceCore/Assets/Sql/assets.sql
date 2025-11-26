-- Fixed Assets
CREATE TABLE fixed_assets (
    asset_id INT AUTO_INCREMENT PRIMARY KEY,
    asset_name VARCHAR(100) NOT NULL,
    asset_code VARCHAR(20) NOT NULL UNIQUE,
    purchase_date DATE NOT NULL,
    purchase_price DECIMAL(18, 2) NOT NULL,
    depreciation_method VARCHAR(50),
    useful_life INT,
    accumulated_depreciation DECIMAL(18, 2) DEFAULT 0.00,
    book_value DECIMAL(18, 2)
);
