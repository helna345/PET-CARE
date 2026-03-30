-- ============================================================
-- Pet Care System - Pets, Appointments, Vaccinations Seed
-- Uses dynamic owner/vet IDs from existing DB
-- ============================================================

USE pet_care_db;

-- ============================================================
-- ADMINS
-- ============================================================
INSERT IGNORE INTO admins (username, password) VALUES ('admin', 'admin123');

-- ============================================================
-- PETS (50 records - using existing owner_ids dynamically)
-- ============================================================
SET @o1  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 0);
SET @o2  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 1);
SET @o3  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 2);
SET @o4  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 3);
SET @o5  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 4);
SET @o6  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 5);
SET @o7  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 6);
SET @o8  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 7);
SET @o9  = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 8);
SET @o10 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 9);
SET @o11 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 10);
SET @o12 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 11);
SET @o13 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 12);
SET @o14 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 13);
SET @o15 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 14);
SET @o16 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 15);
SET @o17 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 16);
SET @o18 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 17);
SET @o19 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 18);
SET @o20 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 19);
SET @o21 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 20);
SET @o22 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 21);
SET @o23 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 22);
SET @o24 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 23);
SET @o25 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 24);
SET @o26 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 25);
SET @o27 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 26);
SET @o28 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 27);
SET @o29 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 28);
SET @o30 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 29);
SET @o31 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 30);
SET @o32 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 31);
SET @o33 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 32);
SET @o34 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 33);
SET @o35 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 34);
SET @o36 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 35);
SET @o37 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 36);
SET @o38 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 37);
SET @o39 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 38);
SET @o40 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 39);
SET @o41 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 40);
SET @o42 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 41);
SET @o43 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 42);
SET @o44 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 43);
SET @o45 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 44);
SET @o46 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 45);
SET @o47 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 46);
SET @o48 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 47);
SET @o49 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 48);
SET @o50 = (SELECT owner_id FROM owners ORDER BY owner_id LIMIT 1 OFFSET 49);

INSERT INTO pets (owner_id, pet_name, age) VALUES
(@o1,'Bruno',3),  (@o2,'Bella',2),   (@o3,'Charlie',4), (@o4,'Luna',1),   (@o5,'Max',5),
(@o6,'Molly',3),  (@o7,'Buddy',2),   (@o8,'Daisy',6),   (@o9,'Rocky',4),  (@o10,'Lola',1),
(@o11,'Leo',7),   (@o12,'Zoe',2),    (@o13,'Cooper',3),  (@o14,'Chloe',5), (@o15,'Duke',2),
(@o16,'Lily',4),  (@o17,'Jack',1),   (@o18,'Lucy',3),    (@o19,'Bear',6),  (@o20,'Sadie',2),
(@o21,'Toby',4),  (@o22,'Maggie',3), (@o23,'Tucker',1),  (@o24,'Sophie',5),(@o25,'Zeus',2),
(@o26,'Roxy',7),  (@o27,'Oliver',3), (@o28,'Coco',4),    (@o29,'Buster',1),(@o30,'Gracie',2),
(@o31,'Murphy',5),(@o32,'Pepper',3), (@o33,'Sam',4),     (@o34,'Ruby',6),  (@o35,'Harley',2),
(@o36,'Lulu',1),  (@o37,'Oscar',3),  (@o38,'Nala',4),    (@o39,'Gus',5),   (@o40,'Ellie',2),
(@o41,'Milo',7),  (@o42,'Stella',3), (@o43,'Archie',1),  (@o44,'Rosie',4), (@o45,'Finn',2),
(@o46,'Penny',5), (@o47,'Louie',3),  (@o48,'Willow',6),  (@o49,'Bandit',4),(@o50,'Ivy',2);

