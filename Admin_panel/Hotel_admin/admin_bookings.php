<?php
$conn = new mysqli("localhost", "root", "", "admin_account_db");
$result = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Booking List</title>
  <style>
    table { width: 100%; border-collapse: collapse; margin-top: 30px; }
    th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
    th { background: orange; color: white; }
    h2 { text-align: center; margin-top: 20px; }
  </style>
</head>
<body>
  <h2>Hotel Bookings</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Arrival</th>
      <th>Leaving</th>
      <th>Guests</th>
      <th>Hotel ID</th>
      <th>Booked At</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td><?= $row['phone'] ?></td>
          <td><?= $row['email'] ?></td>
          <td><?= $row['arrival'] ?></td>
          <td><?= $row['leaving'] ?></td>
          <td><?= $row['guests'] ?></td>
          <td><?= $row['hotel_id'] ?></td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="9">No bookings yet.</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>
