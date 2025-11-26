-- Applicants
CREATE TABLE applicants (
    applicant_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    status ENUM('applied', 'interviewing', 'offered', 'hired', 'rejected') DEFAULT 'applied'
);
