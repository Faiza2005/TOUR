<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_account_db";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$tablename = "hotel_list";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM $tablename WHERE id = $id");
}

echo "<h2>Hotel List</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Image</th><th>Name</th><th>Location</th><th>Price</th><th>Description</th><th>Action</th></tr>";

$result = $conn->query("SELECT * FROM $tablename");

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td><img src='images/{$row['image']}' width='80'></td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['location']}</td>";
        echo "<td>\${$row['price']}</td>";
        echo "<td>{$row['description']}</td>";
        echo "<td><a href='admin_hotel.html?delete={$row['id']}' onclick='return confirm(\"Delete this hotel?\")'>Delete</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No hotels found.</td></tr>";
}

echo "</table>";
?>
