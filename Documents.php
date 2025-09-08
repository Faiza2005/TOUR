<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>TourDe | Documents</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f8f8f8;
      color: #333;
      margin: 0;
      padding: 2em;
    }

    .documents-panel {
      max-width: 800px;
      margin: auto;
      background: #fff;
      padding: 2em;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2, h3 {
      color: #ff8800;
      margin-top: 0;
    }

    .upload-email {
      display: flex;
      gap: 1em;
      margin-bottom: 1.5em;
    }

    .upload-email input {
      flex: 1;
      padding: 0.6em;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .upload-email button {
      background: #ff8800;
      color: #fff;
      border: none;
      padding: 0.6em 1em;
      border-radius: 5px;
      cursor: pointer;
    }

    .upload-form {
      display: flex;
      gap: 1em;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 2em;
    }

    .upload-form input[type="file"] {
      padding: 0.6em;
      border: 1px solid #ccc;
      border-radius: 5px;
      flex: 1;
    }

    .upload-form button {
      background: #28a745;
      color: white;
      padding: 0.6em 1.2em;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .doc-list {
      display: flex;
      flex-direction: column;
      gap: 1em;
    }

    .doc-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #f9f9f9;
      padding: 0.8em 1em;
      border-radius: 6px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .doc-item img {
      width: 30px;
      height: 30px;
      object-fit: contain;
      margin-right: 1em;
    }

    .doc-item span {
      flex: 1;
      font-weight: 500;
    }

    .doc-item button {
      background: #007bff;
      color: white;
      border: none;
      padding: 0.4em 0.8em;
      border-radius: 5px;
      cursor: pointer;
    }

    .promo {
      margin-top: 2em;
      padding: 1.5em;
      background: #fffaf3;
      border-left: 6px solid #ff8800;
      border-radius: 8px;
    }

    .promo h3 {
      margin-top: 0;
    }

    .promo ul {
      margin: 1em 0;
      padding-left: 1.2em;
    }

    .promo ul li {
      margin-bottom: 0.5em;
      list-style: none;
      position: relative;
    }

    .promo ul li::before {
      content: "✓";
      color: #ff8800;
      font-weight: bold;
      position: absolute;
      left: -1.2em;
    }

    .promo-buttons {
      margin-top: 1.5em;
    }

    .promo-buttons button {
      background: #ff8800;
      color: white;
      padding: 0.7em 1.5em;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="documents-panel">
    <h2>Upload & Manage Travel Documents</h2>
    <p>Send files to <strong>@tourde.com</strong> or upload them here.</p>

    <div class="upload-email">
      <input type="text" value="@tourde.com" readonly id="emailField" />
      <button onclick="copyEmail()">Copy Email</button>
    </div>

    <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
      <label>Upload Document:</label>
      <input type="file" name="travelDoc" required />
      <button type="submit">Upload</button>
    </form>

    <div class="doc-list">
      <div class="doc-item"><img src="Image/visa icon.png"><span>Visa.pdf</span></div>
      <div class="doc-item"><img src="Image/passport.png"><span>Passport.pdf</span></div>
      <div class="doc-item"><img src="Image/air tic.png"><span>AirTicket.pdf</span></div>
      <div class="doc-item"><img src="Image/nid.jpg"><span>NationalID.pdf</span></div>
      <div class="doc-item"><img src="Image/hotel icon.png"><span>HotelReservation.pdf</span></div>
    </div>

    <hr />

    <div class="promo">
      <h3>✨ All-in-One Trip Planner: <span>TourDE</span></h3>
      <p>Streamline every aspect of your journey—plan, organize, and share with ease.</p>
      <ul>
        <li>📍 Itinerary, bookings & routes</li>
        <li>🧳 Packing list & budgeting</li>
        <li>📎 Store documents in one dashboard</li>
        <li>🌍 Share with friends & family</li>
        <li>📝 Expert travel tips and itineraries</li>
      </ul>
      <div class="promo-buttons">
        <button onclick="location.href='index.php'">Start Planning with TourDE – It's Free</button>
      </div>
    </div> 
  </div>

  <script>
    function copyEmail() {
      const emailField = document.getElementById("emailField");
      navigator.clipboard.writeText(emailField.value);
      alert("Email copied: " + emailField.value);
    }
  </script>
</body>
</html>