-- ============================================================
-- VETERINARIANS (50 records)
-- ============================================================
INSERT IGNORE INTO veterinarians (vet_name, specialization, phone) VALUES
('Dr. Kavya Nair',       'General Practice',      '9000100001'),
('Dr. Arjun Menon',      'Surgery',               '9000100002'),
('Dr. Preethi Rajan',    'Dermatology',           '9000100003'),
('Dr. Suresh Babu',      'Orthopedics',           '9000100004'),
('Dr. Meena Krishnan',   'Internal Medicine',     '9000100005'),
('Dr. Rahul Varma',      'Ophthalmology',         '9000100006'),
('Dr. Divya Thomas',     'Dentistry',             '9000100007'),
('Dr. Ajay Pillai',      'Cardiology',            '9000100008'),
('Dr. Nisha George',     'Neurology',             '9000100009'),
('Dr. Vinod Paul',       'Oncology',              '9000100010'),
('Dr. Sreeja Mohan',     'Reproduction',          '9000100011'),
('Dr. Arun Jacob',       'Nutrition',             '9000100012'),
('Dr. Bindhu Raj',       'Exotic Animals',        '9000100013'),
('Dr. Deepak Nambiar',   'Radiology',             '9000100014'),
('Dr. Rekha Simon',      'Emergency Care',        '9000100015'),
('Dr. Jose Kurien',      'Anesthesiology',        '9000100016'),
('Dr. Suma Varghese',    'Pathology',             '9000100017'),
('Dr. Manoj Kumar',      'Parasitology',          '9000100018'),
('Dr. Asha Prakash',     'Microbiology',          '9000100019'),
('Dr. Sanjay Thampi',    'Avian Medicine',        '9000100020'),
('Dr. Lekha Gopinath',   'Feline Medicine',       '9000100021'),
('Dr. Rajan Subramaniam','Canine Medicine',       '9000100022'),
('Dr. Leena Mathew',     'Aquatic Animals',       '9000100023'),
('Dr. Biju Antony',      'Wildlife Medicine',     '9000100024'),
('Dr. Shoba Nair',       'Preventive Medicine',   '9000100025'),
('Dr. Unni Krishnan',    'Rehabilitation',        '9000100026'),
('Dr. Fathima Sulthana', 'Behavior Medicine',     '9000100027'),
('Dr. Roy George',       'Critical Care',         '9000100028'),
('Dr. Sheeba Philip',    'Toxicology',            '9000100029'),
('Dr. Anoop Menon',      'Endocrinology',         '9000100030'),
('Dr. Smitha Das',       'Immunology',            '9000100031'),
('Dr. Gopakumar P',      'Hematology',            '9000100032'),
('Dr. Veena Sasi',       'Clinical Pathology',    '9000100033'),
('Dr. Nandakumar S',     'Animal Welfare',        '9000100034'),
('Dr. Jisha Mohan',      'Diagnostic Imaging',    '9000100035'),
('Dr. Prasanna K',       'Zoological Medicine',   '9000100036'),
('Dr. Rajeev Pillai',    'Small Animal Medicine', '9000100037'),
('Dr. Minu Thomas',      'Large Animal Medicine', '9000100038'),
('Dr. Santhosh Raj',     'Epidemiology',          '9000100039'),
('Dr. Archana Nair',     'Food Safety',           '9000100040'),
('Dr. Sunil Varma',      'Pain Management',       '9000100041'),
('Dr. Priya Suresh',     'Geriatric Medicine',    '9000100042'),
('Dr. Remu Jacob',       'Pediatric Medicine',    '9000100043'),
('Dr. Tintu Mary',       'Sports Medicine',       '9000100044'),
('Dr. Shino Mathew',     'Laparoscopy',           '9000100045'),
('Dr. Ajeesh Kumar',     'Ultrasound',            '9000100046'),
('Dr. Sree Lekha',       'Acupuncture',           '9000100047'),
('Dr. Vivek Nair',       'Homeopathy',            '9000100048'),
('Dr. Pradeep Menon',    'Alternative Medicine',  '9000100049'),
('Dr. Anu Varghese',     'Integrative Medicine',  '9000100050');

-- ============================================================
-- APPOINTMENTS (50 records) - dynamic pet_id and vet_id
-- ============================================================
SET @p1  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 49);
SET @p2  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 48);
SET @p3  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 47);
SET @p4  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 46);
SET @p5  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 45);
SET @p6  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 44);
SET @p7  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 43);
SET @p8  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 42);
SET @p9  = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 41);
SET @p10 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 40);
SET @p11 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 39);
SET @p12 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 38);
SET @p13 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 37);
SET @p14 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 36);
SET @p15 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 35);
SET @p16 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 34);
SET @p17 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 33);
SET @p18 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 32);
SET @p19 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 31);
SET @p20 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 30);
SET @p21 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 29);
SET @p22 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 28);
SET @p23 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 27);
SET @p24 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 26);
SET @p25 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 25);
SET @p26 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 24);
SET @p27 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 23);
SET @p28 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 22);
SET @p29 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 21);
SET @p30 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 20);
SET @p31 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 19);
SET @p32 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 18);
SET @p33 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 17);
SET @p34 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 16);
SET @p35 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 15);
SET @p36 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 14);
SET @p37 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 13);
SET @p38 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 12);
SET @p39 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 11);
SET @p40 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 10);
SET @p41 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 9);
SET @p42 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 8);
SET @p43 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 7);
SET @p44 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 6);
SET @p45 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 5);
SET @p46 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 4);
SET @p47 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 3);
SET @p48 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 2);
SET @p49 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 1);
SET @p50 = (SELECT pet_id FROM pets ORDER BY pet_id DESC LIMIT 1 OFFSET 0);

