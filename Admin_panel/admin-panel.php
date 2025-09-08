<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>TourDe Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet"/>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      display: flex;
      background: #f4f6fa;
      min-height: 100vh;
    }

    .sidebar {
      width: 240px;
      background: #fff;
      padding: 25px 20px;
      border-right: 1px solid #ddd;
    }

    .sidebar h3 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 24px;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 12px 0;
      font-size: 16px;
      color: #333;
      text-decoration: none;
    }

    .nav-link:hover, .nav-link.active {
      color: orange;
      font-weight: 600;
    }

    .nav-link i {
      margin-right: 12px;
      font-size: 18px;
    }

    .main {
      flex: 1;
      padding: 30px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .top-bar h1 {
      font-size: 26px;
      color: #3f4e4f;
    }

    .top-bar .profile {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .profile i {
      font-size: 20px;
      cursor: pointer;
      color: #555;
    }

    .profile-img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: url('admin_img/admin.png') no-repeat center/cover;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .card h3 {
      font-size: 16px;
      color: #777;
    }

    .card p {
      font-size: 22px; 
      font-weight: bold;
      color: #333;
      margin-top: 10px;
    }

    .content-row {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 20px;
    }

    .chart-container, .calendar {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
    }

    .calendar h3 {
      margin-bottom: 15px;
      color: #555;
    }

    .calendar input[type="date"] {
      padding: 10px;
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    .top-destinations {
      margin-top: 30px;
    }

    .top-destinations h3 {
      margin-bottom: 15px;
      color: #444;
    }

    .dest-list {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
    }

    .dest-item {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
      font-size: 16px;
    }

    .search-bar {
      margin-bottom: 30px;
    }

    .search-bar input {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    @media (max-width: 768px) {
      .content-row {
        grid-template-columns: 1fr;
      }
      .sidebar {
        display: none;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h3><span style="color:#3f4e4f">Tour</span><span style="color:orange">DE'</span></h3>
    <nav>
      <a class="nav-link active" href="#"><i class="fas fa-chart-pie"></i> Dashboard</a>
      <a class="nav-link" href="Hotel_admin/admin_hotel.php"><i class="fas fa-hotel"></i> Hotels</a>
      <a class="nav-link" href="flights.php"><i class="fas fa-plane"></i> Flights</a>
      <a class="nav-link" href="Restaurants.php"><i class="fas fa-utensils"></i> Restaurants</a>
      <a class="nav-link" href="Rental cars.php"><i class="fas fa-car"></i> Rental Cars</a>
      <a class="nav-link" href="Things to do.php"><i class="fas fa-map-marked-alt"></i> Things to Do</a>
      <a class="nav-link" href="Documents.php"><i class="fas fa-file-alt"></i> Documents</a>
      <a class="nav-link text-danger" href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </div>

  <!-- Main Panel -->
  <div class="main">
    <div class="top-bar">
      <h1>Welcome, <?php echo $_SESSION['admin']; ?> 👋</h1>
      <div class="profile">
        <i class="fas fa-bell"></i>
        <i class="fas fa-cog"></i>
        <div class="profile-img"></div>
      </div>
    </div>

    <div class="search-bar">
      <input type="text" placeholder="Search destinations, bookings, hotels...">
    </div>

    <div class="cards">
      <div class="card"><h3>Total Bookings</h3><p>2,365</p></div>
      <div class="card"><h3>Total Packages</h3><p>150 Tours</p></div>
      <div class="card"><h3>Total Revenue</h3><p>$2,180,230</p></div>
      <div class="card"><h3>Hot Destinations</h3><p>10</p></div>
    </div>

    <div class="content-row">
      <div class="chart-container">
        <canvas id="revenueChart"></canvas>
      </div>
      <div class="calendar">
        <h3>Select Date</h3>
        <input type="date">
      </div>
    </div>

    <div class="top-destinations">
      <h3>Top Destinations</h3>
      <div class="dest-list">
        <div class="dest-item"><span>Paris, France</span> <span>+12%</span></div>
        <div class="dest-item"><span>Bali, Indonesia</span> <span>+18%</span></div>
        <div class="dest-item"><span>New York, USA</span> <span>+10%</span></div>
        <div class="dest-item"><span>Dubai, UAE</span> <span>+25%</span></div>
      </div>
    </div>
  </div>

  <!-- Chart.js --> 
  <script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        datasets: [{
          label: 'Revenue ($)',
          data: [50000, 80000, 120000, 90000, 150000, 170000, 218000],
          backgroundColor: 'rgba(255,165,0,0.2)',
          borderColor: 'orange',
          borderWidth: 2, 
          tension: 0.3,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { beginAtZero: false }
        }
      }
    });
  </script>
</body>
</html>
