-- Shifts
CREATE TABLE shifts (
    shift_id INT AUTO_INCREMENT PRIMARY KEY,
    shift_name VARCHAR(100) NOT NULL,
    start_time TIME,
    end_time TIME
);

-- Attendance
CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT,
    attendance_date DATE,
    in_time DATETIME,
    out_time DATETIME,
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
);
