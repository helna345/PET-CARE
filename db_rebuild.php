<?php
$conn = new mysqli("127.0.0.1", "root", "", "", 3307);
if ($conn->connect_error) { die($conn->connect_error); }

$conn->query("DROP DATABASE IF EXISTS pet_care_db");
$conn->query("CREATE DATABASE pet_care_db");
$conn->select_db("pet_care_db");

$files = ['schema.sql', 'upgrade_schema.sql', 'seed_data.sql'];

foreach ($files as $file) {
    $cmd = 'C:\xampp\mysql\bin\mysql.exe -h 127.0.0.1 -P 3307 -u root --init-command="SET SESSION FOREIGN_KEY_CHECKS=0;" pet_care_db < ' . escapeshellarg('c:\Users\helna\OneDrive\Pictures\Desktop\care\\' . $file);
    exec($cmd, $output, $return_var);
    if ($return_var !== 0) {
        echo "Error importing $file\n";
    }
    
    // Add columns manually if this is schema.sql
    if ($file == 'schema.sql') {
        $conn->query("ALTER TABLE owners ADD COLUMN password VARCHAR(255) DEFAULT 'client123'");
        $conn->query("ALTER TABLE pets MODIFY species VARCHAR(50)");
        $conn->query("ALTER TABLE pets ADD COLUMN IF NOT EXISTS breed VARCHAR(50)");
        $conn->query("ALTER TABLE pets ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    }
}
$conn->query("SET FOREIGN_KEY_CHECKS=1;");
echo "Database successfully rebuilt!\n";
?>
