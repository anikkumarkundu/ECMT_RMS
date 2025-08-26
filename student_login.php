<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login - College RMS</title>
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
    nav .logo {
      font-size: 1.4rem;
      font-weight: bold;
    }
    nav .user {
      font-size: 1rem;
    }

    /* Login Section */
    .login-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .login-box {
      background: #fff;
      padding: 30px 25px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .login-box label {
      font-size: 0.9rem;
      color: #333;
      margin-bottom: 5px;
      display: block;
    }
    .login-box input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }
    .login-box button {
      width: 100%;
      padding: 12px;
      background:#2c3e50;/* #1abc9c;*/
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s;
    }
    .login-box button:hover {
      background: #34495e; /* #16a085;*/
    }
    .login-box .links {
      text-align: center;
      margin-top: 15px;
    }
    .login-box .links a {
      text-decoration: none;
      color:#2c3e50; /* #1abc9c;*/
      font-size: 0.9rem;
      margin: 0 5px;
    }
    .login-box .links a:hover {
      text-decoration: underline;
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 15px;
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
    <div class="user">Student Login</div>
  </nav>

  <!-- Login Section -->
  <div class="login-container">
    <div class="login-box">
      <h2>Student Login</h2>
      <form action="student_marks.php" method="POST">
       <label for="roll">Roll / Reg No</label>
        <input type="text" id="roll" name="roll" placeholder="Enter Roll / Reg No." required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" required>

        <button type="submit">Login</button>
      </form>
      <div class="links">
        <a href="#">Forgot Password?</a> | 
        <a href="dashboard.php">Back to Home</a>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Eminent College of Management and Technology | All Rights Reserved</p>
  </footer>

</body>
</html>
