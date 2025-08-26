<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login - College RMS</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #2c3e50, #34495e);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }

    /* ✅ Navbar */
    nav {
      background: #1a252f;  /* darker solid color for contrast */
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
      flex-wrap: wrap;
      width: 100%;
      box-shadow: 0 2px 5px rgba(0,0,0,0.3); /* shadow for separation */
    }
    nav .logo {
      font-size: 1.4rem;
      font-weight: bold;
      letter-spacing: 2px;
    }
    nav .user {
      font-size: 1rem;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
      }
      nav .user {
        margin-top: 0;
      }
    }
    @media (max-width: 480px) {
      nav .logo {
        font-size: 1.2rem;
      }
      nav .user {
        font-size: 0.9rem;
      }
    }

    /* ✅ Login Box */
    .login-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
      margin-top: 50px; /* navbar er niche space */
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
      font-size: 1.8rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-size: 0.95rem;
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    input:focus {
      outline: none;
      border-color: #2c3e50;
      box-shadow: 0 0 4px rgba(44,62,80,0.4);
    }

    button {
      width: 100%;
      padding: 12px;
      background: #2c3e50;
      color: #fff;
      font-size: 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #1a252f;
    }

    .extra-links {
      margin-top: 15px;
      text-align: center;
    }

    .extra-links a {
      text-decoration: none;
      color: #2c3e50;
      font-size: 0.9rem;
    }

    .extra-links a:hover {
      text-decoration: underline;
    }

    /* Responsive styles */
    @media (max-width: 768px) {
      .login-container {
        padding: 30px 20px;
      }
      .login-container h2 {
        font-size: 1.5rem;
      }
      input, button {
        font-size: 0.95rem;
        padding: 10px;
      }
    }

    @media (max-width: 480px) {
      .login-container {
        padding: 20px 15px;
      }
      .login-container h2 {
        font-size: 1.3rem;
      }
      label {
        font-size: 0.85rem;
      }
      input, button {
        font-size: 0.9rem;
        padding: 9px;
      }
    }

    @media (min-width: 1200px) {
      .login-container {
        max-width: 450px;
      }
    }
  </style>
</head>
<body>

  <!-- ✅ Navbar -->
  <nav>
    <div class="logo">ECMT RMS</div>
    <div class="user"><p id="date"></p></div>
  </nav>

  <!-- ✅ Login Form -->
  <div class="login-container">
    <h2>Admin Login</h2>
    <form action="admin_panel.php" method="POST">
      <div class="form-group">
        <label for="username">Admin ID</label>
        <input type="text" id="username" name="username" placeholder="Enter Admin ID" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter Password" required>
      </div>

      <button type="submit">Login</button>
    </form>
    <div class="extra-links">
      <a href="#">Forgot Password?</a> |
      <a href="dashboard.php">Back to Home</a>
    </div>
  </div>

  <script>
    // ✅ Show Date in Navbar
    const dateElement = document.getElementById('date');
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const today = new Date();
    dateElement.textContent = "Date : " + today.toLocaleDateString(undefined, options);
  </script>

</body>
</html>
