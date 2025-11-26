-- Budgets
CREATE TABLE budgets (
    budget_id INT AUTO_INCREMENT PRIMARY KEY,
    budget_name VARCHAR(100) NOT NULL,
    fiscal_year INT NOT NULL,
    total_amount DECIMAL(18, 2) NOT NULL
);

-- Budget Allocations
CREATE TABLE budget_allocations (
    allocation_id INT AUTO_INCREMENT PRIMARY KEY,
    budget_id INT,
    account_id INT,
    allocated_amount DECIMAL(18, 2) NOT NULL,
    FOREIGN KEY (budget_id) REFERENCES budgets(budget_id),
    FOREIGN KEY (account_id) REFERENCES chart_of_accounts(account_id)
);
