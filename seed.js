const pool = require('./db');
const faker = require('faker');

const seed = async () => {
    try {
        console.log('Starting seed process...');

        // 1. Seed Owners (50+)
        console.log('Seeding owners...');
        for (let i = 0; i < 60; i++) {
            await pool.query(
                'INSERT INTO owners (owner_name, phone, email, address) VALUES (?, ?, ?, ?)',
                [faker.name.findName(), faker.phone.phoneNumber(), faker.internet.email(), faker.address.streetAddress()]
            );
        }

        // 2. Seed Vets (10+)
        console.log('Seeding veterinarians...');
        const specializations = ['Surgery', 'General Medicine', 'Dermatology', 'Ophthalmology', 'Behavior'];
        for (let i = 0; i < 15; i++) {
            await pool.query(
                'INSERT INTO veterinarians (vet_name, specialization, phone) VALUES (?, ?, ?)',
                [faker.name.findName(), specializations[Math.floor(Math.random() * specializations.length)], faker.phone.phoneNumber()]
            );
        }

        // 3. Seed Vaccines (10+)
        console.log('Seeding vaccinations...');
        const vaccineNames = ['Rabies', 'Distemper', 'Parvovirus', 'Bordetella', 'Leptospirosis', 'Feline Leukemia', 'Feline Rhinotracheitis'];
        for (const name of vaccineNames) {
            await pool.query(
                'INSERT INTO vaccinations (vaccine_name, recommended_age, cost) VALUES (?, ?, ?)',
                [name, Math.floor(Math.random() * 12) + 3, (Math.random() * 50 + 20).toFixed(2)]
            );
        }

        // 4. Seed Pets (60+)
        console.log('Seeding pets...');
        const animalSpecies = ['Dog', 'Cat', 'Bird', 'Rabbit'];
        const [owners] = await pool.query('SELECT owner_id FROM owners');
        for (let i = 0; i < 70; i++) {
            await pool.query(
                'INSERT INTO pets (pet_name, species, breed, age, owner_id) VALUES (?, ?, ?, ?, ?)',
                [
                    faker.name.firstName(),
                    animalSpecies[Math.floor(Math.random() * animalSpecies.length)],
                    faker.lorem.word(),
                    Math.floor(Math.random() * 15) + 1,
                    owners[Math.floor(Math.random() * owners.length)].owner_id
                ]
            );
        }

        // 5. Seed Appointments (60+)
        console.log('Seeding appointments...');
        const [pets] = await pool.query('SELECT pet_id FROM pets');
        const [vets] = await pool.query('SELECT vet_id FROM veterinarians');
        for (let i = 0; i < 60; i++) {
            await pool.query(
                'INSERT INTO appointments (pet_id, vet_id, appointment_date, reason) VALUES (?, ?, ?, ?)',
                [
                    pets[Math.floor(Math.random() * pets.length)].pet_id,
                    vets[Math.floor(Math.random() * vets.length)].vet_id,
                    faker.date.future(),
                    faker.lorem.sentence()
                ]
            );
        }

        // 6. Seed Vaccination Records (60+)
        console.log('Seeding vaccination records...');
        const [vaccines] = await pool.query('SELECT vaccine_id FROM vaccinations');
        for (let i = 0; i < 60; i++) {
            await pool.query(
                'INSERT INTO vaccination_records (pet_id, vaccine_id, vet_id, vaccination_date) VALUES (?, ?, ?, ?)',
                [
                    pets[Math.floor(Math.random() * pets.length)].pet_id,
                    vaccines[Math.floor(Math.random() * vaccines.length)].vaccine_id,
                    vets[Math.floor(Math.random() * vets.length)].vet_id,
                    faker.date.past()
                ]
            );
        }

        console.log('Seeding completed successfully!');
        process.exit(0);
    } catch (error) {
        console.error('Error seeding data:', error);
        process.exit(1);
    }
};

seed();
