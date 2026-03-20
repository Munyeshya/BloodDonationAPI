CREATE DATABASE IF NOT EXISTS blood_donation_api;
USE blood_donation_api;

DROP TABLE IF EXISTS donors;

CREATE TABLE donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    city VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    last_donation_date DATE NOT NULL
);

INSERT INTO donors (name, blood_type, city, phone, last_donation_date) VALUES
('John Doe', 'O+', 'Kigali', '0788000001', '2025-10-01'),
('Jane Smith', 'A+', 'Huye', '0788000002', '2025-08-15'),
('Eric Paul', 'B+', 'Musanze', '0788000003', '2025-07-10'),
('Alice Uwase', 'AB+', 'Kigali', '0788000004', '2025-11-20'),
('David Nshimiyimana', 'O-', 'Rubavu', '0788000005', '2025-06-05'),
('Grace Keza', 'A-', 'Kigali', '0788000006', '2025-09-01'),
('Samuel Irakoze', 'B-', 'Muhanga', '0788000007', '2025-05-18'),
('Linda Mukamana', 'AB-', 'Huye', '0788000008', '2025-12-01');