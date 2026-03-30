-- ============================================================
-- Pet Care DB - Final Integrity & Trigger Enforcement
-- ============================================================

USE pet_care_db;

-- 1. Cleanup Veterinarians
DELETE v1 FROM veterinarians v1
INNER JOIN veterinarians v2 
WHERE v1.vet_id > v2.vet_id AND v1.phone = v2.phone;

-- 2. Modify columns to NOT NULL where required
ALTER TABLE owners MODIFY owner_name VARCHAR(100) NOT NULL;
ALTER TABLE owners MODIFY phone VARCHAR(20) NOT NULL;
ALTER TABLE owners MODIFY email VARCHAR(100) NOT NULL;

ALTER TABLE pets MODIFY pet_name VARCHAR(100) NOT NULL;
ALTER TABLE pets MODIFY age INT NOT NULL;
ALTER TABLE pets MODIFY owner_id INT NOT NULL;

ALTER TABLE veterinarians MODIFY vet_name VARCHAR(100) NOT NULL;
ALTER TABLE veterinarians MODIFY phone VARCHAR(20) NOT NULL;

ALTER TABLE appointments MODIFY pet_id INT NOT NULL;
ALTER TABLE appointments MODIFY vet_id INT NOT NULL;
ALTER TABLE appointments MODIFY appointment_date DATETIME NOT NULL;

ALTER TABLE vaccinations MODIFY pet_id INT NOT NULL;
ALTER TABLE vaccinations MODIFY vaccine_name VARCHAR(100) NOT NULL;
ALTER TABLE vaccinations MODIFY vaccination_date DATE NOT NULL;

-- 3. Add UNIQUE constraints if missing
-- Owners (Email/Phone)
-- (Try-Catch style using session variables or just run directly if we know they are mostly there)
-- I will use a stored procedure to safely add constraints if they don't exist.

DROP PROCEDURE IF EXISTS AddIntegrityConstraints;
DELIMITER //
CREATE PROCEDURE AddIntegrityConstraints()
BEGIN
    -- unique vet phone
    IF NOT EXISTS (SELECT * FROM information_schema.statistics WHERE table_schema = 'pet_care_db' AND table_name = 'veterinarians' AND index_name = 'unique_vet_phone') THEN
        ALTER TABLE veterinarians ADD CONSTRAINT unique_vet_phone UNIQUE (phone);
    END IF;
    
    -- unique owner phone
    IF NOT EXISTS (SELECT * FROM information_schema.statistics WHERE table_schema = 'pet_care_db' AND table_name = 'owners' AND index_name = 'unique_owner_phone') THEN
        ALTER TABLE owners ADD CONSTRAINT unique_owner_phone UNIQUE (phone);
    END IF;
    
    -- unique owner email (already there usually, but ensuring)
    IF NOT EXISTS (SELECT * FROM information_schema.statistics WHERE table_schema = 'pet_care_db' AND table_name = 'owners' AND index_name = 'email') THEN
        ALTER TABLE owners ADD CONSTRAINT email UNIQUE (email);
    END IF;
END //
DELIMITER ;

CALL AddIntegrityConstraints();
DROP PROCEDURE AddIntegrityConstraints;

-- 4. Trigger for vaccination due date
DROP TRIGGER IF EXISTS set_next_due_date;

DELIMITER //
CREATE TRIGGER set_next_due_date
BEFORE INSERT ON vaccinations
FOR EACH ROW
BEGIN
    IF NEW.next_due_date IS NULL THEN
        SET NEW.next_due_date = DATE_ADD(NEW.vaccination_date, INTERVAL 1 YEAR);
    END IF;
END;
//
DELIMITER ;
