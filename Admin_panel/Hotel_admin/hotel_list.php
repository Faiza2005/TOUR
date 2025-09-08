<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$conn = new mysqli("localhost", "root", "", "admin_account_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch hotels
$result = $conn->query("SELECT * FROM hotel_list");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Hotel List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      margin: 0;
      padding: 0;
    }
    h2 {
      text-align: center;
      padding: 20px 0;
      background: orange;
      color: white;
      margin: 0;
    }
    .hotel-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 20px;
    }
    .hotel-card {
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin: 20px;
      padding: 10px;
      background: white;
      box-shadow: 0 0 10px #ccc;
    }
    .hotel-card img {
      width: 100%;
      border-radius: 10px;
      height: 200px;
      object-fit: cover;
    }
    .hotel-card h3 {
      margin: 10px 0;
    }
    .btn {
      background: orange;
      padding: 10px;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      display: inline-block;
      margin-top: 10px;
      text-align: center;
    }
  </style>
</head>
<body>

<h2>Available Hotels</h2>
<div class="hotel-grid">
<?php if ($result && $result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="hotel-card">
      <img src="admin/images/<?= htmlspecialchars($row['image']) ?>" alt="Hotel Image">
      <h3><?= htmlspecialchars($row['name']) ?></h3>
      <p><?= htmlspecialchars($row['location']) ?> | $<?= htmlspecialchars($row['price']) ?></p>
      <a class="btn" href="book_hotel.php?hotel_id=<?= $row['id'] ?>">Book Now</a>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p style=
  "text-align:center; 
  width: 100%;">No hotels available at the moment.</p>
<?php endif; ?>
</div>

</body>
</html>
