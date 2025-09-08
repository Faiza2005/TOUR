<?php
$hotel_id = $_GET['hotel_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Your Stay</title>
  <style>
    body { 
        font-family: Arial; 
        background-color: #f6f6f6; }
    .container 
    { 
        max-width: 600px;
        margin: 50px auto; 
        background: white; 
        padding: 30px; 
        border-radius: 10px; 
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    form input, form select 
    { 
        width: 100%; 
        padding: 10px; 
        margin-bottom: 20px; 
        border: 1px solid #ccc; 
        border-radius: 5px; 
    }
    button 
    { 
        background-color: orange; 
        color: white; 
        border: none; 
        padding: 12px; 
        width: 100%; 
        border-radius: 5px; 
        cursor: pointer; 
        font-size: 16px; 
    }
    button:hover 
    { 
        background-color: darkorange;
    
    }
  </style>
</head>

<body>
<div class="container">
  <h2>Hotel Booking Form</h2>
  <form action="hotel_form.php" method="POST">
    <input type="hidden" name="hotel_id" value="<?= $hotel_id ?>">
    <label>Full Name</label>
    <input type="text" name="name" required>
    <label>Phone Number</label>
    <input type="tel" name="phone" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Arrival Date</label>
    <input type="date" name="arrival" required>
    <label>Leaving Date</label>
    <input type="date" name="leaving" required>
    <label>Guests</label>
    <input type="number" name="guests" min="1" required>
    <button type="submit" name="send">Confirm Booking</button>
  </form>
</div>
</body>
</html>
