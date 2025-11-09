 <?php
// Database configuration for hospital database
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "hospital_db";

// Create hospital database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: echo "Hospital database connected successfully!";
?>

