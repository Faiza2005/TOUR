<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.html");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
</head>
<body>
  <h1>Welcome to Tour DE' Admin Panel</h1>
  <p>Hello, <?php echo $_SESSION['admin']; ?>!</p>
  <a href="logout.php">Logout</a>
</body>
</html>
