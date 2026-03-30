-- ============================================================
-- Pet Care DB - Full Constraint & Trigger Verification Script
-- Adds missing UNIQUE on phone for owners & veterinarians
-- ============================================================

USE pet_care_db;

-- ============================================================
-- 1. Add UNIQUE constraint on owners.phone (if not exists)
-- ============================================================
SET @exists_owners_phone_unique = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA = 'pet_care_db'
      AND TABLE_NAME   = 'owners'
      AND CONSTRAINT_NAME = 'unique_owner_phone'
);

SET @sql = IF(@exists_owners_phone_unique = 0,
    'ALTER TABLE owners ADD CONSTRAINT unique_owner_phone UNIQUE (phone)',
    'SELECT "owners.phone UNIQUE already exists" AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ============================================================
-- 2. Add UNIQUE constraint on veterinarians.phone (if not exists)
-- ============================================================
SET @exists_vet_phone_unique = (
    SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
    WHERE TABLE_SCHEMA = 'pet_care_db'
      AND TABLE_NAME   = 'veterinarians'
      AND CONSTRAINT_NAME = 'unique_vet_phone'
);

SET @sql2 = IF(@exists_vet_phone_unique = 0,
    'ALTER TABLE veterinarians ADD CONSTRAINT unique_vet_phone UNIQUE (phone)',
    'SELECT "veterinarians.phone UNIQUE already exists" AS info'
);
PREPARE stmt2 FROM @sql2;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

-- ============================================================
-- 3. Re-create the trigger (drop first as safety)
-- ============================================================
DROP TRIGGER IF EXISTS set_next_due_date;

CREATE TRIGGER set_next_due_date
BEFORE INSERT ON vaccinations
FOR EACH ROW
BEGIN
    IF NEW.next_due_date IS NULL THEN
        SET NEW.next_due_date = DATE_ADD(NEW.vaccination_date, INTERVAL 1 YEAR);
    END IF;
END;
