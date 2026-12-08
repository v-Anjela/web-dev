-- A1: Create the clinic database.
CREATE DATABASE IF NOT EXISTS clinic_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;
USE clinic_db;

-- A2: Patient records.
CREATE TABLE IF NOT EXISTS patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15),
    gender VARCHAR(10),
    date_of_birth DATE,
    registered DATE
);

-- A3: Five fictional patients.
INSERT INTO patients (full_name, phone, gender, date_of_birth, registered) VALUES
    ('Achieng Otieno', '0712345678', 'Female', '1998-04-12', '2026-11-02'),
    ('Brian Wafula', '0723456789', 'Male', '2001-09-30', '2026-11-15'),
    ('Faith Naliaka', '0711111111', 'Female', '1995-02-20', '2026-10-12'),
    ('Peter Wekesa', '0109999999', 'Male', '1989-07-08', '2026-12-01'),
    ('Mary Atieno', '0799999999', 'Female', '2003-05-17', '2026-10-30');

-- A4.1: All columns for all patients (5 rows before A5).
SELECT * FROM patients;

-- A4.2: Names and phone numbers in alphabetical order (5 rows).
SELECT full_name, phone FROM patients ORDER BY full_name ASC;

-- A4.3: Female patients (3 rows).
SELECT * FROM patients WHERE gender = 'Female';

-- A4.4: Patients registered in November 2026 (2 rows).
SELECT * FROM patients
WHERE registered >= '2026-11-01' AND registered < '2026-12-01';

-- A4.5: Names containing "Wa" (1 row).
SELECT * FROM patients WHERE full_name LIKE '%Wa%';

-- A4.6: Total number of patients (5 before A5).
SELECT COUNT(*) AS patient_total FROM patients;

-- A5: Change patient 2's phone, remove patient 5, and verify both.
UPDATE patients SET phone = '0799000111' WHERE patient_id = 2;
DELETE FROM patients WHERE patient_id = 5;
SELECT patient_id, full_name, phone FROM patients WHERE patient_id = 2;
SELECT * FROM patients WHERE patient_id = 5;

-- A7/D1: Staff accounts. Passwords must be password_hash() output.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'staff'
);

-- Optional challenge: visits are retained/restricted while a patient has visits.
CREATE TABLE IF NOT EXISTS visits (
    visit_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    visit_date DATE NOT NULL,
    notes TEXT,
    CONSTRAINT fk_visits_patient
        FOREIGN KEY (patient_id) REFERENCES patients(patient_id)
        ON DELETE RESTRICT ON UPDATE CASCADE
);