SET @v1  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 0);
SET @v2  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 1);
SET @v3  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 2);
SET @v4  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 3);
SET @v5  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 4);
SET @v6  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 5);
SET @v7  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 6);
SET @v8  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 7);
SET @v9  = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 8);
SET @v10 = (SELECT vet_id FROM veterinarians ORDER BY vet_id LIMIT 1 OFFSET 9);

INSERT INTO appointments (pet_id, vet_id, appointment_date, reason, status) VALUES
(@p1, @v1, '2026-01-05 09:00:00','Annual checkup','Completed'),
(@p2, @v2, '2026-01-06 10:00:00','Skin rash treatment','Completed'),
(@p3, @v3, '2026-01-07 11:00:00','Limping - suspected sprain','Completed'),
(@p4, @v4, '2026-01-08 09:30:00','Vaccination booster','Completed'),
(@p5, @v5, '2026-01-09 14:00:00','Digestive issues','Completed'),
(@p6, @v6, '2026-01-10 10:30:00','Eye discharge','Completed'),
(@p7, @v7, '2026-01-11 09:00:00','Dental cleaning','Completed'),
(@p8, @v8, '2026-01-12 11:00:00','Heart murmur checkup','Completed'),
(@p9, @v9, '2026-01-13 15:00:00','Seizure follow-up','Completed'),
(@p10,@v10,'2026-01-14 10:00:00','Lump evaluation','Completed'),
(@p11,@v1, '2026-01-15 09:00:00','Mating consultation','Completed'),
(@p12,@v2, '2026-01-16 13:00:00','Diet adjustment','Completed'),
(@p13,@v3, '2026-01-17 11:30:00','Wellness check','Completed'),
(@p14,@v4, '2026-01-18 09:00:00','X-ray follow-up','Completed'),
(@p15,@v5, '2026-01-19 10:00:00','Emergency wound care','Completed'),
(@p16,@v6, '2026-01-20 09:30:00','Anesthesia evaluation','Completed'),
(@p17,@v7, '2026-01-21 11:00:00','Blood test review','Completed'),
(@p18,@v8, '2026-01-22 14:00:00','Deworming','Completed'),
(@p19,@v9, '2026-01-23 09:00:00','Bacterial infection','Completed'),
(@p20,@v10,'2026-01-24 10:00:00','Bird wellness checkup','Completed'),
(@p21,@v1, '2026-02-01 09:00:00','Cat fever','Completed'),
(@p22,@v2, '2026-02-02 10:30:00','Dog cough','Completed'),
(@p23,@v3, '2026-02-03 11:00:00','Parasite treatment','Completed'),
(@p24,@v4, '2026-02-04 09:00:00','Wildlife rescue checkup','Completed'),
(@p25,@v5, '2026-02-05 14:30:00','Preventive vaccination','Completed'),
(@p26,@v6, '2026-02-06 10:00:00','Post-surgery followup','Completed'),
(@p27,@v7, '2026-02-07 09:30:00','Allergies','Completed'),
(@p28,@v8, '2026-02-08 11:00:00','Fracture evaluation','Completed'),
(@p29,@v9, '2026-02-09 09:00:00','Booster shots','Completed'),
(@p30,@v10,'2026-02-10 13:00:00','Vomiting and lethargy','Completed'),
(@p31,@v1, '2026-02-11 10:00:00','Cataract screening','Completed'),
(@p32,@v2, '2026-02-12 11:30:00','Tooth extraction','Completed'),
(@p33,@v3, '2026-02-13 09:00:00','Arrhythmia monitoring','Completed'),
(@p34,@v4, '2026-02-14 10:00:00','Neurological exam','Completed'),
(@p35,@v5, '2026-02-15 14:00:00','Tumor biopsy','Completed'),
(@p36,@v6, '2026-02-16 09:30:00','Spay consultation','Scheduled'),
(@p37,@v7, '2026-03-01 11:00:00','Weight management','Scheduled'),
(@p38,@v8, '2026-03-02 09:00:00','Reptile health check','Scheduled'),
(@p39,@v9, '2026-03-03 10:00:00','MRI Scan follow-up','Scheduled'),
(@p40,@v10,'2026-03-04 11:30:00','Bite wound treatment','Scheduled'),
(@p41,@v1, '2026-03-05 09:00:00','Anesthesia test','Scheduled'),
(@p42,@v2, '2026-03-06 10:00:00','Pathology follow-up','Scheduled'),
(@p43,@v3, '2026-03-07 13:00:00','Flea infestation','Scheduled'),
(@p44,@v4, '2026-03-08 09:30:00','Fungal infection','Scheduled'),
(@p45,@v5, '2026-03-09 11:00:00','Respiratory issue','Scheduled'),
(@p46,@v6, '2026-03-10 10:00:00','Senior pet wellness','Scheduled'),
(@p47,@v7, '2026-03-11 09:00:00','Thyroid test','Scheduled'),
(@p48,@v8, '2026-03-12 14:00:00','Aquatic health review','Scheduled'),
(@p49,@v9, '2026-03-13 10:30:00','Stray rescue followup','Scheduled'),
(@p50,@v10,'2026-03-14 09:00:00','First checkup','Scheduled');

