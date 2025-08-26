<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Login - College RMS</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Navbar */
    nav {
      background: #2c3e50;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
    }
    nav .logo { font-size: 1.4rem; font-weight: bold; }
    nav .title { font-size: 1rem; }

    /* Login Box */
    .login-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .login-box {
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      text-align: center;
    }
    .login-box h2 {
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }
    .login-box button {
      width: 100%;
      padding: 12px;
      background: #2c3e50;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-box button:hover {
      background: #34495e;
    }
    .login-box p {
      margin-top: 15px;
      font-size: 0.9rem;
      color: #555;
    }
    .login-box a {
      color: #2c3e50;
      text-decoration: none;
    }
    .login-box a:hover { text-decoration: underline; }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 15px;
    }

    /* Responsive */
    @media (max-width: 500px) {
      .login-box {
        padding: 20px;
      }
      .login-box h2 {
        font-size: 1.3rem;
      }
    }

    .logo{
    letter-spacing: 2px;
  }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="logo">ECMT RMS</div>
    <div class="title">Teacher Login</div>
  </nav>

  <!-- Login Box -->
  <div class="login-container">
    <div class="login-box">
      <h2>Teacher Login</h2>
      <form action="marks_upload.php" method="POST">
        <input type="text" placeholder="Username / Email" required>
        <input type="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <p>Forgot password? <a href="#">Reset here</a></p>
      <p><a href="dashboard.php">Back to Home</a></p>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Eminent College of Management and Technology | All Rights Reserved</p>
  </footer>

</body>
</html>
