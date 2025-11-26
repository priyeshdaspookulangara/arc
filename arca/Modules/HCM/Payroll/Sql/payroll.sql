-- Payslips
CREATE TABLE payslips (
    payslip_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    pay_period_start DATE,
    pay_period_end DATE,
    gross_salary DECIMAL(18, 2),
    deductions DECIMAL(18, 2),
    net_salary DECIMAL(18, 2),
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
);
