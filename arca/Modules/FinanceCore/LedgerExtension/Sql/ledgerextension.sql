-- MIS Segments
CREATE TABLE mis_segments (
    segment_id INT AUTO_INCREMENT PRIMARY KEY,
    segment_name VARCHAR(100) NOT NULL,
    segment_type VARCHAR(50) NOT NULL
);

-- Allocations
CREATE TABLE allocations (
    allocation_id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255),
    allocation_date DATE NOT NULL
);
