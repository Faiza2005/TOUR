<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "tourde");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into DB
$sql = "INSERT INTO admins (email, password) VALUES ('$email', '$hashedPassword')";
if ($conn->query($sql) === TRUE) {
  echo "Signup successful. <a href='admin login.html'>Go to login</a>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
