<?php
$conn = new mysqli("localhost", "root", "", "admin_account_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$email = $_POST['email'];
$password = $_POST['password'];

// Hash the password for security
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Save to DB
$sql = "INSERT INTO admins (email, password) VALUES ('$email', '$hashed')";
if ($conn->query($sql) === TRUE) {
  echo "Account created successfully! <a href='login_form.html'>Login now</a>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
