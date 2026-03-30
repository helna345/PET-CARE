const express = require('express');
const cors = require('cors');
const pool = require('./db');
require('dotenv').config();

const app = express();
app.use(cors());
app.use(express.json());

const PORT = process.env.PORT || 5000;

// --- Owners ---
app.get('/api/owners', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM owners');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.post('/api/owners', async (req, res) => {
    const { owner_name, phone, email, address } = req.body;
    try {
        const [result] = await pool.query(
            'INSERT INTO owners (owner_name, phone, email, address) VALUES (?, ?, ?, ?)',
            [owner_name, phone, email, address]
        );
        res.status(201).json({ owner_id: result.insertId, ...req.body });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Pets ---
app.get('/api/pets', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT p.*, o.owner_name FROM pets p JOIN owners o ON p.owner_id = o.owner_id');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.post('/api/pets', async (req, res) => {
    const { pet_name, species, breed, age, owner_id } = req.body;
    try {
        const [result] = await pool.query(
            'INSERT INTO pets (pet_name, species, breed, age, owner_id) VALUES (?, ?, ?, ?, ?)',
            [pet_name, species, breed, age, owner_id]
        );
        res.status(201).json({ pet_id: result.insertId, ...req.body });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Veterinarians ---
app.get('/api/vets', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM veterinarians');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Vaccinations ---
app.get('/api/vaccinations', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM vaccinations');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Appointments ---
app.get('/api/appointments', async (req, res) => {
    try {
        const [rows] = await pool.query(`
            SELECT a.*, p.pet_name, v.vet_name 
            FROM appointments a 
            JOIN pets p ON a.pet_id = p.pet_id 
            JOIN veterinarians v ON a.vet_id = v.vet_id
        `);
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.post('/api/appointments', async (req, res) => {
    const { pet_id, vet_id, appointment_date, reason } = req.body;
    try {
        const [result] = await pool.query(
            'INSERT INTO appointments (pet_id, vet_id, appointment_date, reason) VALUES (?, ?, ?, ?)',
            [pet_id, vet_id, appointment_date, reason]
        );
        res.status(201).json({ appointment_id: result.insertId, ...req.body });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Vaccination Records ---
app.get('/api/records', async (req, res) => {
    try {
        const [rows] = await pool.query(`
            SELECT vr.*, p.pet_name, v.vaccine_name, vet.vet_name 
            FROM vaccination_records vr 
            JOIN pets p ON vr.pet_id = p.pet_id 
            JOIN vaccinations v ON vr.vaccine_id = v.vaccine_id 
            JOIN veterinarians vet ON vr.vet_id = vet.vet_id
        `);
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.post('/api/records', async (req, res) => {
    const { pet_id, vaccine_id, vet_id, vaccination_date } = req.body;
    try {
        const [result] = await pool.query(
            'INSERT INTO vaccination_records (pet_id, vaccine_id, vet_id, vaccination_date) VALUES (?, ?, ?, ?)',
            [pet_id, vaccine_id, vet_id, vaccination_date]
        );
        res.status(201).json({ record_id: result.insertId, ...req.body });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Reports (Views) ---
app.get('/api/reports/pet-owners', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM pet_owner_view');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.get('/api/reports/vaccination-summary', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM vaccination_summary_view');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.get('/api/reports/revenue', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM revenue_report_view');
        res.json(rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// --- Aggregate Reports ---
app.get('/api/reports/stats', async (req, res) => {
    try {
        const [petsCount] = await pool.query('SELECT COUNT(*) as total FROM pets');
        const [vaccinesCount] = await pool.query('SELECT COUNT(*) as total FROM vaccination_records');
        const [revenue] = await pool.query('SELECT SUM(cost) as total FROM vaccination_records vr JOIN vaccinations v ON vr.vaccine_id = v.vaccine_id');
        const [avgAge] = await pool.query('SELECT AVG(age) as average FROM pets');

        res.json({
            total_pets: petsCount[0].total,
            total_vaccinations: vaccinesCount[0].total,
            total_revenue: revenue[0].total,
            avg_pet_age: avgAge[0].average
        });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.listen(PORT, () => {
    console.log(`Server running on port ${PORT}`);
});
