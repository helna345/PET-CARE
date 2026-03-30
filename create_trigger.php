<?php
include 'db.php';

// Drop trigger if it already exists
$conn->query("DROP TRIGGER IF EXISTS set_next_due_date");

// Create the trigger
$sql = "
CREATE TRIGGER set_next_due_date
BEFORE INSERT ON vaccinations
FOR EACH ROW
BEGIN
    IF NEW.next_due_date IS NULL THEN
        SET NEW.next_due_date = DATE_ADD(NEW.vaccination_date, INTERVAL 1 YEAR);
    END IF;
END
";

if ($conn->query($sql)) {
    echo "<h3 style='color:green;'>✅ Trigger created successfully!</h3>";
    echo "<p>The trigger <strong>set_next_due_date</strong> will now automatically set <code>next_due_date = vaccination_date + 1 year</code> on every new vaccination record.</p>";
    echo "<p><a href='index.php'>← Return to Home</a></p>";
} else {
    echo "<h3 style='color:red;'>❌ Error creating trigger:</h3>";
    echo "<p>" . $conn->error . "</p>";
}
?>