-- ============================================================
-- VACCINATIONS (50 records) - trigger auto-fills next_due_date
-- ============================================================
INSERT INTO vaccinations (pet_id, vaccine_name, vaccination_date) VALUES
(@p1, 'Rabies',        '2025-01-10'),
(@p2, 'Distemper',     '2025-01-15'),
(@p3, 'Parvovirus',    '2025-02-01'),
(@p4, 'Leptospirosis', '2025-02-10'),
(@p5, 'Bordetella',    '2025-03-05'),
(@p6, 'Rabies',        '2025-03-12'),
(@p7, 'Distemper',     '2025-03-20'),
(@p8, 'Parvovirus',    '2025-04-01'),
(@p9, 'Hepatitis',     '2025-04-10'),
(@p10,'Rabies',        '2025-04-15'),
(@p11,'FVRCP',         '2025-05-01'),
(@p12,'FeLV',          '2025-05-10'),
(@p13,'Rabies',        '2025-05-18'),
(@p14,'Distemper',     '2025-06-01'),
(@p15,'Parvovirus',    '2025-06-08'),
(@p16,'Bordetella',    '2025-06-15'),
(@p17,'Leptospirosis', '2025-07-01'),
(@p18,'Hepatitis',     '2025-07-10'),
(@p19,'Rabies',        '2025-07-20'),
(@p20,'FVRCP',         '2025-08-01'),
(@p21,'FeLV',          '2025-08-08'),
(@p22,'Distemper',     '2025-08-15'),
(@p23,'Coronavirus',   '2025-09-01'),
(@p24,'Rabies',        '2025-09-10'),
(@p25,'Parvovirus',    '2025-09-20'),
(@p26,'Bordetella',    '2025-10-01'),
(@p27,'Hepatitis',     '2025-10-10'),
(@p28,'Leptospirosis', '2025-10-18'),
(@p29,'FVRCP',         '2025-11-01'),
(@p30,'Rabies',        '2025-11-10'),
(@p31,'Distemper',     '2025-11-20'),
(@p32,'FeLV',          '2025-12-01'),
(@p33,'Parvovirus',    '2025-12-08'),
(@p34,'Coronavirus',   '2025-12-15'),
(@p35,'Rabies',        '2026-01-05'),
(@p36,'Bordetella',    '2026-01-12'),
(@p37,'Hepatitis',     '2026-01-20'),
(@p38,'Leptospirosis', '2026-02-01'),
(@p39,'FVRCP',         '2026-02-08'),
(@p40,'Distemper',     '2026-02-15'),
(@p41,'Rabies',        '2026-02-20'),
(@p42,'FeLV',          '2026-03-01'),
(@p43,'Parvovirus',    '2026-03-05'),
(@p44,'Bordetella',    '2026-03-06'),
(@p45,'Coronavirus',   '2026-03-07'),
(@p46,'Hepatitis',     '2026-03-07'),
(@p47,'Leptospirosis', '2026-03-08'),
(@p48,'Rabies',        '2026-03-08'),
(@p49,'FVRCP',         '2026-03-08'),
(@p50,'Distemper',     '2026-03-08');
