<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login_form.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Successful</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height:100vh;">
  <div class="text-center">
    <h2 class="mb-4 text-success">Login Successful!</h2>
    <p class="mb-3">Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>.</p>
    <a href="admin-panel.php" class="btn btn-success">Go to Admin Panel</a>
  </div>
</body>
</html>
