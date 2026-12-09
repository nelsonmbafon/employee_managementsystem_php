
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "student_registration";

// Create database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
