-- Reproducible clinic_db schema/data export for phpMyAdmin import.
-- The optional visits table restricts deletion of patients with visit records.
CREATE DATABASE IF NOT EXISTS clinic_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE clinic_db;

CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    gender VARCHAR(10),
    date_of_birth DATE,
    registered DATE
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'staff'
);

CREATE TABLE IF NOT EXISTS visits (
    visit_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    visit_date DATE NOT NULL,
    notes TEXT,
    CONSTRAINT fk_visits_patient
        FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO patients (full_name, phone, gender, date_of_birth, registered) VALUES
    ('Achieng Otieno', '0712345678', 'Female', '1998-04-12', '2026-11-02'),
    ('Brian Wafula', '0723456789', 'Male', '2001-09-30', '2026-11-15'),
    ('Faith Naliaka', '0711111111', 'Female', '1995-02-20', '2026-10-12'),
    ('Peter Wekesa', '0109999999', 'Male', '1989-07-08', '2026-12-01'),
    ('Mary Atieno', '0799999999', 'Female', '2003-05-17', '2026-10-30');
