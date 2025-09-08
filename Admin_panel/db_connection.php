<?php
$host = "localhost";
$user = "root";
$password = ""; // Default XAMPP config
$database = "admin_account_db"; // ✅ Your DB name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
