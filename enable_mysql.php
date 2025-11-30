<?php
// Database credentials.
$host = 'localhost';
$dbname = 'drupal_database';
$username = 'drupal_user';
$password = 'drupal_password';

// Create a connection.
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection.
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// The SQL query to insert the key_value record.
$sql = "INSERT INTO key_value (collection, name, value) VALUES ('system.schema', 'mysql', 'a:1:{i:0;i:8000;}')";

// Execute the query.
if ($conn->query($sql) === TRUE) {
    echo "Record inserted successfully";
} else {
    echo "Error inserting record: " . $conn->error;
}

// Close the connection.
$conn->close();
?>
