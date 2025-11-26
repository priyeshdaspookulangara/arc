-- Bank Accounts
CREATE TABLE bank_accounts (
    account_id INT AUTO_INCREMENT PRIMARY KEY,
    account_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    bank_name VARCHAR(100) NOT NULL,
    branch_name VARCHAR(100)
);

-- Bank Transactions
CREATE TABLE bank_transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT,
    transaction_date DATE NOT NULL,
    description VARCHAR(255),
    debit DECIMAL(18, 2) DEFAULT 0.00,
    credit DECIMAL(18, 2) DEFAULT 0.00,
    FOREIGN KEY (account_id) REFERENCES bank_accounts(account_id)
);
