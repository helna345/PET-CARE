-- Clear existing data first to avoid duplicates or conflicts
-- (Assuming we want a fresh start for the 'at least 10' request)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE vaccinations;
TRUNCATE TABLE appointments;
TRUNCATE TABLE pets;
TRUNCATE TABLE owners;
TRUNCATE TABLE veterinarians;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Owners (10 records)
INSERT INTO owners (owner_name, phone, email, address, password) VALUES
('Liam Smith', '9895000001', 'liam@example.com', 'Kochi, Kerala', 'client123'),
('Emma Johnson', '9895000002', 'emma@example.com', 'Trivandrum, Kerala', 'client123'),
('Noah Williams', '9895000003', 'noah@example.com', 'Calicut, Kerala', 'client123'),
('Olivia Brown', '9895000004', 'olivia@example.com', 'Kottayam, Kerala', 'client123'),
('James Jones', '9895000005', 'james@example.com', 'Thrissur, Kerala', 'client123'),
('Ava Garcia', '9895000006', 'ava@example.com', 'Palakkad, Kerala', 'client123'),
('William Miller', '9895000007', 'william@example.com', 'Malappuram, Kerala', 'client123'),
('Sophia Davis', '9895000008', 'sophia@example.com', 'Alappuzha, Kerala', 'client123'),
('Benjamin Rodriguez', '9895000009', 'ben@example.com', 'Idukki, Kerala', 'client123'),
('Isabella Martinez', '9895000010', 'isabella@example.com', 'Kannur, Kerala', 'client123');

-- 2. Veterinarians (10 records)
INSERT INTO veterinarians (vet_name, specialization, phone) VALUES
('Dr. Ramesh Nair', 'Surgery', '9447000001'),
('Dr. Priya Menon', 'Dermatology', '9447000002'),
('Dr. Sunil Kumar', 'General Practice', '9447000003'),
('Dr. Deepa Raj', 'Internal Medicine', '9447000004'),
('Dr. Arun Varma', 'Cardiology', '9447000005'),
('Dr. Kavitha Pillai', 'Dentistry', '9447000006'),
('Dr. Manoj George', 'Orthopedics', '9447000007'),
('Dr. Sreeja Thomas', 'Neurology', '9447000008'),
('Dr. Vinod Paul', 'Oncology', '9447000009'),
('Dr. Rekha Simon', 'Emergency Care', '9447000010');

-- Use variables to link records precisely
-- Get the first owner_id (it might not start at 1 due to ID auto-incrementing in the session)
SET @owner_start = (SELECT owner_id FROM owners ORDER BY owner_id ASC LIMIT 1);
SET @vet_start = (SELECT vet_id FROM veterinarians ORDER BY vet_id ASC LIMIT 1);

-- 3. Pets (10 records)
INSERT INTO pets (owner_id, pet_name, species, breed, age) VALUES
(@owner_start, 'Buddy', 'Dog', 'Golden Retriever', 3),
(@owner_start + 1, 'Milo', 'Cat', 'Persian', 2),
(@owner_start + 2, 'Charlie', 'Dog', 'Beagle', 5),
(@owner_start + 3, 'Luna', 'Cat', 'Siamese', 1),
(@owner_start + 4, 'Max', 'Dog', 'Labrador', 4),
(@owner_start + 5, 'Bella', 'Cat', 'Maine Coon', 3),
(@owner_start + 6, 'Rocky', 'Dog', 'Bulldog', 6),
(@owner_start + 7, 'Daisy', 'Bird', 'Parrot', 2),
(@owner_start + 8, 'Cooper', 'Dog', 'Poodle', 4),
(@owner_start + 9, 'Lucy', 'Rabbit', 'Dutch', 1);

-- Get the first pet_id
SET @pet_start = (SELECT pet_id FROM pets ORDER BY pet_id ASC LIMIT 1);

-- 4. Bookings / Appointments (10 records)
INSERT INTO appointments (pet_id, vet_id, appointment_date, reason, status) VALUES
(@pet_start, @vet_start, '2026-04-01 10:00:00', 'Annual Checkup', 'Scheduled'),
(@pet_start + 1, @vet_start + 1, '2026-04-02 11:30:00', 'Skin Allergy', 'Scheduled'),
(@pet_start + 2, @vet_start + 2, '2026-04-03 09:15:00', 'Vaccination', 'Completed'),
(@pet_start + 3, @vet_start + 3, '2026-04-04 14:00:00', 'Dental Cleaning', 'Scheduled'),
(@pet_start + 4, @vet_start + 4, '2026-04-05 10:30:00', 'Heart Worm Test', 'Scheduled'),
(@pet_start + 5, @vet_start + 5, '2026-04-06 16:00:00', 'Eye Irritation', 'Scheduled'),
(@pet_start + 6, @vet_start + 6, '2026-04-07 11:00:00', 'Limping Check', 'Completed'),
(@pet_start + 7, @vet_start + 7, '2026-04-08 09:00:00', 'Beak Trimming', 'Scheduled'),
(@pet_start + 8, @vet_start + 8, '2026-04-09 13:00:00', 'General Consultation', 'Scheduled'),
(@pet_start + 9, @vet_start + 9, '2026-04-10 15:30:00', 'Nail clipping', 'Scheduled');

-- 5. Vaccinations (10 records)
INSERT INTO vaccinations (pet_id, vaccine_name, vaccination_date, next_due_date) VALUES
(@pet_start, 'Rabies', '2026-03-29', '2027-03-29'),
(@pet_start + 1, 'FVRCP', '2026-03-29', '2027-03-29'),
(@pet_start + 2, 'DHPP', '2026-03-29', '2027-03-29'),
(@pet_start + 3, 'FeLV', '2026-03-10', '2027-03-10'),
(@pet_start + 4, 'Bordetella', '2026-03-15', '2027-03-15'),
(@pet_start + 5, 'Rabies', '2026-02-20', '2027-02-20'),
(@pet_start + 6, 'Distemper', '2026-01-05', '2027-01-05'),
(@pet_start + 7, 'Bird Flu Precaution', '2026-03-29', '2027-03-29'),
(@pet_start + 8, 'Parvovirus', '2026-03-29', '2027-03-29'),
(@pet_start + 9, 'RHDV', '2026-03-29', '2027-03-29');
