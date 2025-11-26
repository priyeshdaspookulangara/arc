-- Chart of Accounts
CREATE TABLE chart_of_accounts (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    account_code VARCHAR(20) NOT NULL UNIQUE,
    account_name VARCHAR(100) NOT NULL,
    account_type ENUM('Asset', 'Liability', 'Equity', 'Revenue', 'Expense') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE
);

-- Journal Entries
CREATE TABLE journal_entries (
    entry_id INT AUTO_INCREMENT PRIMARY KEY,
    entry_date DATE NOT NULL,
    description VARCHAR(255)
);

-- Journal Entry Details
CREATE TABLE journal_entry_details (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    entry_id INT,
    account_id INT,
    debit DECIMAL(18, 2) DEFAULT 0.00,
    credit DECIMAL(18, 2) DEFAULT 0.00,
    FOREIGN KEY (entry_id) REFERENCES journal_entries(entry_id),
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(account_id)
);
