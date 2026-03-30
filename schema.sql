CREATE DATABASE IF NOT EXISTS pet_care_db;
USE pet_care_db;

-- 0. Admin Table
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- 1. Owner Table
CREATE TABLE IF NOT EXISTS owners (
    owner_id INT AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    address TEXT
);

-- 2. Pet Table
CREATE TABLE IF NOT EXISTS pets (
    pet_id INT AUTO_INCREMENT PRIMARY KEY,
    pet_name VARCHAR(100) NOT NULL,
    species ENUM('Dog', 'Cat', 'Bird', 'Rabbit', 'Other') NOT NULL,
    breed VARCHAR(100),
    age INT NOT NULL CHECK (age > 0),
    owner_id INT NOT NULL,
    FOREIGN KEY (owner_id) REFERENCES owners(owner_id) ON DELETE CASCADE
);

-- 3. Veterinarian Table
CREATE TABLE IF NOT EXISTS veterinarians (
    vet_id INT AUTO_INCREMENT PRIMARY KEY,
    vet_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100),
    phone VARCHAR(20) NOT NULL
);

-- 4. Vaccination Table
CREATE TABLE IF NOT EXISTS vaccinations (
    vaccine_id INT AUTO_INCREMENT PRIMARY KEY,
    vaccine_name VARCHAR(100) NOT NULL,
    recommended_age INT, -- in months
    cost DECIMAL(10, 2) NOT NULL CHECK (cost > 0)
);

-- 5. Appointment Table
CREATE TABLE IF NOT EXISTS appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    vet_id INT NOT NULL,
    appointment_date DATETIME NOT NULL,
    reason TEXT,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE CASCADE,
    FOREIGN KEY (vet_id) REFERENCES veterinarians(vet_id) ON DELETE CASCADE
);

-- 6. Vaccination_Record Table
CREATE TABLE IF NOT EXISTS vaccination_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    vaccine_id INT NOT NULL,
    vet_id INT NOT NULL,
    vaccination_date DATE NOT NULL,
    next_due_date DATE,
    FOREIGN KEY (pet_id) REFERENCES pets(pet_id) ON DELETE CASCADE,
    FOREIGN KEY (vaccine_id) REFERENCES vaccinations(vaccine_id) ON DELETE CASCADE,
    FOREIGN KEY (vet_id) REFERENCES veterinarians(vet_id) ON DELETE CASCADE,
    CONSTRAINT chk_dates CHECK (next_due_date > vaccination_date)
);

-- VIEWS
CREATE OR REPLACE VIEW pet_owner_view AS
SELECT p.pet_name, p.species, o.owner_name, o.phone
FROM pets p
JOIN owners o ON p.owner_id = o.owner_id;

CREATE OR REPLACE VIEW vaccination_summary_view AS
SELECT p.pet_name, v.vaccine_name, vr.vaccination_date, vr.next_due_date
FROM vaccination_records vr
JOIN pets p ON vr.pet_id = p.pet_id
JOIN vaccinations v ON vr.vaccine_id = v.vaccine_id;

CREATE OR REPLACE VIEW revenue_report_view AS
SELECT v.vaccine_name, SUM(v.cost) as total_revenue
FROM vaccination_records vr
JOIN vaccinations v ON vr.vaccine_id = v.vaccine_id
GROUP BY v.vaccine_name;

-- TRIGGERS
DELIMITER //

-- Trigger 1: Automatically calculate next_due_date (e.g., +1 year)
CREATE TRIGGER before_vaccination_insert
BEFORE INSERT ON vaccination_records
FOR EACH ROW
BEGIN
    IF NEW.next_due_date IS NULL THEN
        SET NEW.next_due_date = DATE_ADD(NEW.vaccination_date, INTERVAL 1 YEAR);
    END IF;
END //

-- Trigger 2: Prevent deletion if vaccination records exist
CREATE TRIGGER before_pet_delete
BEFORE DELETE ON pets
FOR EACH ROW
BEGIN
    DECLARE record_count INT;
    SELECT COUNT(*) INTO record_count FROM vaccination_records WHERE pet_id = OLD.pet_id;
    IF record_count > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot delete pet with vaccination records.';
    END IF;
END //

-- Trigger 3: Update appointment status to "Completed"
CREATE TRIGGER after_vaccination_insert
AFTER INSERT ON vaccination_records
FOR EACH ROW
BEGIN
    UPDATE appointments 
    SET status = 'Completed' 
    WHERE pet_id = NEW.pet_id 
    AND status = 'Scheduled'
    AND DATE(appointment_date) = NEW.vaccination_date;
END //

DELIMITER ;
