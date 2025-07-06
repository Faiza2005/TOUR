<?php
session_start();
$conn = new mysqli("localhost", "root", "", "admin_account_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

// Fetch user
$sql = "SELECT * FROM admins WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
  $row = $result->fetch_assoc();
  if (password_verify($password, $row['password'])) {
    // Login success
    $_SESSION['admin'] = $email;
    header("Location: admin-panel.html");
    exit();
  } else {
    echo "Invalid password. <a href='admin login.html'>Try again</a>";
  }
} else {
  echo "No such user. <a href='login form.html'>Try again</a>";
}

$conn->close();
?>
