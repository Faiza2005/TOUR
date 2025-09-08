<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "admin_account_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Validate input
if (empty($email) || empty($password)) {
  echo "Email and password are required. <a href='admin_login_form.php'>Back</a>";
  exit();
}

// Prepared statement to avoid SQL injection
$stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($result->num_rows === 1) {
  $row = $result->fetch_assoc();

  // Verify password
  if (password_verify($password, $row['password'])) {
    $_SESSION['admin'] = $email;

    // Redirect to success page
    header("Location: admin_account_success.php");
    exit();
  } else {
    echo "Invalid password. <a href='admin_login_form.php'>Try again</a>";
  }
} else {
  echo "No such user found. <a href='admin_signup_form.php'>Sign up</a>";
}

$stmt->close();
$conn->close();
?>
