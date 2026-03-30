-- ============================================================
-- Fix: Pet Delete Trigger
-- ============================================================
USE pet_care_db;

DROP TRIGGER IF EXISTS before_pet_delete;

DELIMITER //
CREATE TRIGGER before_pet_delete
BEFORE DELETE ON pets
FOR EACH ROW
BEGIN
    DECLARE cnt INT DEFAULT 0;
    -- Corrected table name to 'vaccinations'
    SELECT COUNT(*) INTO cnt FROM vaccinations WHERE pet_id = OLD.pet_id;
    
    IF cnt > 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Wait! This pet has vaccination history. You must remove vaccinations before removing the pet record.';
    END IF;
END;
//
DELIMITER ;
