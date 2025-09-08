<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tour DE' Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #343a40, #6c757d);
    }
    .container-fluid {
      height: 100%;
    }
    .left {
      background: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }
    .logo {
      font-size: 32px;
      font-weight: bold;
      margin-bottom: 10px;
    }
    .logo span {
      color: orange; 
    }
    .right {
      background: transparent;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }
    .card {
      width: 100%;
      max-width: 400px;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      background: #fff;
    }
    .btn-orange {
      background-color: orange;
      color: white;
      font-weight: bold;
    }
    .btn-orange:hover {
      background-color: darkorange;
    }
    .form-check-label {
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row h-100">
      <div class="col-md-6 left">
        <div class="logo">TOUR <span>DE'</span></div>
        <h2>Welcome back!</h2>
        <img src="admin_img/adminpage.png" alt="Illustration" class="img-fluid mt-3" style="max-width: 60%;">
      </div>
      <div class="col-md-6 right"> 
        <div class="card">
          <h3 class="text-center mb-4"><i class="fas fa-sign-in-alt"></i> Admin Login</h3>
          <form action="admin_login.php" method="POST">
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
              <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-lock"></i> Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="remember">
              <label class="form-check-label" for="remember">
                Remember my preference
              </label>
            </div>
            <button type="submit" class="btn btn-orange w-100">Sign In</button>
            <small class="d-block text-center mt-3">
              Don’t have an account? <a href="admin_signup_form.php">Sign up</a>
            </small>
          </form> 
        </div>
      </div> 
    </div> 
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

