<?php
// Database installation script
$host = 'localhost';
$username = 'root';
$password = '';

// Create connection without selecting a database initially
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL successfully!<br>";

// Read and execute schema
$schema = file_get_contents(__DIR__ . '/database/schema.sql');
$sample_data = file_get_contents(__DIR__ . '/database/sample_data.sql');

// Execute schema
if ($conn->multi_query($schema)) {
    echo "Schema created successfully!<br>";
    // Clear results
    while ($conn->next_result()) {;
    }
} else {
    echo "Error creating schema: " . $conn->error . "<br>";
}

// Execute sample data
if ($conn->multi_query($sample_data)) {
    echo "Sample data inserted successfully!<br>";
    while ($conn->next_result()) {;
    }
} else {
    echo "Error inserting sample data: " . $conn->error . "<br>";
}

$conn->close();
echo "Database setup completed!";
?>
